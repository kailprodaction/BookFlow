@php
    $specialistName = $appointment->specialist?->user?->name ?? 'your specialist';
@endphp
<x-mail::message>
# Appointment confirmed ✅

Hello,

Your booking has been confirmed. Here are the details:

- **Service:** {{ $appointment->service->name }}
- **Specialist:** {{ $specialistName }}
- **When:** {{ $appointment->starts_at->format('l, j F Y \a\t H:i') }}
- **Duration:** {{ $appointment->service->duration_minutes }} min
- **Price:** {{ number_format((float) $appointment->price, 2) }}

@if ($appointment->notes)
**Your note:** {{ $appointment->notes }}
@endif

You can cancel or reschedule from your appointment history.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
