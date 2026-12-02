<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password123'),
            'remember_token' => Str::random(10),
            'rol' => UserRole::Paciente,
            'dni' => strtoupper(fake()->unique()->bothify('########?')),
            'fecha_nacimiento' => fake()->date('Y-m-d', '-18 years'),
            'telefono' => fake()->numerify('6########'),
            'peso' => fake()->randomFloat(2, 50, 105),
            'altura' => fake()->randomFloat(2, 150, 195),
            'alergias' => fake()->optional(0.4)->randomElement(['Penicilina', 'Polen', 'Ácaros', 'Ibuprofeno']),
        ];
    }

    /**
     * Indica que el usuario es un paciente.
     */
    public function paciente(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => UserRole::Paciente,
        ]);
    }

    /**
     * Indica que el usuario es un médico.
     */
    public function medico(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => UserRole::Medico,
            'peso' => null,
            'altura' => null,
            'alergias' => null,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
