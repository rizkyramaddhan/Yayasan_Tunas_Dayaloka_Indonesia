@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Membangun Indonesia Melalui
                        <span class="text-accent">Pendidikan & Pemberdayaan</span>
                    </h1>
                    <p class="lead mb-4 text-muted">
                        Yayasan Tunas Daya Loka Indonesia berkomitmen mengembangkan potensi masyarakat
                        melalui program pendidikan, pelatihan keterampilan, dan pemberdayaan ekonomi berkelanjutan.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#program" class="btn btn-outline-accent btn-lg">
                            <i class="fas fa-eye me-2"></i>Lihat Program
                        </a>
                        <a href="" class="btn btn-donate btn-lg">
                            <i class="fas fa-heart me-2"></i>Donasi Sekarang
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <div class="hero-image">
                        <img src="{{ asset('images/hero-placeholder.jpeg') }}" alt="YTDLI Program"
                            class="img-fluid rounded-3 shadow">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="tentang" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="h1 fw-bold mb-4">Tentang Kami</h2>
                    <p class="lead mb-4">
                        Didirikan dengan visi mencerdaskan bangsa, YTDLI telah melayani masyarakat Indonesia
                        selama bertahun-tahun melalui berbagai program pemberdayaan yang berkelanjutan.
                    </p>
                    <div class="row mt-5">
                        <div class="col-md-4 mb-4">
                            <div class="text-center">
                                <i class="fas fa-graduation-cap fa-3x text-accent mb-3"></i>
                                <h4>Pendidikan</h4>
                                <p>Program beasiswa dan pelatihan keterampilan</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="text-center">
                                <i class="fas fa-hands-helping fa-3x text-accent mb-3"></i>
                                <h4>Pemberdayaan</h4>
                                <p>Pengembangan ekonomi masyarakat</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="text-center">
                                <i class="fas fa-leaf fa-3x text-accent mb-3"></i>
                                <h4>Lingkungan</h4>
                                <p>Program konservasi dan go-green</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Section -->
    <section id="program" class="py-5">
        <div class="container">
            <h2 class="h1 fw-bold text-center mb-5">Program Unggulan</h2>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="text-accent mb-3">
                                <i class="fas fa-book-open fa-2x"></i>
                            </div>
                            <h5 class="card-title">Beasiswa Pendidikan</h5>
                            <p class="card-text">Memberikan bantuan pendidikan kepada anak-anak kurang mampu untuk
                                melanjutkan sekolah.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="text-accent mb-3">
                                <i class="fas fa-tools fa-2x"></i>
                            </div>
                            <h5 class="card-title">Pelatihan Keterampilan</h5>
                            <p class="card-text">Workshop dan training untuk mengembangkan skill yang dibutuhkan pasar
                                kerja.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="text-accent mb-3">
                                <i class="fas fa-seedling fa-2x"></i>
                            </div>
                            <h5 class="card-title">UMKM Berkelanjutan</h5>
                            <p class="card-text">Pembinaan usaha kecil menengah dengan pendekatan ramah lingkungan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri Section -->
    <section id="galeri" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="h1 fw-bold mb-3">Galeri Kegiatan</h2>
                    <p class="lead text-muted">Dokumentasi berbagai program dan kegiatan yang telah kami laksanakan untuk
                        membangun Indonesia yang lebih baik</p>
                </div>
            </div>

            <div class="gallery-container">
                <div class="row" id="gallery-items">
                    @foreach ($galleryItems->take(3) as $index => $item)
                        @include('components.gallery-card', [
                            'title' => $item['title'],
                            'description' => $item['description'],
                            'image' => asset($item['image']),
                            'category' => $item['category'],
                            'date' => $item['date'],
                            'location' => $item['location'],
                            'link' => $item['link'],
                            'delay' => $index * 100,
                        ])
                    @endforeach
                </div>

                @if (count($galleryItems) > 3)
                    <div class="row additional-items d-none" id="additional-gallery-items">
                        @foreach ($galleryItems->skip(3) as $index => $item)
                            @include('components.gallery-card', [
                                'title' => $item['title'],
                                'description' => $item['description'],
                                'image' => asset($item['image']),
                                'category' => $item['category'],
                                'date' => $item['date'],
                                'location' => $item['location'],
                                'link' => $item['link'],
                                'delay' => ($index + 3) * 100,
                            ])
                        @endforeach
                    </div>

                    <div class="text-center mt-4">
                        <button id="show-more-btn" class="btn btn-outline-accent btn-lg">
                            <i class="fas fa-plus me-2"></i>
                            <span class="btn-text">Lihat Lebih Banyak</span>
                            <span class="ms-1 badge bg-accent text-white">{{ count($galleryItems) - 3 }}+</span>
                        </button>
                        <button id="show-less-btn" class="btn btn-outline-secondary btn-lg" style="display: none;">
                            <i class="fas fa-minus me-2"></i>Lihat Lebih Sedikit
                        </button>
                    </div>
                @endif
            </div>

            <!-- Laporan Donasi Section -->
            <section id="laporan" class="py-5 bg-light">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mx-auto text-center">
                            <h2 class="h1 fw-bold mb-4">Laporan Donasi</h2>
                            <p class="lead mb-4">Transparansi adalah komitmen kami. Anda bisa melihat dan mengunduh laporan
                                donasi.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped shadow-sm">
                            <thead class="table-accent text-white">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Donatur</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($donations as $index => $donation)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $donation->donor_name }}</td>
                                        <td>Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                        <td>{{ $donation->date->format('d M Y') }}</td>
                                        <td>{{ $donation->note }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        {{-- <a href="{{ route('donations.export.excel') }}" class="btn btn-success me-2">
                            <i class="fas fa-file-excel me-2"></i>Download Excel
                        </a>
                        <a href="{{ route('donations.export.pdf') }}" class="btn btn-danger">
                            <i class="fas fa-file-pdf me-2"></i>Download PDF
                        </a> --}}
                    </div>
                </div>
            </section>


            <!-- Kontak Section -->
            <section id="kontak" class="py-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mx-auto text-center">
                            <h2 class="h1 fw-bold mb-4">Hubungi Kami</h2>
                            <p class="lead mb-4">
                                Berkolaborasi bersama kami untuk membangun Indonesia yang lebih baik
                            </p>
                            <div class="row mt-5">
                                <div class="col-md-4 mb-3">
                                    <div class="contact-item text-center">
                                        <i class="fas fa-map-marker-alt fa-2x text-accent mb-3"></i>
                                        <h5>Alamat</h5>
                                        <p class="text-muted">Jakarta, Indonesia</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="contact-item text-center">
                                        <i class="fas fa-phone fa-2x text-accent mb-3"></i>
                                        <h5>Telepon</h5>
                                        <p class="text-muted">+62 21 XXXX XXXX</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="contact-item text-center">
                                        <i class="fas fa-envelope fa-2x text-accent mb-3"></i>
                                        <h5>Email</h5>
                                        <p class="text-muted">info@ytdli.org</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endsection
