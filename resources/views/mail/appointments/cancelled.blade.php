@php
    $specialistName = $appointment->specialist?->user?->name ?? 'your specialist';
@endphp
<x-mail::message>
# Appointment cancelled

Hello,

Your appointment has been cancelled:

- **Service:** {{ $appointment->service->name }}
- **Specialist:** {{ $specialistName }}
- **Was scheduled for:** {{ $appointment->starts_at->format('l, j F Y \a\t H:i') }}

The time slot is now free again. You are welcome to book another time whenever suits you.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
