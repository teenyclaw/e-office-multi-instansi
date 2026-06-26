<?php

namespace App\Policies;

use App\Models\SuratKeluar;
use App\Models\User;

class SuratKeluarPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('surat-keluar.view');
    }

    public function view(User $user, SuratKeluar $surat): bool
    {
        return $user->can('surat-keluar.view') && $this->sameInstansi($user, $surat);
    }

    public function create(User $user): bool
    {
        return $user->can('surat-keluar.create');
    }

    public function update(User $user, SuratKeluar $surat): bool
    {
        return $user->can('surat-keluar.update') && $this->sameInstansi($user, $surat);
    }

    public function delete(User $user, SuratKeluar $surat): bool
    {
        return $user->can('surat-keluar.delete') && $this->sameInstansi($user, $surat);
    }

    public function sign(User $user, SuratKeluar $surat): bool
    {
        return $user->can('surat-keluar.sign') && $this->sameInstansi($user, $surat);
    }

    protected function sameInstansi(User $user, SuratKeluar $surat): bool
    {
        return $user->instansi_id === $surat->instansi_id;
    }
}
