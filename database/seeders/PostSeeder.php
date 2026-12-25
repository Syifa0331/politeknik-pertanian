<?php

namespace Database\Seeders;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = config('admin.email');
        $adminId = is_string($adminEmail) && $adminEmail !== ''
            ? User::query()->where('email', $adminEmail)->value('id')
            : null;

        $raw = [
            [
                'slug' => 'panen-raya-padi-organik-lahan-praktik',
                'type' => PostType::Berita,
                'category' => 'Akademik',
                'title' => 'Panen Raya Padi Organik Lahan Praktik Capai 7,4 Ton per Hektare',
                'excerpt' => 'Penerapan irigasi presisi dan pupuk hayati karya dosen meningkatkan produktivitas musim tanam akhir tahun.',
                'body' => [
                    'Politeknik Pertanian Nusantara kembali menorehkan capaian positif dalam kegiatan praktik lapangan mahasiswa Program Studi D4 Teknologi Produksi Tanaman. Pada panen raya musim tanam akhir tahun 2026 di Lahan Praktik Agronomi Terpadu, produktivitas padi merah organik mencapai 7,4 ton gabah kering panen per hektare.',
                    'Hasil ini meningkat sebesar 18 persen dibandingkan periode sebelumnya berkat penerapan sistem irigasi tetes terkontrol, pemantauan kelembapan tanah berbasis sensor, serta penggunaan pupuk hayati formula riset dosen dan mahasiswa.',
                    'Sebagian hasil panen akan diolah menjadi Beras Merah Organik kemasan 1 kg di Unit Teaching Farm untuk dipasarkan langsung kepada sivitas akademika dan masyarakat umum melalui Katalog Produk resmi kampus.',
                ],
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Panen raya padi organik di lahan praktik Politeknik Pertanian Nusantara',
                'author_name' => 'Tim Humas Kampus',
                'published_at' => '2026-12-21',
            ],
            [
                'slug' => 'kerja-sama-riset-hidroponik-tropis',
                'type' => PostType::Berita,
                'category' => 'Kemitraan',
                'title' => 'Kerja Sama Riset Hidroponik Tropis dengan Asosiasi Agribisnis',
                'excerpt' => 'Penandatanganan nota kesepahaman untuk penyerapan lulusan dan pengembangan bibit hortikultura unggul.',
                'body' => [
                    'Politeknik Pertanian Nusantara resmi menjalin kemitraan riset dan penyerapan lulusan bersama Asosiasi Agribisnis Hortikultura Indonesia di Smart Greenhouse kampus.',
                    'Program ini mencakup pertukaran praktisi industri, magang bersertifikat selama dua semester, serta pengujian varietas sayuran dataran rendah berdaya tahan tinggi.',
                    'Melalui kemitraan ini, mahasiswa Program Studi D4 Teknologi Produksi Tanaman dan D4 Agribisnis Pangan memperoleh pengalaman langsung menangani tantangan nyata industri hortikultura tropis.',
                ],
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Kunjungan mitra industri ke Smart Greenhouse kampus',
                'author_name' => 'Bidang Kerja Sama',
                'published_at' => '2026-12-18',
            ],
            [
                'slug' => 'peluncuran-fillet-lele-asap-vakum',
                'type' => PostType::Berita,
                'category' => 'Unit Usaha',
                'title' => 'Peluncuran Produk Fillet Lele Asap Kemasan Vakum Teaching Factory',
                'excerpt' => 'Unit Akuakultur kini memasarkan produk olahan perikanan siap saji bagi masyarakat.',
                'body' => [
                    'Unit Akuakultur Politeknik Pertanian Nusantara meluncurkan produk olahan perikanan terbaru berupa Fillet Lele Asap higienis dalam kemasan vakum siap olah.',
                    'Produk ini diproses dari hasil budidaya kolam bioflok kampus tanpa bau tanah dan dapat dipesan langsung oleh masyarakat melalui tombol WhatsApp pada halaman Katalog Produk.',
                ],
                'image' => 'images/prod-lele-asap.jpg',
                'image_alt' => 'Fillet Lele Asap kemasan vakum Unit Akuakultur',
                'author_name' => 'Unit Teaching Factory',
                'published_at' => '2026-12-12',
            ],
            [
                'slug' => 'mahasiswa-d4-agribisnis-juara-nasional',
                'type' => PostType::Berita,
                'category' => 'Kemahasiswaan',
                'title' => 'Mahasiswa D4 Agribisnis Raih Juara Nasional Inovasi Pangan Lokal',
                'excerpt' => 'Tim riset mahasiswa mengembangkan tepung sorgum rendah indeks glikemik.',
                'body' => [
                    'Tim mahasiswa Program Studi D4 Agribisnis Pangan berhasil meraih juara pertama dalam Kompetisi Inovasi Pangan Vokasi Nasional 2026.',
                    'Karya inovasi berupa formulasi pangan fungsional berbahan dasar sorgum lokal yang diolah menjadi tepung rendah indeks glikemik untuk kebutuhan pangan sehat.',
                    'Keberhasilan ini tidak terlepas dari pendampingan dosen dan pemanfaatan Unit Pengolahan & Mutu Pangan kampus sebagai tempat uji coba produk.',
                ],
                'image' => 'images/prod-kopi-robusta.jpg',
                'image_alt' => 'Produk olahan pangan hasil inovasi mahasiswa',
                'author_name' => 'Bagian Kemahasiswaan',
                'published_at' => '2026-12-05',
            ],
            [
                'slug' => 'smart-greenhouse-panen-perdana-melon-premium',
                'type' => PostType::Berita,
                'category' => 'Akademik',
                'title' => 'Smart Greenhouse Kampus Panen Perdana Melon Premium',
                'excerpt' => 'Sistem irigasi tetes dan sensor mikroklimat menghasilkan melon dengan tingkat kemanisan di atas standar.',
                'body' => [
                    'Smart Greenhouse Politeknik Pertanian Nusantara melakukan panen perdana melon premium hasil praktik mahasiswa Program Studi D4 Teknologi Produksi Tanaman.',
                    'Penggunaan irigasi tetes otomatis dan pemantauan mikroklimat secara berkala membantu menjaga kualitas buah serta efisiensi penggunaan air.',
                    'Hasil panen dikelola oleh Unit Smart Greenhouse dan dipasarkan kepada masyarakat melalui kanal resmi kampus.',
                ],
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Budidaya hortikultura di Smart Greenhouse kampus',
                'author_name' => 'Tim Humas Kampus',
                'published_at' => '2026-11-28',
            ],
            [
                'slug' => 'kopi-robusta-nusantara-tembus-pasar-ritel',
                'type' => PostType::Berita,
                'category' => 'Unit Usaha',
                'title' => 'Kopi Robusta Nusantara 250g Mulai Dipasarkan di Ritel Modern',
                'excerpt' => 'Produk olahan Unit Agro-Pangan menjangkau pasar ritel modern di kawasan Jabodetabek.',
                'body' => [
                    'Kopi Robusta Nusantara 250g produksi Unit Agro-Pangan kini tersedia di sejumlah gerai ritel modern di kawasan Jabodetabek.',
                    'Produk ini diolah dari biji kopi robusta pilihan hasil kemitraan dengan petani daerah dan melewati proses sangrai serta pengemasan di Unit Pengolahan & Mutu Pangan kampus.',
                ],
                'image' => 'images/prod-kopi-robusta.jpg',
                'image_alt' => 'Kopi Robusta Nusantara 250g Unit Agro-Pangan',
                'author_name' => 'Unit Teaching Factory',
                'published_at' => '2026-11-20',
            ],
            [
                'slug' => 'jadwal-daftar-ulang-jalur-prestasi-pmb-gelombang-i',
                'type' => PostType::Pengumuman,
                'category' => 'Pengumuman',
                'title' => 'Jadwal Daftar Ulang Jalur Prestasi PMB Gelombang I',
                'excerpt' => 'Daftar ulang calon mahasiswa baru jalur prestasi Gelombang I dilaksanakan pada 5–9 Januari 2027.',
                'body' => [
                    'Calon mahasiswa baru yang dinyatakan lolos seleksi Jalur Prestasi Penerimaan Mahasiswa Baru Gelombang I wajib melakukan daftar ulang pada 5–9 Januari 2027 di Gedung Administrasi Akademik kampus.',
                    'Berkas yang perlu dibawa meliputi cetak kartu peserta, ijazah atau surat keterangan lulus, kartu identitas, serta bukti pembayaran biaya pendidikan.',
                    'Peserta yang tidak menyelesaikan daftar ulang sesuai jadwal dianggap mengundurkan diri.',
                ],
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Gedung dan lahan kampus Politeknik Pertanian Nusantara',
                'author_name' => 'Panitia PMB',
                'published_at' => '2026-12-23',
            ],
            [
                'slug' => 'pengumuman-beasiswa-kemitraan-perkebunan-nusantara-2027',
                'type' => PostType::Pengumuman,
                'category' => 'Pengumuman',
                'title' => 'Pengumuman Beasiswa Kemitraan Perkebunan Nusantara 2027',
                'excerpt' => 'Pendaftaran beasiswa kemitraan untuk mahasiswa semester 3–6 dibuka hingga 31 Januari 2027.',
                'body' => [
                    'Beasiswa Kemitraan Perkebunan Nusantara 2027 dibuka bagi mahasiswa aktif semester 3 hingga semester 6 dengan indeks prestasi kumulatif minimal 3,25.',
                    'Pendaftaran dibuka hingga 31 Januari 2027 melalui Bagian Kemahasiswaan dengan melampirkan transkrip nilai, surat rekomendasi program studi, dan esai motivasi.',
                ],
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Suasana kampus Politeknik Pertanian Nusantara',
                'author_name' => 'Bagian Kemahasiswaan',
                'published_at' => '2026-12-19',
            ],
            [
                'slug' => 'batas-akhir-pemesanan-parsel-produk-akhir-tahun',
                'type' => PostType::Pengumuman,
                'category' => 'Pengumuman',
                'title' => 'Batas Akhir Pemesanan Parsel Produk Unit Usaha Akhir Tahun',
                'excerpt' => 'Pemesanan parsel produk unit usaha untuk pengiriman akhir Desember ditutup pada 26 Desember 2026.',
                'body' => [
                    'Pemesanan parsel produk unit usaha kampus untuk pengiriman akhir Desember 2026 dilayani hingga 26 Desember 2026 pukul 15.00 WIB.',
                    'Pemesanan dan konfirmasi ketersediaan dilakukan langsung melalui WhatsApp resmi unit usaha. Produk yang tersedia meliputi beras merah organik, telur omega-3, fillet lele asap, dan kopi robusta.',
                ],
                'image' => 'images/prod-beras-merah.jpg',
                'image_alt' => 'Parsel produk unit usaha kampus',
                'author_name' => 'Unit Teaching Factory',
                'published_at' => '2026-12-14',
            ],
            [
                'slug' => 'kalender-akademik-semester-genap-2026-2027',
                'type' => PostType::Pengumuman,
                'category' => 'Pengumuman',
                'title' => 'Kalender Akademik Semester Genap Tahun 2026/2027',
                'excerpt' => 'Kegiatan perkuliahan semester genap dimulai pada 9 Februari 2027.',
                'body' => [
                    'Kegiatan perkuliahan Semester Genap Tahun Akademik 2026/2027 dimulai pada 9 Februari 2027. Pengisian rencana studi dilakukan pada 26 Januari hingga 5 Februari 2027.',
                    'Kalender akademik lengkap dapat diakses melalui SIAKAD. Mahasiswa diimbau memperhatikan jadwal ujian tengah semester, ujian akhir semester, dan masa praktik lapangan.',
                ],
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Kegiatan akademik di kampus Politeknik Pertanian Nusantara',
                'author_name' => 'Bagian Akademik',
                'published_at' => '2026-12-09',
            ],
        ];

        foreach ($raw as $item) {
            $body = implode("\n\n", $item['body']);

            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $adminId,
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'body' => $body,
                    'image' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'author_name' => $item['author_name'],
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
