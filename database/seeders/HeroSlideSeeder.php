<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'eyebrow' => 'Penerimaan Mahasiswa Baru 2026/2027',
                'title' => 'Mencetak Ahli Vokasi Pertanian Modern Berdaya Saing Global',
                'description' => 'Mengintegrasikan pembelajaran praktik lapangan berbasis teknologi presisi dengan unit usaha agrikultur produktif bagi mahasiswa, mitra industri, dan masyarakat.',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Lahan praktik pertanian terpadu dan rumah kaca modern Politeknik Pertanian Nusantara',
                'primary_cta_label' => 'Jelajahi Produk Kampus',
                'primary_cta_url' => '/produk',
                'secondary_cta_label' => 'Profil & Program Studi',
                'secondary_cta_url' => '/profil',
                'sort_order' => 0,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Unit Usaha Teaching Factory',
                'title' => 'Hasil Panen Segar & Olahan Pangan Karya Sivitas Kampus',
                'description' => 'Beras merah organik, telur omega-3, fillet lele asap, dan kopi robusta tersedia langsung dari unit usaha kampus melalui pemesanan WhatsApp.',
                'image' => 'images/prod-beras-merah.jpg',
                'image_alt' => 'Beras Merah Organik hasil Unit Teaching Farm Politeknik Pertanian Nusantara',
                'primary_cta_label' => 'Lihat Katalog Produk',
                'primary_cta_url' => '/produk',
                'secondary_cta_label' => 'Profil & Program Studi',
                'secondary_cta_url' => '/profil',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Riset Terapan & Kemitraan',
                'title' => 'Sinergi Pendidikan Vokasi dengan Industri Agribisnis Nasional',
                'description' => 'Didukung laboratorium berstandar industri dan tenaga pengajar praktisi untuk menghasilkan inovasi pertanian berkelanjutan.',
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Smart Greenhouse Politeknik Pertanian Nusantara',
                'primary_cta_label' => 'Jelajahi Produk Kampus',
                'primary_cta_url' => '/produk',
                'secondary_cta_label' => 'Profil & Program Studi',
                'secondary_cta_url' => '/profil',
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(['title' => $slide['title']], $slide);
        }
    }
}
