<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Authenticatable;

class AuditService
{
    public function record(string $action, object|array|null $payload = null, ?Authenticatable $actor = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $actor?->getAuthIdentifier(),
            'action' => $action,
            'payload' => is_object($payload) ? (array) $payload : $payload,
        ]);
    }
}
