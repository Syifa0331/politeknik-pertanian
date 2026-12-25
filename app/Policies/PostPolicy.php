<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Berita dan pengumuman dapat dikelola Admin dan Editor.
     */
    public function viewAny(User $user): bool
    {
        return $this->canManagePosts($user);
    }

    public function view(User $user, Post $post): bool
    {
        return $this->canManagePosts($user);
    }

    public function create(User $user): bool
    {
        return $this->canManagePosts($user);
    }

    public function update(User $user, Post $post): bool
    {
        return $this->canManagePosts($user);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->canManagePosts($user);
    }

    private function canManagePosts(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
