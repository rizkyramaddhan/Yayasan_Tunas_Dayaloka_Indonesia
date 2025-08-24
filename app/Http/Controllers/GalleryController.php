<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

class GalleryController extends Controller
{
    /**
     * Mengembalikan data galeri dalam bentuk Collection
     * agar bisa dipakai ->take(), ->skip(), ->count()
     */
    public function getGalleryData(): Collection
    {
        return collect([
            [
                'title'       => 'Pelatihan Keterampilan Pemuda',
                'description' => 'Workshop keterampilan dasar untuk pemuda desa.',
                'image'       => 'images/gallery/pelatihan-pemuda.jpg',
                'category'    => 'Pemberdayaan',
                'date'        => '2024-07-12',
                'location'    => 'Sleman, DIY',
                'link'        => '#',
            ],
            [
                'title'       => 'Bantuan Perlengkapan Sekolah',
                'description' => 'Distribusi perlengkapan untuk siswa prasejahtera.',
                'image'       => 'images/gallery/perlengkapan-sekolah.jpg',
                'category'    => 'Pendidikan',
                'date'        => '2024-06-25',
                'location'    => 'Tegal, Jateng',
                'link'        => '#',
            ],
            [
                'title'       => 'Kelas Literasi Digital',
                'description' => 'Pengenalan literasi digital bagi ibu-ibu PKK.',
                'image'       => 'images/gallery/literasi-digital.jpg',
                'category'    => 'Pendidikan',
                'date'        => '2024-05-30',
                'location'    => 'Sidoarjo, Jatim',
                'link'        => '#',
            ],
            [
                'title'       => 'Pelatihan UMKM',
                'description' => 'Pendampingan branding dan pemasaran produk lokal.',
                'image'       => 'images/gallery/pelatihan-umkm.jpg',
                'category'    => 'Pemberdayaan',
                'date'        => '2024-04-14',
                'location'    => 'Magelang, Jateng',
                'link'        => '#',
            ],
            [
                'title'       => 'Beasiswa Prestasi',
                'description' => 'Penyerahan beasiswa bagi siswa berprestasi. Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione sit consectetur quis excepturi dicta saepe ea distinctio sed nobis. Aliquid laboriosam dolores id voluptates accusamus tempore maiores quas eaque rerum?',
                'image'       => 'images/gallery/beasiswa-prestasi.jpg',
                'category'    => 'Pendidikan',
                'date'        => '2024-03-09',
                'location'    => 'Bandung, Jabar',
                'link'        => '#',
            ],
            [
                'title'       => 'Kelas Kewirausahaan',
                'description' => 'Kelas dasar kewirausahaan untuk remaja.',
                'image'       => 'images/gallery/kewirausahaan.jpg',
                'category'    => 'Pemberdayaan',
                'date'        => '2024-02-18',
                'location'    => 'Depok, Jabar',
                'link'        => '#',
            ],
        ]);
    }
}
