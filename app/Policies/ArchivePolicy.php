<?php

namespace App\Policies;

use App\Models\Archive;
use App\Models\User;

class ArchivePolicy
{
    public function view(User $user, Archive $archive): bool
    {
        return true; // Everyone can view
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'staff']);
    }

    public function update(User $user, Archive $archive): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Archive $archive): bool
    {
        return $user->hasRole('admin');
    }

    public function download(User $user, Archive $archive): bool
    {
        return true; // Everyone can download
    }
}
