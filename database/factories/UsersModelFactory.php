<?php

namespace Database\Factories;

use App\Models\DosenModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UsersModel>
 */
class UsersModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => DosenModel::factory(),  // Jika ada relasi
            'password' => Hash::make('password'),
            'status' => fake()->randomElement(['aktif', 'non_aktif']),
            'role' => fake()->randomElement(['Admin', 'Operator', 'Dosen', 'Reviewer']),
        ];
    }
}
