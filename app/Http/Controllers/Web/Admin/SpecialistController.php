<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialist;
use Illuminate\View\View;

class SpecialistController extends Controller
{
    public function index(): View
    {
        $specialists = Specialist::with(['user', 'services', 'schedules'])
            ->withCount(['appointments as upcoming_count' => fn ($q) => $q->active()->where('starts_at', '>', now())])
            ->get();

        return view('admin.specialists.index', compact('specialists'));
    }

    public function show(Specialist $specialist): View
    {
        $specialist->load(['user', 'services', 'schedules', 'daysOff']);

        $upcoming = $specialist->appointments()
            ->active()
            ->where('starts_at', '>', now())
            ->with(['service', 'client'])
            ->orderBy('starts_at')
            ->get();

        return view('admin.specialists.show', compact('specialist', 'upcoming'));
    }
}
