<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    /**
     * Statuses that still occupy the specialist's time slot.
     */
    public function isActive(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed, self::Completed], true);
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
