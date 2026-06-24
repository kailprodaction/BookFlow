<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RescheduleAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Specialist;
use App\Services\BookingService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AppointmentController extends Controller
{
    public function __construct(private readonly BookingService $booking) {}

    /**
     * The authenticated client's appointment history.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $appointments = $request->user()->appointments()
            ->with(['service', 'specialist.user'])
            ->orderByDesc('starts_at')
            ->paginate(15);

        return AppointmentResource::collection($appointments);
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $specialist = Specialist::findOrFail($request->integer('specialist_id'));
        $service = Service::findOrFail($request->integer('service_id'));

        $appointment = $this->booking->book(
            $request->user(),
            $specialist,
            $service,
            CarbonImmutable::parse($request->string('starts_at')),
            $request->input('notes'),
        );

        return (new AppointmentResource($appointment->load(['service', 'specialist.user'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Appointment $appointment): AppointmentResource
    {
        $this->authorize('view', $appointment);

        return new AppointmentResource($appointment->load(['service', 'specialist.user']));
    }

    public function reschedule(RescheduleAppointmentRequest $request, Appointment $appointment): AppointmentResource
    {
        $this->authorize('reschedule', $appointment);

        $appointment = $this->booking->reschedule(
            $appointment,
            CarbonImmutable::parse($request->string('starts_at')),
        );

        return new AppointmentResource($appointment->load(['service', 'specialist.user']));
    }

    public function cancel(Request $request, Appointment $appointment): AppointmentResource
    {
        $this->authorize('cancel', $appointment);

        $appointment = $this->booking->cancel($appointment, $request->input('reason'));

        return new AppointmentResource($appointment->load(['service', 'specialist.user']));
    }
}
