<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'profil',
                'title' => 'Profil Politeknik Pertanian Nusantara',
                'subtitle' => 'Tentang Institusi',
                'content' => 'Lembaga pendidikan tinggi vokasi negeri yang berfokus pada pengembangan teknologi pertanian, peternakan, perikanan, dan agroindustri berkelanjutan.',
                'image' => null,
                'meta' => [
                    'eyebrow' => 'Tentang Institusi',
                    'description' => 'Lembaga pendidikan tinggi vokasi negeri yang berfokus pada pengembangan teknologi pertanian, peternakan, perikanan, dan agroindustri berkelanjutan.',
                ],
            ],
            [
                'slug' => 'visi-misi',
                'title' => 'Visi & Misi',
                'subtitle' => 'Visi Institusi 2035',
                'content' => 'Berlandaskan nilai keilmuan terapan, etika profesi, dan pelestarian ekosistem agrikultur Nusantara.',
                'image' => null,
                'meta' => [
                    'vision_label' => 'Visi Institusi 2035',
                    'vision_title' => 'Menjadi Politeknik Pertanian Vokasi Unggul yang Inovatif dan Mandiri di Tingkat Asia Tenggara',
                    'vision_description' => 'Berlandaskan nilai keilmuan terapan, etika profesi, dan pelestarian ekosistem agrikultur Nusantara.',
                    'mission_label' => 'Misi Strategis',
                    'mission_title' => 'Empat Pilar Pengabdian & Pendidikan',
                    'missions' => [
                        'Menyelenggarakan pendidikan vokasi berbasis Teaching Factory (70% praktik, 30% teori) sesuai kebutuhan industri agribisnis modern.',
                        'Mengembangkan riset terapan benih unggul, teknologi pascapanen, dan budidaya ramah lingkungan.',
                        'Menguatkan unit usaha kampus sebagai pusat hilirisasi produk pertanian, peternakan, perikanan, dan olahan pangan.',
                        'Membangun kemitraan strategis dengan pemerintah daerah, koperasi tani, dan pelaku industri pangan nasional.',
                    ],
                ],
            ],
            [
                'slug' => 'sambutan-direktur',
                'title' => 'Menyatukan Sains Terapan dan Kemandirian Pangan Nasional',
                'subtitle' => 'Sambutan Direktur',
                'content' => '"Selamat datang di portal resmi Politeknik Pertanian Nusantara. Sebagai perguruan tinggi vokasi, kami berkomitmen menyelenggarakan pendidikan berbasis praktik nyata melalui Teaching Factory di bidang pertanian, peternakan, perikanan, dan olahan pangan. Hasil riset dan produksi sivitas akademika kini dapat diakses langsung oleh mitra dan masyarakat melalui katalog produk unit usaha kampus."',
                'image' => 'images/director-portrait.jpg',
                'meta' => [
                    'eyebrow' => 'Sambutan Direktur',
                    'name' => 'Dr. Ir. Hendrawan Kusuma, M.P.',
                    'role' => 'Direktur Politeknik Pertanian Nusantara',
                    'image_alt' => 'Dr. Ir. Hendrawan Kusuma, M.P., Direktur Politeknik Pertanian Nusantara',
                ],
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
