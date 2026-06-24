@extends('layouts.app')

@section('title', 'Services — SmartBooking')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Book a service</h1>
        <p class="mt-1 text-slate-500">Pick a service, choose a specialist and a free time slot.</p>
    </div>

    @if ($services->isEmpty())
        <p class="text-slate-500">No services available right now.</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <div class="flex flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">{{ $service->name }}</h2>
                    <p class="mt-1 flex-1 text-sm text-slate-500">{{ $service->description }}</p>
                    <div class="mt-4 flex items-center justify-between text-sm">
                        <span class="text-slate-500">{{ $service->duration_minutes }} min</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $service->price, 2) }}</span>
                    </div>
                    <a href="{{ route('book', $service) }}"
                       class="mt-4 inline-flex justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                        Book now
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
