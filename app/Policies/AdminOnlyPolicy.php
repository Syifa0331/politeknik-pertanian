<?php

namespace App\Policies;

use App\Models\User;

/**
 * Dasar kebijakan modul yang hanya boleh dikelola Admin.
 * Editor ditolak (403) pada seluruh modul turunan kebijakan ini.
 */
abstract class AdminOnlyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, mixed $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, mixed $model): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, mixed $model): bool
    {
        return $user->isAdmin();
    }
}
