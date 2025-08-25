{{-- resources/views/donations/admin-index.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="h3 fw-bold mb-3">Import Donasi (Excel/CSV)</h2>

        @if (session('success'))
            <div class="alert alert-success"><i class="fa fa-check me-2"></i>{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger"><i class="fa fa-times me-2"></i>{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-warning">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('donations.import') }}" method="POST" enctype="multipart/form-data"
            class="card p-3 shadow-sm mb-4">
            @csrf
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <input type="file" name="file" class="form-control" accept=".xlsx,.csv" required>
                    <small class="text-muted">
                        Gunakan tanggal format <code>YYYY-MM-DD</code> (mis: <code>2025-08-25</code>) agar paling aman.
                        Format: .xlsx / .csv. Header wajib: donor_name, amount, date, note, is_public
                    </small>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary"><i class="fa fa-upload me-2"></i>Upload & Import</button>
                </div>
                <div class="col-md-3 text-md-end">
                    <a href="{{ route('donations.public') }}" class="btn btn-outline-secondary">Lihat Halaman Publik</a>
                </div>
            </div>
        </form>

        <div class="table-responsive shadow-sm bg-white rounded-3">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Donatur</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Publik?</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($donations as $i => $d)
                        <tr>
                            <td>{{ $donations->firstItem() + $i }}</td>
                            <td>{{ $d->donor_name }}</td>
                            <td>Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                            <td>{{ $d->date->format('d M Y') }}</td>
                            <td>{!! $d->is_public ? '<span class="badge bg-success">Ya</span>' : '<span class="badge bg-secondary">Tidak</span>' !!}</td>
                            <td>{{ $d->note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $donations->links() }}
        </div>
    </div>
@endsection
