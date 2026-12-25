<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $posts = $this->posts();
        $publishedProducts = $this->publishedProducts();

        $latestNews = array_values(array_filter($posts, fn (array $post): bool => $post['type'] === 'berita'));
        $announcements = array_values(array_filter($posts, fn (array $post): bool => $post['type'] === 'pengumuman'));
        $featuredProducts = array_values(array_filter($publishedProducts, fn (array $product): bool => $product['is_featured']));

        return $this->page('public.beranda', [
            'heroSlides' => $this->heroSlides(),
            'director' => $this->director(),
            'latestNews' => array_slice($latestNews, 0, 2),
            'announcements' => array_slice($announcements, 0, 4),
            'studyPrograms' => $this->studyPrograms(),
            'facilities' => array_slice($this->facilities(), 0, 4),
            'featuredProducts' => array_slice($featuredProducts, 0, 4),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profil(): View
    {
        $facilities = $this->facilities();

        return $this->page('public.profil', [
            'profile' => $this->profile(),
            'studyPrograms' => $this->studyPrograms(),
            'profileFacilities' => array_slice($facilities, 0, 3),
        ]);
    }

    public function programStudi(): View
    {
        return $this->page('public.program-studi', [
            'studyPrograms' => $this->studyPrograms(),
        ]);
    }

    public function fasilitas(): View
    {
        return $this->page('public.fasilitas', [
            'facilities' => $this->facilities(),
        ]);
    }

    public function beritaIndex(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => in_array($request->query('jenis'), ['berita', 'pengumuman'], true)
                ? (string) $request->query('jenis')
                : 'semua',
        ];

        $allPosts = $this->posts();

        $filtered = array_values(array_filter($allPosts, function (array $post) use ($filters): bool {
            if ($filters['jenis'] !== 'semua' && $post['type'] !== $filters['jenis']) {
                return false;
            }

            if ($filters['q'] === '') {
                return true;
            }

            $haystack = implode(' ', [
                $post['title'],
                $post['excerpt'],
                $post['category'],
                $post['author'],
                implode(' ', $post['body']),
            ]);

            return mb_stripos($haystack, $filters['q']) !== false;
        }));

        $perPage = 4;
        $page = max(1, (int) LengthAwarePaginator::resolveCurrentPage());
        $lastPage = max(1, (int) ceil(count($filtered) / $perPage));
        $page = min($page, $lastPage);

        $query = $request->query();
        unset($query['berita']);

        $posts = new LengthAwarePaginator(
            array_slice($filtered, ($page - 1) * $perPage, $perPage),
            count($filtered),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $query]
        );

        $selectedPost = null;
        $selectedSlug = (string) $request->query('berita', '');

        if ($selectedSlug !== '') {
            foreach ($allPosts as $post) {
                if ($post['slug'] === $selectedSlug) {
                    $selectedPost = $post;
                    break;
                }
            }
        }

        if ($selectedPost === null && $posts->isNotEmpty()) {
            $selectedPost = $posts->first();
        }

        return $this->page('public.berita.index', [
            'posts' => $posts,
            'selectedPost' => $selectedPost,
            'filters' => $filters,
        ], 'compact');
    }

    public function beritaDetail(string $slug): View
    {
        $allPosts = $this->posts();
        $post = collect($allPosts)->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        $relatedPosts = array_slice(array_values(array_filter(
            $allPosts,
            fn (array $item): bool => $item['slug'] !== $post['slug'] && $item['type'] === $post['type']
        )), 0, 3);

        return $this->page('public.berita.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ], 'compact');
    }

    public function katalog(Request $request): View
    {
        $categories = [
            'semua' => 'Semua',
            'pertanian' => 'Pertanian',
            'peternakan' => 'Peternakan',
            'perikanan' => 'Perikanan',
            'olahan-pangan' => 'Olahan Pangan',
        ];

        $requestedCategory = (string) $request->query('kategori', 'semua');

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => array_key_exists($requestedCategory, $categories) ? $requestedCategory : 'semua',
        ];

        $filtered = array_values(array_filter($this->publishedProducts(), function (array $product) use ($filters): bool {
            if ($filters['kategori'] !== 'semua' && $product['category_slug'] !== $filters['kategori']) {
                return false;
            }

            if ($filters['q'] === '') {
                return true;
            }

            $haystack = implode(' ', [
                $product['name'],
                $product['business_unit'],
                $product['category_label'],
                $product['description'],
            ]);

            return mb_stripos($haystack, $filters['q']) !== false;
        }));

        $perPage = 9;
        $page = max(1, (int) LengthAwarePaginator::resolveCurrentPage());
        $lastPage = max(1, (int) ceil(count($filtered) / $perPage));
        $page = min($page, $lastPage);

        $products = new LengthAwarePaginator(
            array_slice($filtered, ($page - 1) * $perPage, $perPage),
            count($filtered),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $this->page('public.produk.index', [
            'products' => $products,
            'filters' => $filters,
            'categories' => $categories,
        ], 'compact');
    }

    public function produkDetail(string $slug): View
    {
        $product = collect($this->publishedProducts())->firstWhere('slug', $slug);

        abort_if($product === null, 404);

        return $this->page('public.produk.show', [
            'product' => $product,
        ], 'compact');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function page(string $view, array $data = [], string $footerVariant = 'full'): View
    {
        return view($view, array_merge([
            'site' => $this->site(),
            'footerVariant' => $footerVariant,
        ], $data));
    }

    /**
     * @return array<string, mixed>
     */
    private function site(): array
    {
        return [
            'name' => 'Politeknik Pertanian Nusantara',
            'short_name' => 'Politani Nusantara',
            'tagline' => 'Pendidikan Vokasi & Unit Usaha Agrikultur',
            'topbar' => 'Kampus Vokasi Agrikultur Terakreditasi Unggul • Tahun Akademik 2026/2027',
            'address' => 'Jl. Raya Agro Industri No. 45, Kabupaten Bogor, Jawa Barat 16610',
            'phone' => '(0251) 862-4510',
            'email' => 'humas@politaninusantara.ac.id',
            'copyright' => '© 2026 Politeknik Pertanian Nusantara. Hak Cipta Dilindungi.',
            'wa_note' => 'Pemesanan produk unit usaha dilayani langsung via WhatsApp resmi.',
            'links' => [
                'siakad' => '#sistem-informasi',
                'pmb' => '#sistem-informasi',
                'admin' => route('admin.login'),
            ],
            'footer_groups' => [
                [
                    'title' => 'Navigasi Portal',
                    'links' => [
                        ['label' => 'Beranda', 'url' => route('beranda')],
                        ['label' => 'Profil, Visi-Misi & Prodi', 'url' => route('profil')],
                        ['label' => 'Program Studi', 'url' => route('program-studi')],
                        ['label' => 'Fasilitas Kampus', 'url' => route('fasilitas')],
                        ['label' => 'Berita & Pengumuman', 'url' => route('berita.index')],
                        ['label' => 'Katalog Produk Unit Usaha', 'url' => route('produk.index')],
                    ],
                ],
                [
                    'title' => 'Sistem Informasi Akademik',
                    'links' => [
                        ['label' => 'SIAKAD (Sistem Informasi Akademik)', 'url' => '#'],
                        ['label' => 'SPMB / Pendaftaran Mahasiswa Baru', 'url' => '#'],
                        ['label' => 'LMS E-Learning Vokasi', 'url' => '#'],
                        ['label' => 'Perpustakaan Digital (E-Library)', 'url' => '#'],
                    ],
                ],
                [
                    'title' => 'Layanan & Pengelola',
                    'links' => [
                        ['label' => 'Jurnal Ilmiah Agro-Nusantara', 'url' => '#'],
                        ['label' => 'Sistem Informasi Unit Usaha (TEFA)', 'url' => '#'],
                        ['label' => 'Login Admin Portal', 'url' => route('admin.login')],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        return [
            [
                'eyebrow' => 'Penerimaan Mahasiswa Baru 2026/2027',
                'title' => 'Mencetak Ahli Vokasi Pertanian Modern Berdaya Saing Global',
                'description' => 'Mengintegrasikan pembelajaran praktik lapangan berbasis teknologi presisi dengan unit usaha agrikultur produktif bagi mahasiswa, mitra industri, dan masyarakat.',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Lahan praktik pertanian terpadu dan rumah kaca modern Politeknik Pertanian Nusantara',
                'primary_cta' => ['label' => 'Jelajahi Produk Kampus', 'url' => route('produk.index')],
                'secondary_cta' => ['label' => 'Profil & Program Studi', 'url' => route('profil')],
            ],
            [
                'eyebrow' => 'Unit Usaha Teaching Factory',
                'title' => 'Hasil Panen Segar & Olahan Pangan Karya Sivitas Kampus',
                'description' => 'Beras merah organik, telur omega-3, fillet lele asap, dan kopi robusta tersedia langsung dari unit usaha kampus melalui pemesanan WhatsApp.',
                'image' => 'images/prod-beras-merah.jpg',
                'image_alt' => 'Beras Merah Organik hasil Unit Teaching Farm Politeknik Pertanian Nusantara',
                'primary_cta' => ['label' => 'Lihat Katalog Produk', 'url' => route('produk.index')],
                'secondary_cta' => ['label' => 'Profil & Program Studi', 'url' => route('profil')],
            ],
            [
                'eyebrow' => 'Riset Terapan & Kemitraan',
                'title' => 'Sinergi Pendidikan Vokasi dengan Industri Agribisnis Nasional',
                'description' => 'Didukung laboratorium berstandar industri dan tenaga pengajar praktisi untuk menghasilkan inovasi pertanian berkelanjutan.',
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Smart Greenhouse Politeknik Pertanian Nusantara',
                'primary_cta' => ['label' => 'Jelajahi Produk Kampus', 'url' => route('produk.index')],
                'secondary_cta' => ['label' => 'Profil & Program Studi', 'url' => route('profil')],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function director(): array
    {
        return [
            'eyebrow' => 'Sambutan Direktur',
            'title' => 'Menyatukan Sains Terapan dan Kemandirian Pangan Nasional',
            'quote' => '"Selamat datang di portal resmi Politeknik Pertanian Nusantara. Sebagai perguruan tinggi vokasi, kami berkomitmen menyelenggarakan pendidikan berbasis praktik nyata melalui Teaching Factory di bidang pertanian, peternakan, perikanan, dan olahan pangan. Hasil riset dan produksi sivitas akademika kini dapat diakses langsung oleh mitra dan masyarakat melalui katalog produk unit usaha kampus."',
            'name' => 'Dr. Ir. Hendrawan Kusuma, M.P.',
            'role' => 'Direktur Politeknik Pertanian Nusantara',
            'image' => 'images/director-portrait.jpg',
            'image_alt' => 'Dr. Ir. Hendrawan Kusuma, M.P., Direktur Politeknik Pertanian Nusantara',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profile(): array
    {
        return [
            'eyebrow' => 'Tentang Institusi',
            'title' => 'Profil Politeknik Pertanian Nusantara',
            'description' => 'Lembaga pendidikan tinggi vokasi negeri yang berfokus pada pengembangan teknologi pertanian, peternakan, perikanan, dan agroindustri berkelanjutan.',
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
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function studyPrograms(): array
    {
        return [
            [
                'slug' => 'teknologi-produksi-tanaman',
                'name' => 'Teknologi Produksi Tanaman',
                'degree' => 'D4',
                'degree_label' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Unggul',
                'icon' => 'potted_plant',
                'short' => 'Agronomi presisi, pemuliaan benih unggul, dan manajemen hama terpadu.',
                'description' => 'Mempersiapkan manajer kebun dan agronom terapan yang menguasai pemuliaan benih, sensor kelembapan lahan, serta pertanian organik berkelanjutan.',
                'competencies' => [
                    'Agronomi presisi dan pemuliaan benih unggul',
                    'Manajemen hama terpadu ramah lingkungan',
                    'Pertanian organik dan smart farming',
                    'Manajemen kebun serta kewirausahaan tani',
                ],
            ],
            [
                'slug' => 'agribisnis-pangan',
                'name' => 'Agribisnis Pangan',
                'degree' => 'D4',
                'degree_label' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Unggul',
                'icon' => 'storefront',
                'short' => 'Rantai pasok hasil pertanian, tata kelola unit usaha, dan teknologi pascapanen.',
                'description' => 'Fokus pada manajemen rantai pasok pangan, standarisasi mutu pascapanen, dan pengelolaan unit usaha agroindustri modern.',
                'competencies' => [
                    'Manajemen rantai pasok pangan',
                    'Standarisasi mutu dan teknologi pascapanen',
                    'Pengelolaan unit usaha agroindustri',
                    'Pemasaran dan kemitraan agribisnis',
                ],
            ],
            [
                'slug' => 'budidaya-ternak',
                'name' => 'Budidaya Ternak',
                'degree' => 'D3',
                'degree_label' => 'Ahli Madya (D3)',
                'accreditation' => 'Baik Sekali',
                'icon' => 'pets',
                'short' => 'Nutrisi pakan, manajemen kandang modern, dan kesehatan ternak terpadu.',
                'description' => 'Melatih teknisi ahli formulasi pakan, biosekuriti kandang tertutup, serta manajemen produksi unggas petelur dan sapi perah.',
                'competencies' => [
                    'Formulasi pakan dan nutrisi ternak',
                    'Biosekuriti serta manajemen kandang tertutup',
                    'Produksi unggas petelur dan sapi perah',
                    'Kesehatan ternak terpadu',
                ],
            ],
            [
                'slug' => 'teknologi-akuakultur',
                'name' => 'Teknologi Akuakultur',
                'degree' => 'D3',
                'degree_label' => 'Ahli Madya (D3)',
                'accreditation' => 'Baik Sekali',
                'icon' => 'water',
                'short' => 'Sistem bioflok, pembenihan ikan air tawar, dan kualitas perairan.',
                'description' => 'Menghasilkan praktisi pembenihan ikan konsumsi, budidaya sistem bioflok hemat air, dan pengolahan hasil perikanan bernilai tambah.',
                'competencies' => [
                    'Pembenihan ikan air tawar',
                    'Budidaya intensif sistem bioflok',
                    'Pengelolaan kualitas perairan',
                    'Pengolahan hasil perikanan bernilai tambah',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilities(): array
    {
        return [
            [
                'slug' => 'smart-greenhouse',
                'name' => 'Smart Greenhouse',
                'icon' => 'solar_power',
                'short' => 'Kontrol iklim otomatis untuk hortikultura.',
                'description' => 'Dilengkapi sistem irigasi tetes otomatis dan sensor mikroklimat untuk budidaya melon premium dan sayuran hidroponik.',
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Smart Greenhouse Politeknik Pertanian Nusantara',
                'specs' => ['Irigasi tetes otomatis', 'Sensor mikroklimat', 'Budidaya hidroponik'],
            ],
            [
                'slug' => 'lahan-praktik',
                'name' => 'Lahan Praktik 18 Hektare',
                'icon' => 'grass',
                'short' => 'Kebun percobaan padi organik, palawija, dan hortikultura.',
                'description' => 'Kebun percobaan padi organik, palawija, dan hortikultura yang dikelola langsung oleh mahasiswa dan unit Teaching Farm.',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Lahan Praktik Agronomi Terpadu Politeknik Pertanian Nusantara',
                'specs' => ['18 hektare', 'Padi organik dan palawija', 'Dikelola mahasiswa'],
            ],
            [
                'slug' => 'unit-pengolahan',
                'name' => 'Unit Pengolahan & Mutu Pangan',
                'icon' => 'biotech',
                'short' => 'Laboratorium pengolahan pangan higienis berizin P-IRT.',
                'description' => 'Laboratorium pengolahan pangan higienis berizin P-IRT untuk produk olahan kampus yang dipasarkan ke masyarakat.',
                'image' => 'images/prod-telur-omega.jpg',
                'image_alt' => 'Unit Teaching Factory Peternakan dan Pangan',
                'specs' => ['Berizin P-IRT', 'Pengolahan higienis', 'Kontrol mutu pangan'],
            ],
            [
                'slug' => 'lab-tanah-pangan',
                'name' => 'Lab Tanah & Pangan',
                'icon' => 'science',
                'short' => 'Uji mutu nutrisi dan kultur jaringan.',
                'description' => 'Laboratorium analisis tanah, uji mutu nutrisi pangan, dan kultur jaringan untuk mendukung riset terapan mahasiswa dan dosen.',
                'image' => null,
                'image_alt' => null,
                'specs' => ['Analisis tanah', 'Uji mutu nutrisi', 'Kultur jaringan'],
            ],
            [
                'slug' => 'kandang-ajar-modern',
                'name' => 'Kandang Ajar Modern',
                'icon' => 'warehouse',
                'short' => 'Budidaya unggas petelur & ruminansia.',
                'description' => 'Kandang tertutup dengan sistem biosekuriti dan manajemen pakan modern untuk praktik budidaya unggas petelur dan sapi perah.',
                'image' => null,
                'image_alt' => null,
                'specs' => ['Kandang tertutup', 'Unggas petelur', 'Sapi perah'],
            ],
            [
                'slug' => 'kolam-bioflok',
                'name' => 'Kolam Bioflok',
                'icon' => 'waves',
                'short' => '24 unit kolam intensif perikanan tawar.',
                'description' => 'Dua puluh empat unit kolam bioflok intensif untuk pembenihan dan pembesaran ikan air tawar hemat air.',
                'image' => null,
                'image_alt' => null,
                'specs' => ['24 unit kolam', 'Sistem bioflok', 'Ikan air tawar'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function testimonials(): array
    {
        return [
            [
                'quote' => '"Praktik langsung di Smart Greenhouse membuat saya siap bekerja sejak semester akhir, bahkan sebelum wisuda sudah direkrut perusahaan benih nasional."',
                'name' => 'Rizky Pratama',
                'role' => 'Alumni D4 Teknologi Produksi Tanaman',
            ],
            [
                'quote' => '"Sebagai orang tua, kami tenang melihat lingkungan kampus yang tertib, biaya pendidikan transparan, dan keterampilan anak teruji di dunia kerja."',
                'name' => 'Ibu Siti Rahmawati',
                'role' => 'Orang Tua Mahasiswa Angkatan 2024',
            ],
            [
                'quote' => '"Kualitas beras merah organik dan telur omega-3 dari unit usaha kampus sangat konsisten. Pemesanan melalui WhatsApp juga cepat dan ramah."',
                'name' => 'Budi Santoso',
                'role' => 'Mitra Koperasi Pangan Daerah',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function posts(): array
    {
        $raw = [
            [
                'slug' => 'panen-raya-padi-organik-lahan-praktik',
                'type' => 'berita',
                'category' => 'Akademik',
                'title' => 'Panen Raya Padi Organik Lahan Praktik Capai 7,4 Ton per Hektare',
                'excerpt' => 'Penerapan irigasi presisi dan pupuk hayati karya dosen meningkatkan produktivitas musim tanam akhir tahun.',
                'body' => [
                    'Politeknik Pertanian Nusantara kembali menorehkan capaian positif dalam kegiatan praktik lapangan mahasiswa Program Studi D4 Teknologi Produksi Tanaman. Pada panen raya musim tanam akhir tahun 2026 di Lahan Praktik Agronomi Terpadu, produktivitas padi merah organik mencapai 7,4 ton gabah kering panen per hektare.',
                    'Hasil ini meningkat sebesar 18 persen dibandingkan periode sebelumnya berkat penerapan sistem irigasi tetes terkontrol, pemantauan kelembapan tanah berbasis sensor, serta penggunaan pupuk hayati formula riset dosen dan mahasiswa.',
                    'Sebagian hasil panen akan diolah menjadi Beras Merah Organik kemasan 1 kg di Unit Teaching Farm untuk dipasarkan langsung kepada sivitas akademika dan masyarakat umum melalui Katalog Produk resmi kampus.',
                ],
                'published_at' => '2026-12-21',
                'author' => 'Tim Humas Kampus',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Panen raya padi organik di lahan praktik Politeknik Pertanian Nusantara',
            ],
            [
                'slug' => 'kerja-sama-riset-hidroponik-tropis',
                'type' => 'berita',
                'category' => 'Kemitraan',
                'title' => 'Kerja Sama Riset Hidroponik Tropis dengan Asosiasi Agribisnis',
                'excerpt' => 'Penandatanganan nota kesepahaman untuk penyerapan lulusan dan pengembangan bibit hortikultura unggul.',
                'body' => [
                    'Politeknik Pertanian Nusantara resmi menjalin kemitraan riset dan penyerapan lulusan bersama Asosiasi Agribisnis Hortikultura Indonesia di Smart Greenhouse kampus.',
                    'Program ini mencakup pertukaran praktisi industri, magang bersertifikat selama dua semester, serta pengujian varietas sayuran dataran rendah berdaya tahan tinggi.',
                    'Melalui kemitraan ini, mahasiswa Program Studi D4 Teknologi Produksi Tanaman dan D4 Agribisnis Pangan memperoleh pengalaman langsung menangani tantangan nyata industri hortikultura tropis.',
                ],
                'published_at' => '2026-12-18',
                'author' => 'Bidang Kerja Sama',
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Kunjungan mitra industri ke Smart Greenhouse kampus',
            ],
            [
                'slug' => 'peluncuran-fillet-lele-asap-vakum',
                'type' => 'berita',
                'category' => 'Unit Usaha',
                'title' => 'Peluncuran Produk Fillet Lele Asap Kemasan Vakum Teaching Factory',
                'excerpt' => 'Unit Akuakultur kini memasarkan produk olahan perikanan siap saji bagi masyarakat.',
                'body' => [
                    'Unit Akuakultur Politeknik Pertanian Nusantara meluncurkan produk olahan perikanan terbaru berupa Fillet Lele Asap higienis dalam kemasan vakum siap olah.',
                    'Produk ini diproses dari hasil budidaya kolam bioflok kampus tanpa bau tanah dan dapat dipesan langsung oleh masyarakat melalui tombol WhatsApp pada halaman Katalog Produk.',
                ],
                'published_at' => '2026-12-12',
                'author' => 'Unit Teaching Factory',
                'image' => 'images/prod-lele-asap.jpg',
                'image_alt' => 'Fillet Lele Asap kemasan vakum Unit Akuakultur',
            ],
            [
                'slug' => 'mahasiswa-d4-agribisnis-juara-nasional',
                'type' => 'berita',
                'category' => 'Kemahasiswaan',
                'title' => 'Mahasiswa D4 Agribisnis Raih Juara Nasional Inovasi Pangan Lokal',
                'excerpt' => 'Tim riset mahasiswa mengembangkan tepung sorgum rendah indeks glikemik.',
                'body' => [
                    'Tim mahasiswa Program Studi D4 Agribisnis Pangan berhasil meraih juara pertama dalam Kompetisi Inovasi Pangan Vokasi Nasional 2026.',
                    'Karya inovasi berupa formulasi pangan fungsional berbahan dasar sorgum lokal yang diolah menjadi tepung rendah indeks glikemik untuk kebutuhan pangan sehat.',
                    'Keberhasilan ini tidak terlepas dari pendampingan dosen dan pemanfaatan Unit Pengolahan & Mutu Pangan kampus sebagai tempat uji coba produk.',
                ],
                'published_at' => '2026-12-05',
                'author' => 'Bagian Kemahasiswaan',
                'image' => 'images/prod-kopi-robusta.jpg',
                'image_alt' => 'Produk olahan pangan hasil inovasi mahasiswa',
            ],
            [
                'slug' => 'smart-greenhouse-panen-perdana-melon-premium',
                'type' => 'berita',
                'category' => 'Akademik',
                'title' => 'Smart Greenhouse Kampus Panen Perdana Melon Premium',
                'excerpt' => 'Sistem irigasi tetes dan sensor mikroklimat menghasilkan melon dengan tingkat kemanisan di atas standar.',
                'body' => [
                    'Smart Greenhouse Politeknik Pertanian Nusantara melakukan panen perdana melon premium hasil praktik mahasiswa Program Studi D4 Teknologi Produksi Tanaman.',
                    'Penggunaan irigasi tetes otomatis dan pemantauan mikroklimat secara berkala membantu menjaga kualitas buah serta efisiensi penggunaan air.',
                    'Hasil panen dikelola oleh Unit Smart Greenhouse dan dipasarkan kepada masyarakat melalui kanal resmi kampus.',
                ],
                'published_at' => '2026-11-28',
                'author' => 'Tim Humas Kampus',
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Budidaya hortikultura di Smart Greenhouse kampus',
            ],
            [
                'slug' => 'kopi-robusta-nusantara-tembus-pasar-ritel',
                'type' => 'berita',
                'category' => 'Unit Usaha',
                'title' => 'Kopi Robusta Nusantara 250g Mulai Dipasarkan di Ritel Modern',
                'excerpt' => 'Produk olahan Unit Agro-Pangan menjangkau pasar ritel modern di kawasan Jabodetabek.',
                'body' => [
                    'Kopi Robusta Nusantara 250g produksi Unit Agro-Pangan kini tersedia di sejumlah gerai ritel modern di kawasan Jabodetabek.',
                    'Produk ini diolah dari biji kopi robusta pilihan hasil kemitraan dengan petani daerah dan melewati proses sangrai serta pengemasan di Unit Pengolahan & Mutu Pangan kampus.',
                ],
                'published_at' => '2026-11-20',
                'author' => 'Unit Teaching Factory',
                'image' => 'images/prod-kopi-robusta.jpg',
                'image_alt' => 'Kopi Robusta Nusantara 250g Unit Agro-Pangan',
            ],
            [
                'slug' => 'jadwal-daftar-ulang-jalur-prestasi-pmb-gelombang-i',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'title' => 'Jadwal Daftar Ulang Jalur Prestasi PMB Gelombang I',
                'excerpt' => 'Daftar ulang calon mahasiswa baru jalur prestasi Gelombang I dilaksanakan pada 5–9 Januari 2027.',
                'body' => [
                    'Calon mahasiswa baru yang dinyatakan lolos seleksi Jalur Prestasi Penerimaan Mahasiswa Baru Gelombang I wajib melakukan daftar ulang pada 5–9 Januari 2027 di Gedung Administrasi Akademik kampus.',
                    'Berkas yang perlu dibawa meliputi cetak kartu peserta, ijazah atau surat keterangan lulus, kartu identitas, serta bukti pembayaran biaya pendidikan.',
                    'Peserta yang tidak menyelesaikan daftar ulang sesuai jadwal dianggap mengundurkan diri.',
                ],
                'published_at' => '2026-12-23',
                'author' => 'Panitia PMB',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Gedung dan lahan kampus Politeknik Pertanian Nusantara',
            ],
            [
                'slug' => 'pengumuman-beasiswa-kemitraan-perkebunan-nusantara-2027',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'title' => 'Pengumuman Beasiswa Kemitraan Perkebunan Nusantara 2027',
                'excerpt' => 'Pendaftaran beasiswa kemitraan untuk mahasiswa semester 3–6 dibuka hingga 31 Januari 2027.',
                'body' => [
                    'Beasiswa Kemitraan Perkebunan Nusantara 2027 dibuka bagi mahasiswa aktif semester 3 hingga semester 6 dengan indeks prestasi kumulatif minimal 3,25.',
                    'Pendaftaran dibuka hingga 31 Januari 2027 melalui Bagian Kemahasiswaan dengan melampirkan transkrip nilai, surat rekomendasi program studi, dan esai motivasi.',
                ],
                'published_at' => '2026-12-19',
                'author' => 'Bagian Kemahasiswaan',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Suasana kampus Politeknik Pertanian Nusantara',
            ],
            [
                'slug' => 'batas-akhir-pemesanan-parsel-produk-akhir-tahun',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'title' => 'Batas Akhir Pemesanan Parsel Produk Unit Usaha Akhir Tahun',
                'excerpt' => 'Pemesanan parsel produk unit usaha untuk pengiriman akhir Desember ditutup pada 26 Desember 2026.',
                'body' => [
                    'Pemesanan parsel produk unit usaha kampus untuk pengiriman akhir Desember 2026 dilayani hingga 26 Desember 2026 pukul 15.00 WIB.',
                    'Pemesanan dan konfirmasi ketersediaan dilakukan langsung melalui WhatsApp resmi unit usaha. Produk yang tersedia meliputi beras merah organik, telur omega-3, fillet lele asap, dan kopi robusta.',
                ],
                'published_at' => '2026-12-14',
                'author' => 'Unit Teaching Factory',
                'image' => 'images/prod-beras-merah.jpg',
                'image_alt' => 'Parsel produk unit usaha kampus',
            ],
            [
                'slug' => 'kalender-akademik-semester-genap-2026-2027',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'title' => 'Kalender Akademik Semester Genap Tahun 2026/2027',
                'excerpt' => 'Kegiatan perkuliahan semester genap dimulai pada 9 Februari 2027.',
                'body' => [
                    'Kegiatan perkuliahan Semester Genap Tahun Akademik 2026/2027 dimulai pada 9 Februari 2027. Pengisian rencana studi dilakukan pada 26 Januari hingga 5 Februari 2027.',
                    'Kalender akademik lengkap dapat diakses melalui SIAKAD. Mahasiswa diimbau memperhatikan jadwal ujian tengah semester, ujian akhir semester, dan masa praktik lapangan.',
                ],
                'published_at' => '2026-12-09',
                'author' => 'Bagian Akademik',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Kegiatan akademik di kampus Politeknik Pertanian Nusantara',
            ],
        ];

        $posts = array_map(function (array $post): array {
            $post['published_label'] = $this->formatDate($post['published_at']);
            $post['url'] = route('berita.detail', $post['slug']);

            return $post;
        }, $raw);

        usort($posts, fn (array $a, array $b): int => strcmp($b['published_at'], $a['published_at']));

        return $posts;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function publishedProducts(): array
    {
        return array_values(array_filter(
            $this->products(),
            fn (array $product): bool => $product['is_published'] === true
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function products(): array
    {
        $raw = [
            [
                'name' => 'Beras Merah Organik',
                'slug' => 'beras-merah-organik',
                'business_unit' => 'Unit Teaching Farm Agronomi',
                'category' => 'pertanian',
                'description' => 'Beras merah organik hasil budidaya mahasiswa dan dosen di Lahan Praktik Agronomi Terpadu Politeknik Pertanian Nusantara. Ditanam tanpa pestisida kimia sintetis menggunakan sistem irigasi presisi dan pupuk hayati kampus, menghasilkan bulir pulen bernutrisi tinggi serta kaya serat.',
                'price' => 24000,
                'unit' => 'kg',
                'unit_label' => 'per kg (kemasan 1 kg)',
                'availability' => 'tersedia',
                'image' => 'images/prod-beras-merah.jpg',
                'image_alt' => 'Beras Merah Organik kemasan 1 kg Unit Teaching Farm',
                'whatsapp_number' => '6281234567890',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'name' => 'Telur Ayam Omega-3',
                'slug' => 'telur-ayam-omega-3',
                'business_unit' => 'Unit Peternakan Unggas',
                'category' => 'peternakan',
                'description' => 'Telur ayam segar kaya asam lemak omega-3 dari Kandang Ajar Modern Politeknik Pertanian Nusantara. Ayam petelur dipelihara dengan pakan formulasi khusus berbahan jagung dan sumber protein lokal tanpa antibiotik pemacu pertumbuhan.',
                'price' => 32000,
                'unit' => 'tray',
                'unit_label' => 'per tray (10 butir)',
                'availability' => 'tersedia',
                'image' => 'images/prod-telur-omega.jpg',
                'image_alt' => 'Telur Ayam Omega-3 Unit Peternakan Unggas',
                'whatsapp_number' => '6281234567891',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'name' => 'Fillet Lele Asap Vakum',
                'slug' => 'fillet-lele-asap-vakum',
                'business_unit' => 'Unit Akuakultur & Perikanan',
                'category' => 'perikanan',
                'description' => 'Fillet lele asap siap olah dari budidaya kolam bioflok kampus. Diolah secara higienis, diasap dengan suhu terkendali, lalu dikemas vakum untuk menjaga kesegaran dan cita rasa gurih alami.',
                'price' => 38000,
                'unit' => 'pak',
                'unit_label' => 'per pak (250 g)',
                'availability' => 'tersedia',
                'image' => 'images/prod-lele-asap.jpg',
                'image_alt' => 'Fillet Lele Asap Vakum Unit Akuakultur & Perikanan',
                'whatsapp_number' => '6281234567892',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'name' => 'Madu Hutan Murni 500ml',
                'slug' => 'madu-hutan-murni-500ml',
                'business_unit' => 'Unit Agro-Pangan',
                'category' => 'olahan pangan',
                'description' => 'Madu hutan murni hasil kemitraan Unit Agro-Pangan dengan pembudidaya lebah hutan Nusantara. Disaring dingin tanpa pemanasan berlebih sehingga kandungan enzim alaminya tetap terjaga.',
                'price' => 85000,
                'unit' => 'botol',
                'unit_label' => 'per botol (500 ml)',
                'availability' => 'habis',
                'image' => 'images/prod-madu-hutan.jpg',
                'image_alt' => 'Madu Hutan Murni 500ml Unit Agro-Pangan',
                'whatsapp_number' => '6281234567893',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'name' => 'Kopi Robusta Nusantara 250g',
                'slug' => 'kopi-robusta-nusantara-250g',
                'business_unit' => 'Unit Agro-Pangan',
                'category' => 'olahan pangan',
                'description' => 'Kopi robusta pilihan dari kemitraan petani daerah, disangrai sedang dan digiling halus di Unit Pengolahan & Mutu Pangan kampus. Dikemas 250 gram untuk menjaga aroma tetap segar.',
                'price' => 45000,
                'unit' => 'bungkus',
                'unit_label' => 'per bungkus (250 g)',
                'availability' => 'tersedia',
                'image' => 'images/prod-kopi-robusta.jpg',
                'image_alt' => 'Kopi Robusta Nusantara 250g Unit Agro-Pangan',
                'whatsapp_number' => '6281234567893',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Selada Hidroponik Segar',
                'slug' => 'selada-hidroponik-segar',
                'business_unit' => 'Unit Smart Greenhouse',
                'category' => 'pertanian',
                'description' => 'Selada keriting segar yang dipanen setiap pagi dari Smart Greenhouse kampus. Ditumbuhkan secara hidroponik dengan nutrisi terkontrol tanpa pestisida kimia sintetis.',
                'price' => 15000,
                'unit' => 'ikat',
                'unit_label' => 'per ikat (250 g)',
                'availability' => 'tersedia',
                'image' => 'images/facility-greenhouse.jpg',
                'image_alt' => 'Selada Hidroponik Segar dari Smart Greenhouse kampus',
                'whatsapp_number' => '6281234567894',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Pupuk Kompos Hayati 5 kg',
                'slug' => 'pupuk-kompos-hayati-5-kg',
                'business_unit' => 'Unit Lahan Terpadu',
                'category' => 'pertanian',
                'description' => 'Pupuk kompos hayati hasil pengolahan limbah organik kampus dengan campuran mikroba bermanfaat. Cocok untuk memperbaiki struktur tanah dan meningkatkan kesuburan lahan pertanian.',
                'price' => 20000,
                'unit' => 'karung',
                'unit_label' => 'per karung (5 kg)',
                'availability' => 'tersedia',
                'image' => 'images/hero-campus-agri.jpg',
                'image_alt' => 'Pupuk Kompos Hayati 5 kg Unit Lahan Terpadu',
                'whatsapp_number' => '6281234567895',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Abon Lele Gurih 150g',
                'slug' => 'abon-lele-gurih-150g',
                'business_unit' => 'Unit Akuakultur & Perikanan',
                'category' => 'olahan pangan',
                'description' => 'Abon lele gurih dari daging lele budidaya kolam bioflok kampus. Dimasak dengan bumbu rempah pilihan tanpa pengawet sintetis, cocok untuk lauk praktis keluarga.',
                'price' => 28000,
                'unit' => 'kemasan',
                'unit_label' => 'per kemasan (150 g)',
                'availability' => 'habis',
                'image' => 'images/prod-lele-asap.jpg',
                'image_alt' => 'Abon Lele Gurih 150g Unit Akuakultur & Perikanan',
                'whatsapp_number' => '6281234567892',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Telur Bebek Segar',
                'slug' => 'telur-bebek-segar',
                'business_unit' => 'Unit Peternakan Unggas',
                'category' => 'peternakan',
                'description' => 'Telur bebek segar dari kandang ajar modern kampus. Memiliki kuning telur pekat dan aroma khas, cocok untuk olahan pangan tradisional maupun hidangan keluarga.',
                'price' => 36000,
                'unit' => 'tray',
                'unit_label' => 'per tray (10 butir)',
                'availability' => 'tersedia',
                'image' => 'images/prod-telur-omega.jpg',
                'image_alt' => 'Telur Bebek Segar Unit Peternakan Unggas',
                'whatsapp_number' => '6281234567891',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Ikan Nila Segar',
                'slug' => 'ikan-nila-segar',
                'business_unit' => 'Unit Akuakultur & Perikanan',
                'category' => 'perikanan',
                'description' => 'Ikan nila segar hasil panen kolam bioflok kampus yang dibersihkan dan disiapkan dalam keadaan siap masak. Dapat diambil langsung di gerai kampus atau dikirim kurir lokal.',
                'price' => 32000,
                'unit' => 'kg',
                'unit_label' => 'per kg',
                'availability' => 'tersedia',
                'image' => 'images/prod-lele-asap.jpg',
                'image_alt' => 'Ikan Nila Segar Unit Akuakultur & Perikanan',
                'whatsapp_number' => '6281234567892',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Beras Putih Pandan Wangi',
                'slug' => 'beras-putih-pandan-wangi',
                'business_unit' => 'Unit Teaching Farm Agronomi',
                'category' => 'pertanian',
                'description' => 'Beras putih varietas pandan wangi dari lahan praktik kampus. Diolah dengan penggilingan presisi untuk mempertahankan aroma wangi dan tekstur nasi yang pulen.',
                'price' => 18000,
                'unit' => 'kg',
                'unit_label' => 'per kg (kemasan 1 kg)',
                'availability' => 'tersedia',
                'image' => 'images/prod-beras-merah.jpg',
                'image_alt' => 'Beras Putih Pandan Wangi Unit Teaching Farm Agronomi',
                'whatsapp_number' => '6281234567890',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'name' => 'Keripik Singkong Balado',
                'slug' => 'keripik-singkong-balado',
                'business_unit' => 'Unit Agro-Pangan',
                'category' => 'olahan pangan',
                'description' => 'Keripik singkong balado renyah dengan bumbu cabai pilihan. Produk ini masih berstatus draf dan belum dipasarkan kepada masyarakat.',
                'price' => 22000,
                'unit' => 'pack',
                'unit_label' => 'per pack (200 g)',
                'availability' => 'tersedia',
                'image' => null,
                'image_alt' => null,
                'whatsapp_number' => '6281234567893',
                'is_featured' => false,
                'is_published' => false,
            ],
        ];

        return array_map(function (array $product): array {
            $product['category_slug'] = Str::slug($product['category']);
            $product['category_label'] = $product['category'] === 'olahan pangan'
                ? 'Olahan Pangan'
                : ucfirst($product['category']);
            $product['availability_label'] = $product['availability'] === 'tersedia' ? 'Tersedia' : 'Habis';
            $product['price_label'] = 'Rp '.number_format($product['price'], 0, ',', '.');
            $product['price_unit'] = $product['price_label'].' / '.$product['unit'];

            $message = 'Halo, saya ingin memesan '.$product['name'].' ('.$product['unit'].') dari '.$product['business_unit'].'. Apakah produk tersedia?';
            $number = preg_replace('/\D+/', '', $product['whatsapp_number']);

            $product['whatsapp_url'] = 'https://wa.me/'.$number.'?text='.rawurlencode($message);

            return $product;
        }, $raw);
    }

    private function formatDate(string $date): string
    {
        return Carbon::parse($date)->locale('id')->translatedFormat('j F Y');
    }
}
