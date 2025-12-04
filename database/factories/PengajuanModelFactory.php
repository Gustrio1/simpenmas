<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PengajuanModel>
 */
class PengajuanModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_jenis' => fake()->randomElement([
                'Pengabdian Kemitraan Masyarakat',
                'Pengabdian Terintegrasi',
                'Penelitian Kolaboratif Berbasis Transdispliner',
                'Penelitian Dasar Dosen Pemula',
            ]),
            'kategori' => fake()->randomElement([
                'Pengabdian',
                'Penelitian',
            ]),
        ];
    }
}
