<?php

namespace App\Services;

use App\Models\User;
use App\Models\Club;
use App\Models\Event;
use App\Models\ActivityLog;

class AdminService
{
    public function getSystemMetrics()
    {
        return [
            'users_count' => User::count(),
            'clubs_count' => Club::count(),
            'events_count' => Event::count(),
            'logs' => ActivityLog::with('user')->orderBy('created_at', 'desc')->take(10)->get()
        ];
    }
}