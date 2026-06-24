<?php

namespace Database\Factories;

use App\Models\Specialist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Specialist>
 */
class SpecialistFactory extends Factory
{
    protected $model = Specialist::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->specialist(),
            'title' => fake()->randomElement(['Senior', 'Junior', 'Lead', 'Expert']).' '
                .fake()->randomElement(['Stylist', 'Therapist', 'Doctor', 'Consultant']),
            'bio' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
