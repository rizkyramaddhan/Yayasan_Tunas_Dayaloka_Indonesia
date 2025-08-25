<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Imports\DonationsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationController extends Controller
{
    /** Halaman publik: tabel + tombol export */
    public function publicIndex()
    {
        // ambil hanya yang public, urut terbaru
        $donations = Donation::orderByDesc('date')->paginate(10);
        return view('donations/index', compact('donations'));
    }

    /** Halaman admin: upload Excel/CSV */
    public function adminIndex()
    {
        $donations = Donation::orderByDesc('date')->paginate(20);
        return view('donations.admin-index', compact('donations'));
    }

    /** Proses upload file */
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt']
        ], [
            'file.required' => 'File Excel/CSV wajib diunggah.',
            'file.mimes'    => 'Format harus .xlsx atau .csv',
        ]);

        try {
            $import = new \App\Imports\DonationsImport;
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('file'));

            // Kumpulkan kegagalan validasi
            $failInfo = [];
            foreach ($import->rowFailures as $f) {
                $failInfo[] = "Baris {$f->row()}: " . implode(', ', $f->errors());
            }

            if (!empty($failInfo)) {
                return back()->with('error', "Beberapa baris gagal diimpor:\n" . implode("\n", $failInfo));
            }

            return back()->with('success', 'Import berhasil!');
        } catch (\Throwable $e) {
            // Tampilkan pesan ringkas + clue
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }


    /** Export Excel (publik) */
    public function exportExcel()
    {
        // gunakan FromCollection on-the-fly
        $fileName = 'laporan-donasi-' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new class implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            public function collection()
            {
                return Donation::where('is_public', true)
                    ->orderByDesc('date')
                    ->get(['donor_name', 'amount', 'date', 'note']);
            }
            public function headings(): array
            {
                return ['Donor Name', 'Amount', 'Date', 'Note'];
            }
        }, $fileName);
    }

    /** Export PDF (publik) */
    public function exportPdf()
    {
        $donations = Donation::where('is_public', true)->orderByDesc('date')->get();
        $pdf = PDF::loadView('donations.pdf', compact('donations'))->setPaper('a4', 'portrait');
        return $pdf->download('laporan-donasi-' . now()->format('Ymd_His') . '.pdf');
    }
}
