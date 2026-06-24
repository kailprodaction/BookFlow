<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Specialist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $service = Service::factory()->create();
        $start = fake()->dateTimeBetween('+1 day', '+2 weeks');
        $start->setTime((int) $start->format('H'), 0);
        $end = (clone $start)->modify("+{$service->duration_minutes} minutes");

        return [
            'user_id' => User::factory(),
            'specialist_id' => Specialist::factory(),
            'service_id' => $service->id,
            'starts_at' => $start,
            'ends_at' => $end,
            'price' => $service->price,
            'status' => AppointmentStatus::Confirmed,
            'notes' => null,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AppointmentStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
