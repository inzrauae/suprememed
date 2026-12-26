<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'correct-horse-battery',
            'role' => 'admin',
            'remember_token' => Str::random(10),
        ];
    }

    public function staff(): static
    {
        return $this->state(['role' => 'staff']);
    }
}
