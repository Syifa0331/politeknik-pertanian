<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class EditorSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('editor.email');
        $password = config('editor.password');
        $name = config('editor.name');

        if (! is_string($email) || trim($email) === '') {
            throw new RuntimeException('EDITOR_EMAIL belum diatur di .env.');
        }

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('EDITOR_PASSWORD belum diatur di .env.');
        }

        User::query()->updateOrCreate(
            ['email' => trim($email)],
            [
                'name' => is_string($name) && trim($name) !== '' ? trim($name) : 'Editor',
                'password' => Hash::make($password),
                'role' => UserRole::Editor,
                'email_verified_at' => now(),
            ],
        );
    }
}
