<?php

namespace Database\Factories;

use App\Models\MedicalHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicalHistory>
 */
class MedicalHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'paciente_id' => User::factory()->paciente(),
            'medico_id' => User::factory()->medico(),
            'fecha' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'diagnostico' => fake()->sentence(4),
            'tratamiento' => fake()->sentence(8),
            'observaciones' => fake()->optional()->sentence(10),
        ];
    }
}
