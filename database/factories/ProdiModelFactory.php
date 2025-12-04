<?php

namespace Database\Factories;

use App\Models\FakultasModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\prodiModel>
 */
class ProdiModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            'fakultas_id' => FakultasModel::factory(),
            'nama_prodi' => fake()->randomElement([
                'Teknik Informatika',
                'Sistem Informasi',
                'Manajemen',
                'Akuntansi',
                'Ilmu Hukum',
                'Keperawatan',
                'Teknik Sipil',
                'Teknik Elektro',
            ]),

        ];
    }
}
