<?php

namespace Database\Seeders;

use App\Models\Disposisi;
use App\Models\Instansi;
use App\Models\KategoriSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\Unit;
use App\Models\User;
use App\Services\InstansiProvisioner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $provisioner = app(InstansiProvisioner::class);

        // Super Admin (global, no instansi). Identified via instansi_id = null
        // and bypasses every authorization gate; no team-scoped role pivot needed.
        User::firstOrCreate(
            ['email' => 'superadmin@eoffice.test'],
            ['name' => 'Super Administrator', 'password' => Hash::make('password'), 'is_active' => true]
        );

        $demoInstansi = [
            ['nama' => 'Kantor Desa Sukamaju', 'slug' => 'desa-sukamaju'],
            ['nama' => 'SMA Negeri 1 Harapan', 'slug' => 'sman1-harapan'],
        ];

        foreach ($demoInstansi as $index => $data) {
            $instansi = Instansi::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'nama' => $data['nama'],
                    'alamat' => 'Jl. Merdeka No. '.($index + 1).', Indonesia',
                    'telepon' => '021-555000'.$index,
                    'email' => 'info@'.$data['slug'].'.test',
                    'website' => 'https://'.$data['slug'].'.test',
                    'penomoran_format' => '{nomor}/{kode}/{instansi}/{bulan_romawi}/{tahun}',
                    'theme_color' => $index === 0 ? '#16a34a' : '#2563eb',
                    'is_active' => true,
                ]
            );

            $provisioner->provision($instansi);
            $this->seedInstansi($instansi);
        }
    }

    protected function seedInstansi(Instansi $instansi): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($instansi->id);

        $unitPimpinan = Unit::firstOrCreate(
            ['instansi_id' => $instansi->id, 'nama' => 'Pimpinan'],
            ['kode' => 'PIM', 'level' => 0]
        );
        $unitTU = Unit::firstOrCreate(
            ['instansi_id' => $instansi->id, 'nama' => 'Tata Usaha'],
            ['kode' => 'TU', 'parent_id' => $unitPimpinan->id, 'level' => 1]
        );

        $roleUnit = [
            'Admin Instansi' => $unitTU->id,
            'Pimpinan' => $unitPimpinan->id,
            'Sekretaris' => $unitTU->id,
            'Staff' => $unitTU->id,
            'Operator' => $unitTU->id,
        ];

        $users = [];
        foreach ($roleUnit as $role => $unitId) {
            $email = Str::slug($role).'@'.$instansi->slug.'.test';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'instansi_id' => $instansi->id,
                    'unit_id' => $unitId,
                    'name' => $role.' '.$instansi->nama,
                    'nip' => fake()->numerify('##################'),
                    'jabatan' => $role,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );
            $user->assignRole($role);
            $users[$role] = $user;
        }

        $kategoris = KategoriSurat::where('instansi_id', $instansi->id)->get();

        $suratMasuks = SuratMasuk::factory()->count(8)->create([
            'instansi_id' => $instansi->id,
            'kategori_id' => fn () => $kategoris->random()->id,
            'created_by' => $users['Operator']->id,
        ]);

        // Buat beberapa disposisi dari Pimpinan ke Staff.
        foreach ($suratMasuks->take(4) as $surat) {
            $surat->update(['status' => 'disposisi']);
            Disposisi::create([
                'instansi_id' => $instansi->id,
                'surat_masuk_id' => $surat->id,
                'from_user_id' => $users['Pimpinan']->id,
                'to_user_id' => $users['Staff']->id,
                'catatan' => 'Mohon ditindaklanjuti segera.',
                'prioritas' => fake()->randomElement(['normal', 'tinggi', 'urgent']),
                'deadline' => now()->addDays(fake()->numberBetween(1, 7)),
                'status_tindak_lanjut' => 'menunggu',
            ]);
        }

        SuratKeluar::factory()->count(6)->create([
            'instansi_id' => $instansi->id,
            'kategori_id' => fn () => $kategoris->random()->id,
            'created_by' => $users['Sekretaris']->id,
        ]);
    }
}
