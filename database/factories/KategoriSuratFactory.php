<?php

namespace Database\Factories;

use App\Models\Instansi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KategoriSurat>
 */
class KategoriSuratFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake()->randomElement(['Surat Internal', 'Surat Eksternal', 'Undangan', 'Keputusan', 'Surat Tugas']);

        return [
            'instansi_id' => Instansi::factory(),
            'nama' => $nama,
            'kode' => strtoupper(fake()->lexify('???')),
            'tipe' => fake()->randomElement(['internal', 'eksternal', 'undangan', 'keputusan', 'tugas']),
            'is_active' => true,
        ];
    }
}
