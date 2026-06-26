<?php

namespace Database\Factories;

use App\Models\Instansi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SuratMasuk>
 */
class SuratMasukFactory extends Factory
{
    public function definition(): array
    {
        $tanggal = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'instansi_id' => Instansi::factory(),
            'kategori_id' => null,
            'nomor_agenda' => 'AG-'.fake()->unique()->numerify('####'),
            'nomor_surat' => fake()->numerify('###/SRT/####'),
            'asal_surat' => fake()->company(),
            'tanggal_surat' => $tanggal,
            'tanggal_diterima' => $tanggal,
            'perihal' => fake()->sentence(6),
            'ringkasan' => fake()->paragraph(),
            'status' => fake()->randomElement(['baru', 'diproses', 'disposisi', 'selesai']),
        ];
    }
}
