<?php

namespace App\Services;

use App\Models\Instansi;
use App\Models\TemplateSurat;
use App\Support\Tenant;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class InstansiProvisioner
{
    public function __construct(protected Tenant $tenant) {}

    /**
     * Provision default roles, categories, and a starter template for an instansi.
     */
    public function provision(Instansi $instansi): void
    {
        $this->createRoles($instansi);
        $this->createKategori($instansi);
        $this->createTemplate($instansi);
    }

    public function createRoles(Instansi $instansi): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->setPermissionsTeamId($instansi->id);

        foreach (config('eoffice.roles') as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($permissions);
        }
    }

    protected function createKategori(Instansi $instansi): void
    {
        $this->tenant->ignoreScope(function () use ($instansi) {
            foreach (config('eoffice.kategori_default') as $kategori) {
                $instansi->kategoriSurats()->firstOrCreate(
                    ['nama' => $kategori['nama']],
                    ['kode' => $kategori['kode'], 'tipe' => $kategori['tipe'], 'is_active' => true]
                );
            }
        });
    }

    protected function createTemplate(Instansi $instansi): void
    {
        $this->tenant->ignoreScope(function () use ($instansi) {
            TemplateSurat::firstOrCreate(
                ['instansi_id' => $instansi->id, 'nama' => 'Template Default'],
                [
                    'kop' => '<div style="text-align:center;border-bottom:3px double #000;padding-bottom:8px;">'
                        .'<h2 style="margin:0;">'.e($instansi->nama).'</h2>'
                        .'<p style="margin:0;font-size:12px;">'.e($instansi->alamat).'</p>'
                        .'</div>',
                    'body' => '<p>Dengan hormat,</p><p>{isi_surat}</p>',
                    'penomoran_format' => $instansi->penomoran_format,
                    'footer' => '<p style="text-align:right;">Hormat kami,</p>',
                    'is_active' => true,
                ]
            );
        });
    }
}
