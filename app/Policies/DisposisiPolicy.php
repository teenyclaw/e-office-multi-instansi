<?php

namespace App\Policies;

use App\Models\Disposisi;
use App\Models\User;

class DisposisiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('disposisi.view');
    }

    public function view(User $user, Disposisi $disposisi): bool
    {
        return $user->can('disposisi.view') && $user->instansi_id === $disposisi->instansi_id;
    }

    public function create(User $user): bool
    {
        return $user->can('disposisi.create');
    }

    public function followUp(User $user, Disposisi $disposisi): bool
    {
        return $user->can('disposisi.follow-up')
            && ($disposisi->to_user_id === $user->id || $user->isSuperAdmin());
    }
}
