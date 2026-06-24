<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a requested time slot cannot be booked: it is outside working
 * hours, falls on a day off, is in the past, or was just taken by someone else.
 */
class SlotUnavailableException extends RuntimeException
{
    public static function taken(): self
    {
        return new self('This time slot is no longer available.');
    }

    public static function outsideWorkingHours(): self
    {
        return new self('The selected time is outside the specialist working hours.');
    }

    public static function dayOff(): self
    {
        return new self('The specialist is not working on the selected day.');
    }

    public static function inThePast(): self
    {
        return new self('The selected time is in the past.');
    }

    public static function serviceNotOffered(): self
    {
        return new self('This specialist does not offer the selected service.');
    }
}
