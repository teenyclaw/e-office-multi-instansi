<?php

namespace Database\Factories;

use App\Models\Instansi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SuratKeluar>
 */
class SuratKeluarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'instansi_id' => Instansi::factory(),
            'kategori_id' => null,
            'template_id' => null,
            'nomor_surat' => null,
            'tujuan' => fake()->company(),
            'perihal' => fake()->sentence(6),
            'isi' => '<p>'.fake()->paragraphs(3, true).'</p>',
            'status' => fake()->randomElement(['draft', 'review', 'ditandatangani']),
        ];
    }
}
