<?php

namespace App\Services;

use App\Models\Instansi;
use App\Models\KategoriSurat;
use App\Models\NomorCounter;
use Illuminate\Support\Facades\DB;

class NomorService
{
    /**
     * Generate the next formatted letter number for an instansi/category/year.
     * Uses a row lock to guarantee unique sequential numbering under concurrency.
     */
    public function next(Instansi $instansi, ?KategoriSurat $kategori, string $jenis, ?int $tahun = null): string
    {
        $tahun ??= (int) now()->format('Y');

        $number = DB::transaction(function () use ($instansi, $kategori, $jenis, $tahun) {
            $counter = NomorCounter::query()
                ->where('instansi_id', $instansi->id)
                ->where('kategori_id', $kategori?->id)
                ->where('tahun', $tahun)
                ->where('jenis', $jenis)
                ->lockForUpdate()
                ->first();

            if (! $counter) {
                $counter = new NomorCounter([
                    'instansi_id' => $instansi->id,
                    'kategori_id' => $kategori?->id,
                    'tahun' => $tahun,
                    'jenis' => $jenis,
                    'last_number' => 0,
                ]);
            }

            $counter->last_number += 1;
            $counter->save();

            return $counter->last_number;
        });

        return $this->format($instansi, $kategori, $number, $tahun);
    }

    /**
     * Preview the next number without incrementing the counter.
     */
    public function preview(Instansi $instansi, ?KategoriSurat $kategori, string $jenis, ?int $tahun = null): string
    {
        $tahun ??= (int) now()->format('Y');

        $last = NomorCounter::query()
            ->where('instansi_id', $instansi->id)
            ->where('kategori_id', $kategori?->id)
            ->where('tahun', $tahun)
            ->where('jenis', $jenis)
            ->value('last_number') ?? 0;

        return $this->format($instansi, $kategori, $last + 1, $tahun);
    }

    protected function format(Instansi $instansi, ?KategoriSurat $kategori, int $number, int $tahun): string
    {
        $pattern = $instansi->penomoran_format
            ?: '{nomor}/{kode}/{instansi}/{bulan_romawi}/{tahun}';

        $replacements = [
            '{nomor}' => str_pad((string) $number, 3, '0', STR_PAD_LEFT),
            '{nomor_polos}' => (string) $number,
            '{kode}' => $kategori?->kode ?: 'SRT',
            '{instansi}' => strtoupper($instansi->slug),
            '{bulan}' => now()->format('m'),
            '{bulan_romawi}' => $this->bulanRomawi((int) now()->format('n')),
            '{tahun}' => (string) $tahun,
        ];

        return strtr($pattern, $replacements);
    }

    protected function bulanRomawi(int $bulan): string
    {
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];

        return $map[$bulan] ?? (string) $bulan;
    }
}
