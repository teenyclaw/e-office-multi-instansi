<?php

namespace Tests\Feature;

use App\Models\SuratMasuk;
use App\Services\DisposisiService;
use App\Support\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class DisposisiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_disposisi_mengubah_status_surat_dan_selesai(): void
    {
        $this->seedPermissions();
        $instansi = $this->makeInstansi('ddd');
        app(Tenant::class)->setId($instansi->id);

        $pimpinan = $this->makeUser($instansi, 'Pimpinan');
        $staff = $this->makeUser($instansi, 'Staff');
        Auth::login($pimpinan);

        $surat = SuratMasuk::factory()->create(['instansi_id' => $instansi->id, 'status' => 'baru']);

        $service = app(DisposisiService::class);
        $disposisi = $service->kirim([
            'surat_masuk_id' => $surat->id,
            'to_user_id' => $staff->id,
            'prioritas' => 'tinggi',
            'catatan' => 'Tolong proses',
        ]);

        $this->assertSame('disposisi', $surat->fresh()->status);
        $this->assertDatabaseHas('disposisis', ['id' => $disposisi->id, 'to_user_id' => $staff->id]);

        $service->tindakLanjut($disposisi->id, ['status_tindak_lanjut' => 'selesai']);

        $this->assertSame('selesai', $surat->fresh()->status);
    }
}
