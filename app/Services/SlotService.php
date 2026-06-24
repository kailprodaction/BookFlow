<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Specialist;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Computes available appointment slots for a specialist on a given day,
 * taking working hours, days off, existing bookings and the service
 * duration into account.
 */
class SlotService
{
    /**
     * Slots that exist in the working schedule for the day (day-off and past
     * slots removed) but WITHOUT excluding already-booked times.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public function workingSlots(Specialist $specialist, Service $service, CarbonInterface $date): Collection
    {
        $date = CarbonImmutable::parse($date)->startOfDay();

        if ($this->isDayOff($specialist, $date)) {
            return collect();
        }

        $duration = $service->duration_minutes;
        $now = CarbonImmutable::now();
        $slots = collect();

        foreach ($this->workingHoursFor($specialist, $date) as $window) {
            $cursor = $window['start'];

            // Step through the working window in service-sized increments.
            while ($cursor->copy()->addMinutes($duration)->lessThanOrEqualTo($window['end'])) {
                if ($cursor->greaterThan($now)) {
                    $slots->push($cursor);
                }
                $cursor = $cursor->addMinutes($duration);
            }
        }

        return $slots->values();
    }

    /**
     * Working slots that are also free of overlapping bookings.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public function availableSlots(Specialist $specialist, Service $service, CarbonInterface $date): Collection
    {
        $taken = $this->bookedIntervalsFor($specialist, CarbonImmutable::parse($date));
        $duration = $service->duration_minutes;

        return $this->workingSlots($specialist, $service, $date)
            ->reject(fn (CarbonImmutable $start) => $this->overlapsAny(
                $start,
                $start->addMinutes($duration),
                $taken,
            ))
            ->values();
    }

    /**
     * Does the slot fall on a valid working-hours boundary (ignoring bookings)?
     */
    public function fitsWorkingHours(Specialist $specialist, Service $service, CarbonInterface $start): bool
    {
        $start = CarbonImmutable::parse($start);

        return $this->workingSlots($specialist, $service, $start)
            ->contains(fn (CarbonImmutable $slot) => $slot->equalTo($start));
    }

    /**
     * Is the specific slot [start, start+duration) bookable right now?
     */
    public function isSlotAvailable(Specialist $specialist, Service $service, CarbonInterface $start): bool
    {
        $start = CarbonImmutable::parse($start);

        return $this->availableSlots($specialist, $service, $start)
            ->contains(fn (CarbonImmutable $slot) => $slot->equalTo($start));
    }

    public function isDayOff(Specialist $specialist, CarbonInterface $date): bool
    {
        $date = CarbonImmutable::parse($date)->toDateString();

        return $specialist->daysOff()
            ->whereDate('date', $date)
            ->exists()
            // Global days off are stored with a null specialist_id.
            || \App\Models\DayOff::whereNull('specialist_id')
                ->whereDate('date', $date)
                ->exists();
    }

    /**
     * @return Collection<int, array{start: CarbonImmutable, end: CarbonImmutable}>
     */
    private function workingHoursFor(Specialist $specialist, CarbonImmutable $date): Collection
    {
        return $specialist->schedules()
            ->where('weekday', $date->dayOfWeek)
            ->get()
            ->map(fn ($schedule) => [
                'start' => $date->setTimeFromTimeString($schedule->start_time),
                'end' => $date->setTimeFromTimeString($schedule->end_time),
            ]);
    }

    /**
     * @return Collection<int, array{start: CarbonImmutable, end: CarbonImmutable}>
     */
    private function bookedIntervalsFor(Specialist $specialist, CarbonImmutable $date): Collection
    {
        return Appointment::query()
            ->active()
            ->forSpecialist($specialist->id)
            ->whereBetween('starts_at', [$date->startOfDay(), $date->endOfDay()])
            ->get(['starts_at', 'ends_at'])
            ->map(fn (Appointment $a) => [
                'start' => CarbonImmutable::parse($a->starts_at),
                'end' => CarbonImmutable::parse($a->ends_at),
            ]);
    }

    /**
     * @param  Collection<int, array{start: CarbonImmutable, end: CarbonImmutable}>  $intervals
     */
    private function overlapsAny(CarbonImmutable $start, CarbonImmutable $end, Collection $intervals): bool
    {
        return $intervals->contains(
            fn (array $i) => $start->lessThan($i['end']) && $end->greaterThan($i['start'])
        );
    }
}
