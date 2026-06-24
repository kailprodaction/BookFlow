<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Service;
use App\Models\Specialist;
use App\Services\BookingService;
use App\Services\SlotService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private readonly SlotService $slots,
        private readonly BookingService $booking,
    ) {}

    /**
     * Home page: catalog of bookable services.
     */
    public function home(): View
    {
        $services = Service::active()->orderBy('name')->get();

        return view('home', compact('services'));
    }

    /**
     * Booking page for a service. When a specialist and date are chosen
     * (via query string) the available slots are rendered server-side.
     */
    public function show(Request $request, Service $service): View
    {
        abort_unless($service->is_active, 404);

        $specialists = $service->specialists()->active()->with('user')->get();

        $selectedSpecialist = null;
        $date = $request->filled('date')
            ? CarbonImmutable::parse($request->string('date')->value())
            : CarbonImmutable::today();

        $slots = collect();

        if ($request->filled('specialist_id')) {
            $selectedSpecialist = $specialists->firstWhere('id', (int) $request->integer('specialist_id'));

            if ($selectedSpecialist) {
                $slots = $this->slots->availableSlots($selectedSpecialist, $service, $date);
            }
        }

        return view('book', [
            'service' => $service,
            'specialists' => $specialists,
            'selectedSpecialist' => $selectedSpecialist,
            'date' => $date,
            'slots' => $slots,
        ]);
    }

    /**
     * Create a booking from the web form.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $specialist = Specialist::findOrFail($request->integer('specialist_id'));
        $service = Service::findOrFail($request->integer('service_id'));

        // SlotUnavailableException is rendered as a redirect-back error by the
        // global handler in bootstrap/app.php.
        $this->booking->book(
            $request->user(),
            $specialist,
            $service,
            CarbonImmutable::parse($request->string('starts_at')->value()),
            $request->input('notes'),
        );

        return redirect()->route('appointments.index')
            ->with('status', 'Your appointment has been booked!');
    }
}
