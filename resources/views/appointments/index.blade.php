@extends('layouts.app')

@section('title', 'My appointments — SmartBooking')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">My appointments</h1>
        <a href="{{ route('home') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
            + New booking
        </a>
    </div>

    @if ($appointments->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
            You have no appointments yet.
            <a href="{{ route('home') }}" class="text-indigo-600 hover:underline">Book your first one →</a>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">When</th>
                        <th class="px-4 py-3 font-medium">Service</th>
                        <th class="px-4 py-3 font-medium">Specialist</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($appointments as $appointment)
                        @php
                            $badge = match ($appointment->status->value) {
                                'confirmed' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-amber-100 text-amber-800',
                                'cancelled' => 'bg-slate-100 text-slate-500',
                                'completed' => 'bg-blue-100 text-blue-800',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-3 text-slate-700">{{ $appointment->starts_at->format('j M Y, H:i') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $appointment->service->name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $appointment->specialist->user->name }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
                                    {{ ucfirst($appointment->status->value) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($appointment->isCancellable())
                                    <form method="POST" action="{{ route('appointments.cancel', $appointment) }}"
                                          onsubmit="return confirm('Cancel this appointment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">
                                            Cancel
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $appointments->links() }}</div>
    @endif
@endsection
