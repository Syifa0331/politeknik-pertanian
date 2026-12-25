<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        // Tambah pengguna baru (Editor).
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Dewi Editor Baru',
            'email' => 'dewi.editor@example.test',
            'role' => 'editor',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil ditambahkan.');

        $user = User::query()->where('email', 'dewi.editor@example.test')->firstOrFail();
        $this->assertSame('Dewi Editor Baru', $user->name);
        $this->assertSame('editor', $user->role->value);
        $this->assertTrue(Hash::check('rahasia12345', $user->password));

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Dewi Editor Baru')
            ->assertSee('dewi.editor@example.test');

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Form Edit Pengguna')
            ->assertSee('Dewi Editor Baru');

        // Ubah nama & peran; password kosong berarti tidak diubah.
        $oldHash = $user->password;

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Dewi Admin Baru',
            'email' => 'dewi.editor@example.test',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Dewi Admin Baru', $user->name);
        $this->assertSame('admin', $user->role->value);
        $this->assertSame($oldHash, $user->password);
        $this->assertTrue(Hash::check('rahasia12345', $user->password));

        // Ubah password.
        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Dewi Admin Baru',
            'email' => 'dewi.editor@example.test',
            'role' => 'admin',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertTrue(Hash::check('passwordbaru123', $user->password));

        // Hapus pengguna lain.
        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil dihapus.');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri_atau_mengubah_peran_sendiri(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.utama@example.test',
        ]);

        // Tidak dapat menghapus akun sendiri.
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Flash error tampil di halaman admin.
        $this->actingAs($admin)
            ->followingRedirects()
            ->delete(route('admin.users.destroy', $admin))
            ->assertOk()
            ->assertSee('Anda tidak dapat menghapus akun yang sedang digunakan.');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Tidak dapat menurunkan peran akun sendiri.
        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => 'Admin Utama',
            'email' => 'admin.utama@example.test',
            'role' => 'editor',
            'password' => '',
            'password_confirmation' => '',
        ])->assertSessionHasErrors(['role' => 'Anda tidak dapat mengubah peran akun sendiri.']);

        $admin->refresh();
        $this->assertSame('admin', $admin->role->value);

        // Tetap dapat memperbarui nama akun sendiri dengan peran yang sama.
        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => 'Admin Utama Diperbarui',
            'email' => 'admin.utama@example.test',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil diperbarui.');

        $this->assertSame('Admin Utama Diperbarui', $admin->fresh()->name);
    }

    public function test_validasi_pengguna_email_unik_dan_password(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->editor()->create(['email' => 'sudah-ada@example.test']);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Pengguna Duplikat',
            'email' => 'sudah-ada@example.test',
            'role' => 'editor',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ])->assertSessionHasErrors(['email' => 'Email sudah digunakan pengguna lain.']);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Pengguna Password Pendek',
            'email' => 'pendek@example.test',
            'role' => 'editor',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors(['password' => 'Password minimal 8 karakter.']);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Pengguna Konfirmasi Beda',
            'email' => 'beda@example.test',
            'role' => 'editor',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia54321',
        ])->assertSessionHasErrors(['password' => 'Konfirmasi password tidak cocok.']);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Pengguna Peran Tidak Valid',
            'email' => 'peran@example.test',
            'role' => 'superadmin',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ])->assertSessionHasErrors(['role' => 'Peran harus admin atau editor.']);

        $this->assertDatabaseMissing('users', ['email' => 'pendek@example.test']);
        $this->assertDatabaseMissing('users', ['email' => 'beda@example.test']);
        $this->assertDatabaseMissing('users', ['email' => 'peran@example.test']);
    }
}
