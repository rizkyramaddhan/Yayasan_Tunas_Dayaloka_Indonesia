<?php

namespace App\Imports;

use App\Models\Donation;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class DonationsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{
    use Importable;

    /** @var Failure[] */
    public $rowFailures = [];

    // public function model(array $row)
    // {
    //     // Normalisasi nilai
    //     $donorName = trim((string)($row['donor_name'] ?? ''));
    //     $amountRaw = $row['amount'] ?? 0;
    //     $note      = (string)($row['note'] ?? '');
    //     $isPublic  = $this->toBool($row['is_public'] ?? true);
    //     $date      = $this->parseDate($row['date'] ?? null);  // <- kunci

    //     // Jika tidak bisa parse tanggal, lempar agar tercatat ke failures()
    //     if (!$date) {
    //         throw new \RuntimeException("Format tanggal tidak dikenali: " . ($row['date'] ?? 'NULL'));
    //     }

    //     // Bersihkan amount (handle jika ada koma/titik)
    //     $amount = $this->toNumber($amountRaw);

    //     return new Donation([
    //         'donor_name' => $donorName,
    //         'amount'     => $amount,
    //         'date'       => $date,           // Carbon/Date
    //         'note'       => $note,
    //         'is_public'  => $isPublic,
    //     ]);
    // }

    public function model(array $row)
    {
        $date = $this->parseDate($row['date'] ?? null);

        return Donation::updateOrCreate(
            [
                'donor_name' => $row['donor_name'],
                'date'       => $date,
            ],
            [
                'amount'    => $this->toNumber($row['amount']),
                'note'      => $row['note'] ?? '',
                'is_public' => $this->toBool($row['is_public'] ?? true),
            ]
        );
    }


    /** Validasi dasar per kolom (opsional, sebelum parsing lanjutan) */
    public function rules(): array
    {
        return [
            '*.donor_name' => ['required', 'string', 'max:255'],
            '*.amount'     => ['required'], // angka/teks, kita bersihkan manual
            '*.date'       => ['required'], // format bebas, kita parse manual
            '*.is_public'  => ['nullable'], // true/false/1/0/yes/no
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.donor_name.required' => 'Nama donatur wajib.',
            '*.amount.required'     => 'Jumlah donasi wajib.',
            '*.date.required'       => 'Tanggal donasi wajib.',
        ];
    }

    /** Kumpulkan kegagalan validasi */
    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $f) {
            $this->rowFailures[] = $f;
        }
    }

    /** Tangkap error runtime (misal gagal parse tanggal) */
    public function onError(\Throwable $e)
    {
        // Maatwebsite tidak memberi baris di sini, jadi kita hanya lempar lagi
        throw $e;
    }

    /** ===== Helpers ===== */

    private function parseDate($value): ?Carbon
    {
        if (is_null($value) || $value === '') return null;

        // 1) Serial Excel (angka)
        if (is_numeric($value)) {
            try {
                $dt = ExcelDate::excelToDateTimeObject($value);
                return Carbon::instance($dt)->startOfDay();
            } catch (\Throwable $e) {
                // lanjut coba format lain
            }
        }

        // 2) Coba beberapa pola umum
        $formats = [
            'Y-m-d',       // 2025-08-25
            'd-m-Y',       // 25-08-2025
            'd/m/Y',       // 25/08/2025
            'm/d/Y',       // 08/25/2025
            'd M Y',       // 25 Aug 2025
            'j M Y',       // 5 Aug 2025
            'd F Y',       // 25 Agustus 2025 (butuh locale id_ID agar bulan Indo)
            'j F Y',
        ];

        foreach ($formats as $fmt) {
            try {
                // setLocale bisa bantu nama bulan lokal, tapi tergantung server
                $c = Carbon::createFromFormat($fmt, trim((string)$value));
                if ($c !== false) return $c->startOfDay();
            } catch (\Throwable $e) {
                // lanjut pola berikutnya
            }
        }

        // 3) Carbon::parse as a last resort (bisa baca "2025-08-25 00:00:00", "Aug 25, 2025", dst)
        try {
            return Carbon::parse((string)$value)->startOfDay();
        } catch (\Throwable $e) {
            return null; // gagal total
        }
    }

    private function toBool($val): bool
    {
        $v = strtolower(trim((string)$val));
        if ($v === '') return true; // default true
        return in_array($v, ['1', 'true', 'ya', 'yes', 'y'], true);
    }

    private function toNumber($val): int|float
    {
        if (is_numeric($val)) return $val + 0;

        // Bersihkan pemisah ribuan
        $s = str_replace(['.', ',', ' '], ['', '', ''], (string)$val);
        if (is_numeric($s)) return $s + 0;

        return 0; // fallback
    }
}
