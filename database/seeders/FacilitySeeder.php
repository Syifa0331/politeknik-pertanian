<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'slug' => 'smart-greenhouse',
                'name' => 'Smart Greenhouse',
                'icon' => 'solar_power',
                'summary' => 'Kontrol iklim otomatis untuk hortikultura.',
                'description' => 'Dilengkapi sistem irigasi tetes otomatis dan sensor mikroklimat untuk budidaya melon premium dan sayuran hidroponik.',
                'image' => 'images/facility-greenhouse.jpg',
                'specs' => ['Irigasi tetes otomatis', 'Sensor mikroklimat', 'Budidaya hidroponik'],
                'sort_order' => 0,
            ],
            [
                'slug' => 'lahan-praktik',
                'name' => 'Lahan Praktik 18 Hektare',
                'icon' => 'grass',
                'summary' => 'Kebun percobaan padi organik, palawija, dan hortikultura.',
                'description' => 'Kebun percobaan padi organik, palawija, dan hortikultura yang dikelola langsung oleh mahasiswa dan unit Teaching Farm.',
                'image' => 'images/hero-campus-agri.jpg',
                'specs' => ['18 hektare', 'Padi organik dan palawija', 'Dikelola mahasiswa'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'unit-pengolahan',
                'name' => 'Unit Pengolahan & Mutu Pangan',
                'icon' => 'biotech',
                'summary' => 'Laboratorium pengolahan pangan higienis berizin P-IRT.',
                'description' => 'Laboratorium pengolahan pangan higienis berizin P-IRT untuk produk olahan kampus yang dipasarkan ke masyarakat.',
                'image' => 'images/prod-telur-omega.jpg',
                'specs' => ['Berizin P-IRT', 'Pengolahan higienis', 'Kontrol mutu pangan'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'lab-tanah-pangan',
                'name' => 'Lab Tanah & Pangan',
                'icon' => 'science',
                'summary' => 'Uji mutu nutrisi dan kultur jaringan.',
                'description' => 'Laboratorium analisis tanah, uji mutu nutrisi pangan, dan kultur jaringan untuk mendukung riset terapan mahasiswa dan dosen.',
                'image' => null,
                'specs' => ['Analisis tanah', 'Uji mutu nutrisi', 'Kultur jaringan'],
                'sort_order' => 3,
            ],
            [
                'slug' => 'kandang-ajar-modern',
                'name' => 'Kandang Ajar Modern',
                'icon' => 'warehouse',
                'summary' => 'Budidaya unggas petelur & ruminansia.',
                'description' => 'Kandang tertutup dengan sistem biosekuriti dan manajemen pakan modern untuk praktik budidaya unggas petelur dan sapi perah.',
                'image' => null,
                'specs' => ['Kandang tertutup', 'Unggas petelur', 'Sapi perah'],
                'sort_order' => 4,
            ],
            [
                'slug' => 'kolam-bioflok',
                'name' => 'Kolam Bioflok',
                'icon' => 'waves',
                'summary' => '24 unit kolam intensif perikanan tawar.',
                'description' => 'Dua puluh empat unit kolam bioflok intensif untuk pembenihan dan pembesaran ikan air tawar hemat air.',
                'image' => null,
                'specs' => ['24 unit kolam', 'Sistem bioflok', 'Ikan air tawar'],
                'sort_order' => 5,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['slug' => $facility['slug']], $facility);
        }
    }
}
