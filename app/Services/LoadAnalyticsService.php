<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Specialist;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Computes utilisation / load analytics for the admin dashboard.
 */
class LoadAnalyticsService
{
    public function __construct(private readonly SlotService $slots) {}

    /**
     * Per-specialist load over the next $days days:
     * scheduled minutes vs actually booked minutes -> utilisation %.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function specialistLoad(int $days = 7): Collection
    {
        $from = CarbonImmutable::today();
        $to = $from->addDays($days);

        return Specialist::active()->with('user')->get()->map(function (Specialist $specialist) use ($from, $to, $days) {
            $scheduledMinutes = $this->scheduledMinutes($specialist, $from, $days);
            $bookedMinutes = $this->bookedMinutes($specialist, $from, $to);

            return [
                'specialist' => $specialist,
                'scheduled_minutes' => $scheduledMinutes,
                'booked_minutes' => $bookedMinutes,
                'upcoming' => $this->upcomingCount($specialist, $from, $to),
                'utilisation' => $scheduledMinutes > 0
                    ? (int) round($bookedMinutes / $scheduledMinutes * 100)
                    : 0,
            ];
        })->sortByDesc('utilisation')->values();
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        return [
            'total' => Appointment::count(),
            'upcoming' => Appointment::active()->where('starts_at', '>', now())->count(),
            'cancelled' => Appointment::whereNull('active_slot')->count(),
            'revenue' => (float) Appointment::active()->sum('price'),
        ];
    }

    private function scheduledMinutes(Specialist $specialist, CarbonImmutable $from, int $days): int
    {
        $minutes = 0;

        for ($i = 0; $i < $days; $i++) {
            $day = $from->addDays($i);

            if ($this->slots->isDayOff($specialist, $day)) {
                continue;
            }

            foreach ($specialist->schedules->where('weekday', $day->dayOfWeek) as $schedule) {
                $start = $day->setTimeFromTimeString($schedule->start_time);
                $end = $day->setTimeFromTimeString($schedule->end_time);
                $minutes += $start->diffInMinutes($end);
            }
        }

        return $minutes;
    }

    private function bookedMinutes(Specialist $specialist, CarbonImmutable $from, CarbonImmutable $to): int
    {
        return (int) Appointment::active()
            ->forSpecialist($specialist->id)
            ->whereBetween('starts_at', [$from, $to])
            ->get(['starts_at', 'ends_at'])
            ->sum(fn (Appointment $a) => $a->starts_at->diffInMinutes($a->ends_at));
    }

    private function upcomingCount(Specialist $specialist, CarbonImmutable $from, CarbonImmutable $to): int
    {
        return Appointment::active()
            ->forSpecialist($specialist->id)
            ->whereBetween('starts_at', [$from, $to])
            ->count();
    }
}
