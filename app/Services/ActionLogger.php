<?php

namespace App\Services;

use App\Models\ActionLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Writes audit-trail entries for important domain actions.
 */
class ActionLogger
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public function log(string $action, ?Model $subject = null, ?string $description = null, array $properties = []): ActionLog
    {
        return ActionLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'loggable_type' => $subject?->getMorphClass(),
            'loggable_id' => $subject?->getKey(),
            'description' => $description,
            'properties' => $properties ?: null,
            'ip_address' => Request::ip(),
        ]);
    }
}
