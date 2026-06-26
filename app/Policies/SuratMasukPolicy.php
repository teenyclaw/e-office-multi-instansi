<?php

namespace App\Policies;

use App\Models\SuratMasuk;
use App\Models\User;

class SuratMasukPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('surat-masuk.view');
    }

    public function view(User $user, SuratMasuk $surat): bool
    {
        return $user->can('surat-masuk.view') && $this->sameInstansi($user, $surat);
    }

    public function create(User $user): bool
    {
        return $user->can('surat-masuk.create');
    }

    public function update(User $user, SuratMasuk $surat): bool
    {
        return $user->can('surat-masuk.update') && $this->sameInstansi($user, $surat);
    }

    public function delete(User $user, SuratMasuk $surat): bool
    {
        return $user->can('surat-masuk.delete') && $this->sameInstansi($user, $surat);
    }

    protected function sameInstansi(User $user, SuratMasuk $surat): bool
    {
        return $user->instansi_id === $surat->instansi_id;
    }
}
