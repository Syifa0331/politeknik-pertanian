<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_tamu_diarahkan_ke_login_pada_seluruh_modul_admin(): void
    {
        foreach ([
            '/admin',
            '/admin/posts',
            '/admin/products',
            '/admin/hero-slides',
            '/admin/pages',
            '/admin/sambutan',
            '/admin/visi-misi',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/testimonials',
            '/admin/site-links',
            '/admin/users',
        ] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $this->assertGuest();
    }

    public function test_editor_hanya_melihat_dan_dapat_membuka_modul_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();
        $post = Post::query()->berita()->firstOrFail();
        $announcement = Post::query()->pengumuman()->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Berita')
            ->assertSee('Pengumuman')
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee('Tautan Situs')
            ->assertDontSee('Kelola Produk');

        $this->actingAs($editor)
            ->get('/admin/posts?type=berita')
            ->assertOk()
            ->assertSee('Kelola Berita Kampus')
            ->assertSee($post->title);

        $this->actingAs($editor)
            ->get('/admin/posts?type=pengumuman')
            ->assertOk()
            ->assertSee('Kelola Pengumuman Kampus')
            ->assertSee($announcement->title);

        $this->actingAs($editor)
            ->get('/admin/posts/create?type=berita')
            ->assertOk()
            ->assertSee('Form Tambah Berita');

        $this->actingAs($editor)
            ->get('/admin/posts/create?type=pengumuman')
            ->assertOk()
            ->assertSee('Form Tambah Pengumuman');

        $this->actingAs($editor)
            ->get(route('admin.posts.edit', $post))
            ->assertOk()
            ->assertSee('Form Edit Berita')
            ->assertSee($post->title);
    }

    public function test_editor_mendapat_403_pada_semua_modul_khusus_admin(): void
    {
        $editor = User::factory()->editor()->create();
        $otherEditor = User::factory()->editor()->create();
        $product = Product::factory()->create();
        $customPage = Page::query()->create([
            'slug' => 'halaman-kustom-uji',
            'title' => 'Halaman Kustom Uji',
            'content' => 'Isi halaman kustom.',
        ]);

        $getUrls = [
            '/admin/products',
            '/admin/products/create',
            '/admin/products/'.$product->id.'/edit',
            '/admin/hero-slides',
            '/admin/hero-slides/create',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/pages/'.$customPage->slug.'/edit',
            '/admin/sambutan',
            '/admin/visi-misi',
            '/admin/study-programs',
            '/admin/study-programs/create',
            '/admin/facilities',
            '/admin/facilities/create',
            '/admin/testimonials',
            '/admin/testimonials/create',
            '/admin/site-links',
            '/admin/site-links/create',
            '/admin/users',
            '/admin/users/create',
            '/admin/users/'.$otherEditor->id.'/edit',
        ];

        $first = true;

        foreach ($getUrls as $url) {
            $response = $this->actingAs($editor)->get($url);

            $response->assertForbidden();

            if ($first) {
                $response->assertSee('Anda tidak memiliki izin untuk mengakses modul ini.');
                $first = false;
            }
        }

        // Permintaan tulis juga ditolak dan tidak mengubah data.
        $this->actingAs($editor)->post('/admin/products', [
            'name' => 'Produk Dari Editor',
            'business_unit' => 'Unit Editor',
            'category' => 'pertanian',
            'description' => 'Tidak boleh tersimpan.',
            'price' => 10000,
            'unit' => 'kg',
            'availability' => 'tersedia',
            'whatsapp_number' => '6281234567890',
            'is_published' => '1',
        ])->assertForbidden();
        $this->assertDatabaseMissing('products', ['name' => 'Produk Dari Editor']);

        $this->actingAs($editor)
            ->put('/admin/products/'.$product->id, ['name' => 'Diubah Editor'])
            ->assertForbidden();
        $this->assertDatabaseMissing('products', ['name' => 'Diubah Editor']);

        $this->actingAs($editor)
            ->delete('/admin/products/'.$product->id)
            ->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $product->id]);

        $this->actingAs($editor)
            ->delete('/admin/pages/'.$customPage->slug)
            ->assertForbidden();
        $this->assertDatabaseHas('pages', ['id' => $customPage->id]);

        $this->actingAs($editor)
            ->delete('/admin/users/'.$otherEditor->id)
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $otherEditor->id]);

        $this->actingAs($editor)
            ->post('/admin/users', [
                'name' => 'Pengguna Baru',
                'email' => 'pengguna-baru@example.test',
                'role' => 'admin',
                'password' => 'rahasia12345',
                'password_confirmation' => 'rahasia12345',
            ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'pengguna-baru@example.test']);
    }

    public function test_admin_dapat_membuka_semua_halaman_modul_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::query()->where('role', 'editor')->firstOrFail();
        $post = Post::query()->firstOrFail();
        $product = Product::query()->firstOrFail();
        $slide = HeroSlide::query()->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();
        $facility = Facility::query()->firstOrFail();
        $testimonial = Testimonial::query()->firstOrFail();
        $link = SiteLink::query()->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Tautan Situs')
            ->assertSee('Hero Slide')
            ->assertSee('Program Studi');

        $pages = [
            ['/admin/posts?type=berita', 'Kelola Berita Kampus'],
            ['/admin/posts?type=pengumuman', 'Kelola Pengumuman Kampus'],
            ['/admin/posts/create?type=berita', 'Form Tambah Berita'],
            [route('admin.posts.edit', $post), 'Form Edit'],
            ['/admin/products', 'Kelola Produk Unit Usaha'],
            ['/admin/products/create', 'Form Tambah Produk'],
            [route('admin.products.edit', $product), 'Form Edit Produk'],
            ['/admin/hero-slides', 'Kelola Hero Slide Beranda'],
            ['/admin/hero-slides/create', 'Form Tambah Hero Slide'],
            [route('admin.hero-slides.edit', $slide), 'Form Edit Hero Slide'],
            ['/admin/pages', 'Kelola Halaman'],
            ['/admin/pages/create', 'Form Tambah Halaman'],
            ['/admin/pages/profil/edit', 'Sunting Profil Politeknik Pertanian Nusantara'],
            ['/admin/pages/visi-misi/edit', 'Sunting Visi &amp; Misi'],
            ['/admin/pages/sambutan-direktur/edit', 'Sunting Sambutan Direktur'],
            ['/admin/sambutan', 'Sunting Sambutan Direktur'],
            ['/admin/visi-misi', 'Sunting Visi &amp; Misi'],
            ['/admin/study-programs', 'Kelola Program Studi'],
            ['/admin/study-programs/create', 'Form Tambah Program Studi'],
            [route('admin.study-programs.edit', $program), 'Form Edit Program Studi'],
            ['/admin/facilities', 'Kelola Fasilitas Kampus'],
            ['/admin/facilities/create', 'Form Tambah Fasilitas'],
            [route('admin.facilities.edit', $facility), 'Form Edit Fasilitas'],
            ['/admin/testimonials', 'Kelola Testimoni'],
            ['/admin/testimonials/create', 'Form Tambah Testimoni'],
            [route('admin.testimonials.edit', $testimonial), 'Form Edit Testimoni'],
            ['/admin/site-links', 'Kelola Tautan Situs'],
            ['/admin/site-links/create', 'Form Tambah Tautan'],
            [route('admin.site-links.edit', $link), 'Form Edit Tautan'],
            ['/admin/users', 'Manajemen Pengguna'],
            ['/admin/users/create', 'Form Tambah Pengguna'],
            [route('admin.users.edit', $editor), 'Form Edit Pengguna'],
        ];

        foreach ($pages as [$url, $text]) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertSee($text, false);
        }
    }
}
