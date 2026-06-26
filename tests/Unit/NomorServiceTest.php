<?php

namespace Tests\Unit;

use App\Models\Instansi;
use App\Models\KategoriSurat;
use App\Services\NomorService;
use App\Support\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NomorServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_nomor_bertambah_berurutan(): void
    {
        $instansi = Instansi::factory()->create(['slug' => 'uji', 'penomoran_format' => '{nomor}/{kode}/{instansi}/{tahun}']);
        app(Tenant::class)->setId($instansi->id);
        $kategori = KategoriSurat::factory()->create(['instansi_id' => $instansi->id, 'kode' => 'IN']);

        $service = app(NomorService::class);

        $pertama = $service->next($instansi, $kategori, 'keluar', 2026);
        $kedua = $service->next($instansi, $kategori, 'keluar', 2026);

        $this->assertSame('001/IN/UJI/2026', $pertama);
        $this->assertSame('002/IN/UJI/2026', $kedua);
    }

    public function test_counter_terpisah_per_instansi(): void
    {
        $a = Instansi::factory()->create(['slug' => 'aaa']);
        $b = Instansi::factory()->create(['slug' => 'bbb']);
        $service = app(NomorService::class);

        $service->next($a, null, 'keluar', 2026);
        $service->next($a, null, 'keluar', 2026);
        $nomorB = $service->next($b, null, 'keluar', 2026);

        // Instansi B mulai dari 1 meski A sudah 2.
        $this->assertStringStartsWith('001/', $nomorB);
    }
}
