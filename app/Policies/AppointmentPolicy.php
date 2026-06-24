<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    /**
     * Admins may do anything; checked before every other ability.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $this->owns($user, $appointment) || $this->isAssignedSpecialist($user, $appointment);
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        return $this->owns($user, $appointment);
    }

    public function reschedule(User $user, Appointment $appointment): bool
    {
        return $this->owns($user, $appointment);
    }

    private function owns(User $user, Appointment $appointment): bool
    {
        return $appointment->user_id === $user->id;
    }

    private function isAssignedSpecialist(User $user, Appointment $appointment): bool
    {
        return $user->isSpecialist()
            && $user->specialist
            && $appointment->specialist_id === $user->specialist->id;
    }
}
