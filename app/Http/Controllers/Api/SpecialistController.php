<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SpecialistResource;
use App\Models\Service;
use App\Models\Specialist;
use App\Services\SlotService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class SpecialistController extends Controller
{
    public function __construct(private readonly SlotService $slots) {}

    public function index(): AnonymousResourceCollection
    {
        return SpecialistResource::collection(
            Specialist::active()->with(['user', 'services'])->get()
        );
    }

    public function show(Specialist $specialist): SpecialistResource
    {
        return new SpecialistResource($specialist->load(['user', 'services']));
    }

    /**
     * Available time slots for a specialist + service on a given date.
     * GET /api/specialists/{specialist}/availability?service_id=1&date=2026-07-01
     */
    public function availability(Request $request, Specialist $specialist): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'date' => ['required', 'date'],
        ]);

        $service = Service::findOrFail($validated['service_id']);

        if (! $specialist->services()->whereKey($service->id)->exists()) {
            throw ValidationException::withMessages([
                'service_id' => ['This specialist does not offer the selected service.'],
            ]);
        }

        $date = CarbonImmutable::parse($validated['date']);
        $slots = $this->slots->availableSlots($specialist, $service, $date);

        return response()->json([
            'data' => [
                'specialist_id' => $specialist->id,
                'service_id' => $service->id,
                'date' => $date->toDateString(),
                'slots' => $slots->map(fn (CarbonImmutable $s) => $s->format('H:i'))->all(),
            ],
        ]);
    }
}
