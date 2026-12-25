<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');
        $name = config('admin.name');

        if (! is_string($email) || trim($email) === '') {
            throw new RuntimeException('ADMIN_EMAIL belum diatur di .env.');
        }

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('ADMIN_PASSWORD belum diatur di .env.');
        }

        $admin = User::query()->firstOrNew(['email' => trim($email)]);
        $admin->name = is_string($name) && trim($name) !== '' ? trim($name) : 'Administrator';
        $admin->password = $password;
        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->save();
    }
}
