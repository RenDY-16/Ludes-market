<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function write(string $activity, ?int $userId = null): void
    {
        try {
            LogAktivitas::create([
                'user_id' => $userId ?? Auth::id(),
                'aktivitas' => $activity,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable) {
            // Audit logging must never break the primary transaction flow.
        }
    }
}
