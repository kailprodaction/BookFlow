<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Haircut', 'Beard Trim', 'Manicure', 'Massage Therapy',
            'Dental Checkup', 'Eye Exam', 'Physiotherapy', 'Consultation',
        ]).' '.fake()->randomNumber(2);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(12),
            'duration_minutes' => fake()->randomElement([30, 45, 60, 90]),
            'price' => fake()->randomFloat(2, 20, 200),
            'is_active' => true,
        ];
    }
}
