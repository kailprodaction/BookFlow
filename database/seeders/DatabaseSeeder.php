<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Specialist;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin ---------------------------------------------------------
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@smartbooking.test',
            'role' => Role::Admin,
            'password' => Hash::make('password'),
        ]);

        // --- Services ------------------------------------------------------
        $services = collect([
            ['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 25.00],
            ['name' => 'Beard Trim', 'duration_minutes' => 30, 'price' => 15.00],
            ['name' => 'Full Styling', 'duration_minutes' => 60, 'price' => 50.00],
            ['name' => 'Manicure', 'duration_minutes' => 45, 'price' => 35.00],
        ])->map(fn (array $attrs) => Service::create([
            ...$attrs,
            'description' => 'Professional '.strtolower($attrs['name']).' service.',
            'is_active' => true,
        ]));

        // --- Specialists with weekly schedules -----------------------------
        $specialistsData = [
            ['name' => 'Anna Petrova', 'email' => 'anna@smartbooking.test', 'title' => 'Senior Stylist'],
            ['name' => 'Boris Ivanov', 'email' => 'boris@smartbooking.test', 'title' => 'Barber'],
        ];

        foreach ($specialistsData as $data) {
            $user = User::factory()->specialist()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
            ]);

            $specialist = Specialist::create([
                'user_id' => $user->id,
                'title' => $data['title'],
                'bio' => 'Experienced professional with years of practice.',
                'is_active' => true,
            ]);

            // Every specialist can perform every service in this demo.
            $specialist->services()->sync($services->pluck('id'));

            // Mon–Fri, 09:00–17:00 (weekday 1..5).
            foreach (range(1, 5) as $weekday) {
                Schedule::create([
                    'specialist_id' => $specialist->id,
                    'weekday' => $weekday,
                    'start_time' => '09:00',
                    'end_time' => '17:00',
                ]);
            }
        }

        // --- Demo clients --------------------------------------------------
        User::factory()->create([
            'name' => 'Demo Client',
            'email' => 'client@smartbooking.test',
            'role' => Role::Client,
            'password' => Hash::make('password'),
        ]);

        User::factory()->count(5)->create();
    }
}
