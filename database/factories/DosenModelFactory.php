<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\dosenModel>
 */
class DosenModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nidn' => fake()->unique()->numerify('##########'),
            'nik' => fake()->unique()->numerify('##################'),
            'prodi_id' => \App\Models\prodiModel::factory(),
            'nama_lengkap' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'no_hp' => fake()->phoneNumber(),
            'jabatan_akademik' => fake()->randomElement(['Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Profesor']),
            'jenjang_pendidikan' => fake()->randomElement(['S1', 'S2', 'S3']),
            'alamat' => fake()->address(),
            'foto_dosen' => null,
        ];
    }
}
