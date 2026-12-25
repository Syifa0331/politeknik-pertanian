<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Enums\ProductAvailability;
use App\Enums\ProductCategory;
use App\Enums\UserRole;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrasi_membuat_semua_tabel_dan_kolom_prd(): void
    {
        $tables = [
            'users', 'posts', 'pages', 'study_programs',
            'facilities', 'hero_slides', 'testimonials', 'site_links', 'products',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
        }

        $productColumns = [
            'name', 'slug', 'business_unit', 'category', 'description', 'price',
            'unit', 'availability', 'image', 'whatsapp_number', 'is_featured', 'is_published',
        ];

        foreach ($productColumns as $column) {
            $this->assertTrue(Schema::hasColumn('products', $column), "Kolom products.{$column} tidak ditemukan.");
        }

        $this->assertTrue(Schema::hasColumn('users', 'role'));
        $this->assertTrue(Schema::hasColumn('posts', 'type'));
        $this->assertTrue(Schema::hasColumn('posts', 'user_id'));
    }

    public function test_seeder_membuat_admin_dari_env_dan_seluruh_konten_contoh(): void
    {
        $this->seed();

        $admin = User::query()->where('email', config('admin.email'))->first();

        $this->assertNotNull($admin);
        $this->assertSame(config('admin.name'), $admin->name);
        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check(config('admin.password'), $admin->password));
        $this->assertNotSame(config('admin.password'), $admin->password);

        $this->assertSame(3, HeroSlide::count());
        $this->assertSame(3, Page::count());
        $this->assertSame(4, StudyProgram::count());
        $this->assertSame(6, Facility::count());
        $this->assertSame(3, Testimonial::count());
        $this->assertSame(7, SiteLink::count());
        $this->assertSame(10, Post::count());
        $this->assertSame(6, Post::berita()->count());
        $this->assertSame(4, Post::pengumuman()->count());
        $this->assertSame(10, Post::query()->where('user_id', $admin->id)->count());
        $this->assertSame(12, Product::count());
        $this->assertSame(11, Product::published()->count());
        $this->assertSame(4, Product::published()->featured()->count());
        $this->assertDatabaseHas('products', ['slug' => 'keripik-singkong-balado', 'is_published' => false]);
        $this->assertDatabaseHas('pages', ['slug' => 'sambutan-direktur']);
        $this->assertDatabaseHas('pages', ['slug' => 'visi-misi']);
    }

    public function test_seeder_dapat_dijalankan_ulang_tanpa_duplikasi(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(1, User::query()->where('email', config('admin.email'))->count());
        $this->assertSame(3, HeroSlide::count());
        $this->assertSame(3, Page::count());
        $this->assertSame(4, StudyProgram::count());
        $this->assertSame(6, Facility::count());
        $this->assertSame(3, Testimonial::count());
        $this->assertSame(7, SiteLink::count());
        $this->assertSame(10, Post::count());
        $this->assertSame(12, Product::count());
    }

    public function test_admin_seeder_menolak_jika_email_env_kosong(): void
    {
        config(['admin.email' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_EMAIL');

        $this->seed(AdminUserSeeder::class);
    }

    public function test_admin_seeder_menolak_jika_password_env_kosong(): void
    {
        config(['admin.password' => '']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_PASSWORD');

        $this->seed(AdminUserSeeder::class);
    }

    public function test_dua_produk_bernama_sama_mendapat_slug_berbeda(): void
    {
        $first = Product::factory()->create(['name' => 'Madu Hutan Murni']);
        $second = Product::factory()->create(['name' => 'Madu Hutan Murni']);
        $third = Product::factory()->create(['name' => 'Madu Hutan Murni']);

        $this->assertSame('madu-hutan-murni', $first->slug);
        $this->assertSame('madu-hutan-murni-2', $second->slug);
        $this->assertSame('madu-hutan-murni-3', $third->slug);
        $this->assertNotSame($first->slug, $second->slug);
        $this->assertDatabaseCount('products', 3);
    }

    public function test_slug_otomatis_dari_nama_dan_ikut_berubah_saat_nama_diubah(): void
    {
        $product = Product::factory()->create(['name' => 'Telur Ayam Omega-3']);
        $this->assertSame('telur-ayam-omega-3', $product->slug);

        $product->update(['name' => 'Telur Ayam Omega-3 Premium']);
        $this->assertSame('telur-ayam-omega-3-premium', $product->fresh()->slug);

        $other = Product::factory()->create(['name' => 'Telur Ayam Omega-3 Premium']);
        $this->assertSame('telur-ayam-omega-3-premium-2', $other->slug);

        $post = Post::factory()->create(['title' => 'Judul Berita Kampus']);
        $this->assertSame('judul-berita-kampus', $post->slug);

        $duplicatePost = Post::factory()->create(['title' => 'Judul Berita Kampus']);
        $this->assertSame('judul-berita-kampus-2', $duplicatePost->slug);
    }

    public function test_relasi_user_dan_post_serta_scope_jenis(): void
    {
        $admin = User::factory()->admin()->create();

        $post = Post::factory()->for($admin, 'author')->pengumuman()->create([
            'title' => 'Pengumuman Resmi Kampus',
            'author_name' => null,
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
        ]);

        $this->assertTrue($post->author->is($admin));
        $this->assertTrue($admin->posts()->first()->is($post));
        $this->assertSame(PostType::Pengumuman, $post->type);
        $this->assertSame('Pengumuman', $post->category);
        $this->assertSame(['Paragraf pertama.', 'Paragraf kedua.'], $post->bodyParagraphs());
        $this->assertSame($admin->name, $post->authorDisplayName());
        $this->assertSame(1, Post::pengumuman()->count());
        $this->assertSame(0, Post::berita()->count());

        $admin->delete();

        $this->assertNull($post->fresh()->user_id);
    }

    public function test_scope_produk_terbit_unggulan_kategori_dan_accessor(): void
    {
        Product::factory()->published()->featured()->create([
            'name' => 'Beras Merah Organik',
            'category' => ProductCategory::Pertanian,
            'price' => 24000,
            'unit' => 'kg',
            'whatsapp_number' => '6281234567890',
            'business_unit' => 'Unit Teaching Farm Agronomi',
        ]);

        Product::factory()->published()->create([
            'name' => 'Selada Hidroponik Segar',
            'category' => ProductCategory::Pertanian,
        ]);

        Product::factory()->featured()->create([
            'name' => 'Produk Draf Unggulan',
            'category' => ProductCategory::OlahanPangan,
        ]);

        Product::factory()->published()->outOfStock()->create([
            'name' => 'Telur Bebek Segar',
            'category' => ProductCategory::Peternakan,
        ]);

        $this->assertSame(3, Product::published()->count());
        $this->assertSame(1, Product::published()->featured()->count());
        $this->assertSame(2, Product::published()->inCategory(ProductCategory::Pertanian)->count());
        $this->assertSame(1, Product::inCategory('peternakan')->count());

        $product = Product::query()->where('slug', 'beras-merah-organik')->firstOrFail();

        $this->assertSame('Rp 24.000', $product->price_label);
        $this->assertSame('Rp 24.000 / kg', $product->price_unit);
        $this->assertSame('Pertanian', $product->category_label);
        $this->assertSame('Tersedia', $product->availability_label);
        $this->assertSame(ProductCategory::Pertanian, $product->category);
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $product->whatsapp_url);
        $this->assertStringContainsString(rawurlencode('Beras Merah Organik'), $product->whatsapp_url);

        $outOfStock = Product::query()->where('slug', 'telur-bebek-segar')->firstOrFail();
        $this->assertSame(ProductAvailability::Habis, $outOfStock->availability);
        $this->assertSame('Habis', $outOfStock->availability_label);

        $this->assertSame(ProductCategory::OlahanPangan, ProductCategory::fromSlug('olahan-pangan'));
        $this->assertSame('olahan-pangan', ProductCategory::OlahanPangan->slug());
    }

    public function test_factory_dapat_membuat_semua_model(): void
    {
        $user = User::factory()->create();
        $this->assertSame(UserRole::Editor, $user->role);

        $this->assertInstanceOf(Post::class, Post::factory()->create());
        $this->assertInstanceOf(Page::class, Page::factory()->create());
        $this->assertInstanceOf(StudyProgram::class, StudyProgram::factory()->create());
        $this->assertInstanceOf(Facility::class, Facility::factory()->create());
        $this->assertInstanceOf(HeroSlide::class, HeroSlide::factory()->create());
        $this->assertInstanceOf(Testimonial::class, Testimonial::factory()->create());
        $this->assertInstanceOf(SiteLink::class, SiteLink::factory()->create());
        $this->assertInstanceOf(Product::class, Product::factory()->create());

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('posts', 1);
        $this->assertDatabaseCount('pages', 1);
        $this->assertDatabaseCount('study_programs', 1);
        $this->assertDatabaseCount('facilities', 1);
        $this->assertDatabaseCount('hero_slides', 1);
        $this->assertDatabaseCount('testimonials', 1);
        $this->assertDatabaseCount('site_links', 1);
        $this->assertDatabaseCount('products', 1);
    }
}
