<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\EditorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class EditorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_seeder_membuat_akun_editor_dari_config_dengan_password_ter_hash(): void
    {
        $this->seed(EditorSeeder::class);

        $editor = User::query()->where('email', config('editor.email'))->first();

        $this->assertNotNull($editor);
        $this->assertSame('Editor', $editor->name);
        $this->assertSame(UserRole::Editor, $editor->role);
        $this->assertTrue($editor->isEditor());
        $this->assertFalse($editor->isAdmin());
        $this->assertNotNull($editor->email_verified_at);
        $this->assertNotSame(config('editor.password'), $editor->password);
        $this->assertTrue(Hash::check(config('editor.password'), $editor->password));
    }

    public function test_editor_seeder_idempoten_dan_memperbarui_akun_dengan_email_sama(): void
    {
        $existing = User::factory()->admin()->create([
            'name' => 'Nama Lama',
            'email' => 'editor@example.test',
        ]);

        $this->seed(EditorSeeder::class);
        $this->seed(EditorSeeder::class);

        $this->assertSame(1, User::query()->where('email', 'editor@example.test')->count());
        $this->assertDatabaseCount('users', 1);

        $fresh = $existing->fresh();

        $this->assertSame('Editor', $fresh->name);
        $this->assertSame(UserRole::Editor, $fresh->role);
        $this->assertTrue(Hash::check(config('editor.password'), $fresh->password));
        $this->assertNotSame(config('editor.password'), $fresh->password);
    }

    public function test_editor_seeder_menolak_jika_email_env_kosong(): void
    {
        config(['editor.email' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('EDITOR_EMAIL');

        $this->seed(EditorSeeder::class);
    }

    public function test_editor_seeder_menolak_jika_password_env_kosong(): void
    {
        config(['editor.password' => '']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('EDITOR_PASSWORD');

        $this->seed(EditorSeeder::class);
    }

    public function test_database_seeder_mendaftarkan_editor_seeder(): void
    {
        $this->seed();

        $editor = User::query()->where('email', config('editor.email'))->first();

        $this->assertNotNull($editor);
        $this->assertSame(UserRole::Editor, $editor->role);
        $this->assertTrue(Hash::check(config('editor.password'), $editor->password));
        $this->assertSame(1, User::query()->where('email', config('editor.email'))->count());

        $admin = User::query()->where('email', config('admin.email'))->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
    }
}
