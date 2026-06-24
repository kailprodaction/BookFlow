<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialist_id',
        'service_id',
        'starts_at',
        'ends_at',
        'price',
        'status',
        'notes',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'active_slot' => 'datetime',
            'price' => 'decimal:2',
            'status' => AppointmentStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // Keep the double-booking guard column in sync with status/start time.
        // active_slot mirrors starts_at while the appointment occupies the slot,
        // and is NULLed out once cancelled so the slot frees up. The unique index
        // (specialist_id, active_slot) does the actual enforcement at the DB level.
        static::saving(function (Appointment $appointment): void {
            $status = $appointment->status instanceof AppointmentStatus
                ? $appointment->status
                : AppointmentStatus::from((string) $appointment->status);

            $appointment->active_slot = $status->isActive() ? $appointment->starts_at : null;
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, [AppointmentStatus::Pending, AppointmentStatus::Confirmed], true)
            && $this->starts_at->isFuture();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotNull('active_slot');
    }

    public function scopeForSpecialist(Builder $query, int $specialistId): Builder
    {
        return $query->where('specialist_id', $specialistId);
    }

    public function scopeOverlapping(Builder $query, string $startsAt, string $endsAt): Builder
    {
        // Two intervals overlap when each starts before the other ends.
        return $query->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt);
    }
}
