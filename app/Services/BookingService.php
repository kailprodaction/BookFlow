<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Exceptions\SlotUnavailableException;
use App\Mail\AppointmentBookedMail;
use App\Mail\AppointmentCancelledMail;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Specialist;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BookingService
{
    public function __construct(
        private readonly SlotService $slots,
        private readonly ActionLogger $logger,
    ) {}

    /**
     * Book an appointment. Protected against double-booking on three layers:
     *  1. Application check that the slot is free (fast, friendly errors).
     *  2. A row-level lock on overlapping appointments inside a transaction.
     *  3. A unique DB index (specialist_id, active_slot) as the last-resort guard
     *     that turns a lost race into a catchable exception.
     */
    public function book(
        User $client,
        Specialist $specialist,
        Service $service,
        CarbonInterface $startsAt,
        ?string $notes = null,
    ): Appointment {
        $start = CarbonImmutable::parse($startsAt);
        $end = $start->addMinutes($service->duration_minutes);

        $this->assertServiceOffered($specialist, $service);
        $this->assertNotPast($start);
        $this->assertWithinSchedule($specialist, $service, $start);

        try {
            $appointment = DB::transaction(function () use ($client, $specialist, $service, $start, $end, $notes) {
                // Lock any overlapping active rows for this specialist so a
                // concurrent booking blocks here until we commit.
                $conflict = Appointment::query()
                    ->active()
                    ->forSpecialist($specialist->id)
                    ->overlapping($start->toDateTimeString(), $end->toDateTimeString())
                    ->lockForUpdate()
                    ->exists();

                if ($conflict) {
                    throw SlotUnavailableException::taken();
                }

                $appointment = Appointment::create([
                    'user_id' => $client->id,
                    'specialist_id' => $specialist->id,
                    'service_id' => $service->id,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'price' => $service->price,
                    'status' => AppointmentStatus::Confirmed,
                    'notes' => $notes,
                ]);

                $this->logger->log(
                    'appointment.booked',
                    $appointment,
                    "{$client->name} booked {$service->name}",
                    ['starts_at' => $start->toDateTimeString()],
                );

                return $appointment;
            });
        } catch (UniqueConstraintViolationException) {
            // Two requests slipped past the lock for the exact same start time.
            throw SlotUnavailableException::taken();
        } catch (QueryException $e) {
            if ($this->isDuplicateSlot($e)) {
                throw SlotUnavailableException::taken();
            }
            throw $e;
        }

        Mail::to($client->email)->queue(new AppointmentBookedMail($appointment));

        return $appointment;
    }

    public function cancel(Appointment $appointment, ?string $reason = null): Appointment
    {
        if (! $appointment->isCancellable()) {
            throw new SlotUnavailableException('This appointment can no longer be cancelled.');
        }

        return DB::transaction(function () use ($appointment, $reason) {
            $appointment->update([
                'status' => AppointmentStatus::Cancelled,
                'cancelled_at' => now(),
                // active_slot is set to NULL by the model's saving hook, which
                // immediately frees the slot for other clients.
            ]);

            $this->logger->log(
                'appointment.cancelled',
                $appointment,
                'Appointment cancelled',
                ['reason' => $reason],
            );

            Mail::to($appointment->client->email)->queue(new AppointmentCancelledMail($appointment));

            return $appointment;
        });
    }

    /**
     * Move an appointment to a new start time. Implemented as an atomic
     * re-book: the old slot is released and the new one claimed in one go.
     */
    public function reschedule(Appointment $appointment, CarbonInterface $newStart): Appointment
    {
        $specialist = $appointment->specialist;
        $service = $appointment->service;
        $start = CarbonImmutable::parse($newStart);
        $end = $start->addMinutes($service->duration_minutes);

        $this->assertNotPast($start);
        $this->assertWithinSchedule($specialist, $service, $start);

        try {
            return DB::transaction(function () use ($appointment, $specialist, $start, $end) {
                $conflict = Appointment::query()
                    ->active()
                    ->forSpecialist($specialist->id)
                    ->where('id', '!=', $appointment->id)
                    ->overlapping($start->toDateTimeString(), $end->toDateTimeString())
                    ->lockForUpdate()
                    ->exists();

                if ($conflict) {
                    throw SlotUnavailableException::taken();
                }

                $appointment->update([
                    'starts_at' => $start,
                    'ends_at' => $end,
                ]);

                $this->logger->log(
                    'appointment.rescheduled',
                    $appointment,
                    'Appointment rescheduled',
                    ['starts_at' => $start->toDateTimeString()],
                );

                return $appointment;
            });
        } catch (UniqueConstraintViolationException) {
            throw SlotUnavailableException::taken();
        }
    }

    private function assertServiceOffered(Specialist $specialist, Service $service): void
    {
        if (! $specialist->services()->whereKey($service->id)->exists()) {
            throw SlotUnavailableException::serviceNotOffered();
        }
    }

    private function assertNotPast(CarbonImmutable $start): void
    {
        if ($start->isPast()) {
            throw SlotUnavailableException::inThePast();
        }
    }

    private function assertWithinSchedule(Specialist $specialist, Service $service, CarbonImmutable $start): void
    {
        if ($this->slots->isDayOff($specialist, $start)) {
            throw SlotUnavailableException::dayOff();
        }

        // Only validate the working-hours grid here; whether the slot is already
        // taken is decided atomically inside the booking transaction so we don't
        // conflate "outside hours" with "just got taken".
        if (! $this->slots->fitsWorkingHours($specialist, $service, $start)) {
            throw SlotUnavailableException::outsideWorkingHours();
        }
    }

    private function isDuplicateSlot(QueryException $e): bool
    {
        return ($e->errorInfo[1] ?? null) === 1062; // MySQL duplicate entry
    }
}
