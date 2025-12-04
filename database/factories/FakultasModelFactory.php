<?php

namespace Database\Factories;

use App\Models\fakultasModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\fakultasModel>
 * 
 */

class FakultasModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = FakultasModel::class;
    public function definition(): array
    {
        return [
            'nama_fakultas' => fake()->randomElement([
                'Fakultas Teknik',
                'Fakultas Ekonomi',
                'Fakultas Hukum',
                'Fakultas Ilmu Komputer',
                'Fakultas Ilmu Sosial',
                'Fakultas Pertanian',
                'Fakultas Kedokteran',
            ]),
        ];
    }
}
