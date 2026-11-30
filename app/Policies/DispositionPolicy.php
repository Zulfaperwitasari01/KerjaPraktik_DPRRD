<?php

namespace App\Policies;

use App\Models\Disposition;
use App\Models\User;

class DispositionPolicy
{
    public function view(User $user, Disposition $disposition): bool
    {
        return (int) $user->id === (int) $disposition->user_id
            || (int) $user->id === (int) $disposition->recipient_user_id
            || $user->hasRole(['admin', 'pimpinan']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'pimpinan']);
    }

    public function update(User $user, Disposition $disposition): bool
    {
        return $user->id === $disposition->user_id || $user->hasRole('admin');
    }

    public function delete(User $user, Disposition $disposition): bool
    {
        return $user->hasRole('admin');
    }

    public function confirmAttendance(User $user, Disposition $disposition): bool
    {
        return (int) $user->id === (int) $disposition->recipient_user_id
            && $disposition->status === 'pending';
    }
}
