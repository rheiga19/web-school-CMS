<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    /**
     * Log an activity
     *
     * @param string $description The description of the activity
     * @param string $activityType The type of activity (create, update, delete, etc.)
     * @return void
     */
    public static function log($description, $activityType = 'info')
    {
        if (!Auth::check()) {
            return;
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'ip_address' => Request::ip(),
            'activity_type' => $activityType,
        ]);
    }
}
