<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogger
{
    public function log(User $user, string $activity, string $description, ?string $ipAddress): AuditLog
    {
        return AuditLog::create([
            'user_id' => $user->id,
            'activity' => $activity,
            'description' => $description,
            'ip_address' => $ipAddress,
        ]);
    }
}
