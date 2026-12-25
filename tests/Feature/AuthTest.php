<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login_saat_mengakses_area_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_halaman_login_tersedia_tanpa_registrasi_publik(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk ke Portal Admin')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertDontSee('/register', false);

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'password' => 'password',
        ])->assertNotFound();
        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.test']);
    }

    public function test_tautan_portal_admin_di_halaman_publik_mengarah_ke_halaman_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('admin.login').'"', false);
    }

    public function test_admin_dapat_login_dan_membuka_dashboard_serta_manajemen_pengguna(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin-123',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin-123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $fresh = $admin->fresh();
        $this->assertNotSame('rahasia-admin-123', $fresh->password);
        $this->assertTrue(Hash::check('rahasia-admin-123', $fresh->password));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, Admin Utama')
            ->assertSee('Total Produk')
            ->assertSee('Produk Terbit')
            ->assertSee('Produk Unggulan')
            ->assertSee('Berita')
            ->assertSee('Pengumuman')
            ->assertSee('Kelola Pengguna');

        $this->get('/admin/users')
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Admin Utama')
            ->assertSee('admin@example.test')
            ->assertSee('Admin');
    }

    public function test_login_gagal_dengan_kredensial_salah_dan_validasi_input(): void
    {
        User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'password-benar',
        ]);

        $this->from('/admin/login')
            ->post('/admin/login', [
                'email' => 'editor@example.test',
                'password' => 'password-salah',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->get('/admin/login')->assertSee('Email atau password salah.');

        $this->from('/admin/login')
            ->post('/admin/login', [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->from('/admin/login')
            ->post('/admin/login', [
                'email' => 'bukan-email',
                'password' => 'apa-saja',
            ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'password-benar',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $response = $this->from('/admin/login')->post('/admin/login', [
                'email' => 'editor@example.test',
                'password' => 'password-salah',
            ]);

            $response->assertRedirect('/admin/login');
            $response->assertSessionHasErrors('email');
            $this->assertSame('Email atau password salah.', session('errors')->first('email'));
        }

        // Percobaan ke-6 diblokir meskipun password yang dikirim benar.
        $blocked = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'editor@example.test',
            'password' => 'password-benar',
        ]);

        $blocked->assertRedirect('/admin/login');
        $blocked->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_editor_dapat_login_tetapi_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create([
            'name' => 'Editor Berita',
            'email' => 'editor@example.test',
            'password' => 'password-editor',
        ]);

        $this->post('/admin/login', [
            'email' => 'editor@example.test',
            'password' => 'password-editor',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, Editor Berita')
            ->assertSee('Editor')
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee('Kelola Pengguna');

        $this->get('/admin/users')
            ->assertForbidden()
            ->assertSee('Akses Ditolak')
            ->assertSee('Kembali ke Dashboard')
            ->assertDontSee('editor@example.test');

        $this->assertAuthenticatedAs($editor);
    }

    public function test_policy_mengatur_akses_admin_dan_editor_per_modul(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $post = Post::factory()->create();

        // Manajemen pengguna: hanya Admin.
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('update', $admin));

        // Produk: hanya Admin.
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Product::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Product::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', Product::class));
        $this->assertFalse(Gate::forUser($editor)->allows('create', Product::class));

        // Berita & pengumuman: Admin dan Editor.
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Post::class));
        $this->assertTrue(Gate::forUser($admin)->allows('update', $post));
        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('create', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $post));
    }

    public function test_logout_mengakhiri_sesi_dan_mengarahkan_ke_halaman_login(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('status', 'Anda telah berhasil keluar dari panel admin.');

        $this->assertGuest();

        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
    }

    public function test_pengguna_yang_sudah_login_diarahkan_dari_halaman_login(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($editor)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }
}
