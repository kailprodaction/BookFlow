<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Appointment
 */
class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'starts_at' => $this->starts_at->toIso8601String(),
            'ends_at' => $this->ends_at->toIso8601String(),
            'price' => (float) $this->price,
            'notes' => $this->notes,
            'cancellable' => $this->isCancellable(),
            'service' => new ServiceResource($this->whenLoaded('service')),
            'specialist' => new SpecialistResource($this->whenLoaded('specialist')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
