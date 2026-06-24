@extends('layouts.app')

@section('title', 'Book '.$service->name)

@section('content')
    <a href="{{ route('home') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to services</a>

    <div class="mt-4 mb-6">
        <h1 class="text-2xl font-bold text-slate-900">{{ $service->name }}</h1>
        <p class="mt-1 text-slate-500">
            {{ $service->duration_minutes }} min · ${{ number_format((float) $service->price, 2) }}
        </p>
    </div>

    @if ($specialists->isEmpty())
        <p class="text-slate-500">No specialists currently offer this service.</p>
    @else
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            {{-- Step 1 & 2: choose specialist + date (GET reloads with slots) --}}
            <form method="GET" action="{{ route('book', $service) }}" class="grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Specialist</label>
                    <select name="specialist_id" class="mt-1 w-full rounded-md border-slate-300 shadow-sm">
                        <option value="">— select —</option>
                        @foreach ($specialists as $sp)
                            <option value="{{ $sp->id }}" @selected($selectedSpecialist && $selectedSpecialist->id === $sp->id)>
                                {{ $sp->user->name }} @if($sp->title) ({{ $sp->title }}) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Date</label>
                    <input type="date" name="date" value="{{ $date->toDateString() }}"
                           min="{{ now()->toDateString() }}"
                           class="mt-1 w-full rounded-md border-slate-300 shadow-sm">
                </div>
                <button class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Show slots
                </button>
            </form>

            {{-- Step 3: pick a slot --}}
            @if ($selectedSpecialist)
                <hr class="my-5 border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">
                    Available slots — {{ $selectedSpecialist->user->name }}, {{ $date->format('l, j F Y') }}
                </h3>

                @if ($slots->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">No free slots on this day. Try another date.</p>
                @else
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($slots as $slot)
                            <form method="POST" action="{{ route('appointments.store') }}">
                                @csrf
                                <input type="hidden" name="specialist_id" value="{{ $selectedSpecialist->id }}">
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <input type="hidden" name="starts_at" value="{{ $slot->format('Y-m-d H:i:s') }}">
                                <button class="rounded-md border border-indigo-200 bg-indigo-50 px-3 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-100">
                                    {{ $slot->format('H:i') }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                    @guest
                        <p class="mt-4 text-sm text-amber-700">
                            You'll need to <a href="{{ route('login') }}" class="underline">log in</a> to confirm a booking.
                        </p>
                    @endguest
                @endif
            @endif
        </div>
    @endif
@endsection
