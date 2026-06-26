<?php

namespace Tests\Feature;

use App\Models\SuratMasuk;
use App\Support\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenancyScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_surat_difilter_berdasarkan_instansi_aktif(): void
    {
        $this->seedPermissions();
        $instansiA = $this->makeInstansi('aaa');
        $instansiB = $this->makeInstansi('bbb');

        SuratMasuk::factory()->count(3)->create(['instansi_id' => $instansiA->id]);
        SuratMasuk::factory()->count(2)->create(['instansi_id' => $instansiB->id]);

        app(Tenant::class)->setId($instansiA->id);
        $this->assertCount(3, SuratMasuk::all());

        app(Tenant::class)->setId($instansiB->id);
        $this->assertCount(2, SuratMasuk::all());
    }

    public function test_instansi_id_terisi_otomatis_saat_create(): void
    {
        $this->seedPermissions();
        $instansi = $this->makeInstansi('ccc');
        app(Tenant::class)->setId($instansi->id);

        $surat = SuratMasuk::factory()->make(['instansi_id' => null]);
        $surat->instansi_id = null;
        $surat->save();

        $this->assertSame($instansi->id, $surat->fresh()->instansi_id);
    }
}
