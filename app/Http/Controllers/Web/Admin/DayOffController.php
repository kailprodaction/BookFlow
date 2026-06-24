<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\DayOff;
use App\Models\Specialist;
use App\Services\ActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DayOffController extends Controller
{
    public function __construct(private readonly ActionLogger $logger) {}

    public function index(): View
    {
        $daysOff = DayOff::with('specialist.user')->orderByDesc('date')->get();
        $specialists = Specialist::with('user')->get();

        return view('admin.days-off.index', compact('daysOff', 'specialists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'specialist_id' => ['nullable', 'integer', 'exists:specialists,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        // specialist_id = null means a global (all-specialists) day off.
        $dayOff = DayOff::updateOrCreate(
            ['specialist_id' => $data['specialist_id'] ?? null, 'date' => $data['date']],
            ['reason' => $data['reason'] ?? null],
        );

        $this->logger->log('admin.dayoff.created', $dayOff, "Day off added for {$data['date']}");

        return back()->with('status', 'Day off saved.');
    }

    public function destroy(DayOff $dayOff): RedirectResponse
    {
        $dayOff->delete();
        $this->logger->log('admin.dayoff.deleted', null, 'Day off removed');

        return back()->with('status', 'Day off removed.');
    }
}
