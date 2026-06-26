<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Instansi>
 */
class InstansiFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake()->company();

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(1, 9999),
            'logo' => null,
            'alamat' => fake()->address(),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'website' => fake()->url(),
            'kop_surat' => null,
            'penomoran_format' => '{nomor}/{kode}/{instansi}/{bulan_romawi}/{tahun}',
            'theme_color' => '#2563eb',
            'format_tanggal' => 'd F Y',
            'is_active' => true,
        ];
    }
}
