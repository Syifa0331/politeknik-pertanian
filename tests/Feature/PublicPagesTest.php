<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_beranda_menampilkan_seksi_utama_dan_hero_slider(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Mencetak Ahli Vokasi Pertanian Modern Berdaya Saing Global')
            ->assertSee('Sambutan Direktur')
            ->assertSee('Berita Terkini')
            ->assertSee('Pengumuman')
            ->assertSee('Program Studi Unggulan')
            ->assertSee('Fasilitas Teaching Factory Berstandar Industri')
            ->assertSee('Produk Unggulan Kampus')
            ->assertSee('Dipercaya Mahasiswa, Orang Tua, dan Mitra')
            ->assertSee('heroSlider', false)
            ->assertSee('x-data', false);
    }

    public function test_halaman_profil_program_studi_dan_fasilitas_dapat_diakses(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertSee('Profil Politeknik Pertanian Nusantara')
            ->assertSee('Visi Institusi 2035')
            ->assertSee('Empat Pilar Pengabdian &amp; Pendidikan', false);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Teknologi Produksi Tanaman')
            ->assertSee('Agribisnis Pangan')
            ->assertSee('Budidaya Ternak')
            ->assertSee('Teknologi Akuakultur');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Smart Greenhouse')
            ->assertSee('Lahan Praktik 18 Hektare')
            ->assertSee('Unit Pengolahan &amp; Mutu Pangan', false)
            ->assertSee('Kolam Bioflok');
    }

    public function test_daftar_berita_menampilkan_berita_dan_pengumuman(): void
    {
        $response = $this->get('/berita');

        $response->assertOk()
            ->assertSee('Berita &amp; Pengumuman', false)
            ->assertSee('Panen Raya Padi Organik Lahan Praktik Capai 7,4 Ton per Hektare')
            ->assertSee('Jadwal Daftar Ulang Jalur Prestasi PMB Gelombang I');
    }

    public function test_pencarian_dan_filter_jenis_berita(): void
    {
        $this->get('/berita?q=hidroponik')
            ->assertOk()
            ->assertSee('Kerja Sama Riset Hidroponik Tropis dengan Asosiasi Agribisnis')
            ->assertDontSee('Mahasiswa D4 Agribisnis Raih Juara Nasional Inovasi Pangan Lokal');

        $this->get('/berita?jenis=pengumuman')
            ->assertOk()
            ->assertSee('Kalender Akademik Semester Genap Tahun 2026/2027')
            ->assertDontSee('Panen Raya Padi Organik Lahan Praktik Capai 7,4 Ton per Hektare');

        $this->get('/berita?q=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertSee('Tidak ada berita yang cocok');
    }

    public function test_detail_berita_dan_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/berita/panen-raya-padi-organik-lahan-praktik')
            ->assertOk()
            ->assertSee('Panen Raya Padi Organik Lahan Praktik Capai 7,4 Ton per Hektare')
            ->assertSee('Oleh Tim Humas Kampus')
            ->assertSee('Berita Lainnya');

        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_katalog_hanya_menampilkan_produk_terbit_dan_sembilan_produk_per_halaman(): void
    {
        $response = $this->get('/produk');

        $response->assertOk()
            ->assertSee('Katalog Produk Politeknik Pertanian Nusantara')
            ->assertSee('Beras Merah Organik')
            ->assertDontSee('Keripik Singkong Balado')
            ->assertSee('Menampilkan 1–9 dari 11 produk');

        $this->assertSame(9, substr_count($response->getContent(), 'Lihat Detail'));

        $this->get('/produk?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 10–11 dari 11 produk')
            ->assertSee('Beras Putih Pandan Wangi')
            ->assertDontSee('Keripik Singkong Balado');
    }

    public function test_pencarian_dan_filter_kategori_produk(): void
    {
        $this->get('/produk?q=lele')
            ->assertOk()
            ->assertSee('Fillet Lele Asap Vakum')
            ->assertSee('Abon Lele Gurih 150g')
            ->assertDontSee('Beras Merah Organik');

        $this->get('/produk?kategori=peternakan')
            ->assertOk()
            ->assertSee('Telur Ayam Omega-3')
            ->assertSee('Telur Bebek Segar')
            ->assertDontSee('Beras Merah Organik');

        $this->get('/produk?q=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertSee('Tidak ada produk yang cocok');
    }

    public function test_detail_produk_terbit_dan_tautan_whatsapp_memuat_nama_produk(): void
    {
        $response = $this->get('/produk/beras-merah-organik');

        $response->assertOk()
            ->assertSee('Beras Merah Organik')
            ->assertSee('Unit Teaching Farm Agronomi')
            ->assertSee('Rp 24.000')
            ->assertSee('Pesan via WhatsApp')
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee(rawurlencode('Beras Merah Organik'), false);
    }

    public function test_detail_produk_draf_atau_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/produk/keripik-singkong-balado')->assertNotFound();
        $this->get('/produk/produk-yang-tidak-ada')->assertNotFound();
    }

    public function test_produk_unggulan_beranda_hanya_yang_terbit_dan_maksimal_empat(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Produk Unggulan Kampus')
            ->assertSee('Beras Merah Organik')
            ->assertSee('Telur Ayam Omega-3')
            ->assertSee('Fillet Lele Asap Vakum')
            ->assertSee('Madu Hutan Murni 500ml')
            ->assertDontSee('Kopi Robusta Nusantara 250g')
            ->assertDontSee('Keripik Singkong Balado');

        $this->assertSame(4, substr_count($response->getContent(), '>Detail</a>'));
    }
}
