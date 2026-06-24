<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(private readonly BookingService $booking) {}

    /**
     * The signed-in client's appointment history.
     */
    public function index(Request $request): View
    {
        $appointments = $request->user()->appointments()
            ->with(['service', 'specialist.user'])
            ->orderByDesc('starts_at')
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('cancel', $appointment);

        $this->booking->cancel($appointment, $request->input('reason'));

        return back()->with('status', 'Appointment cancelled. The slot is free again.');
    }
}
