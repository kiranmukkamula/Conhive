<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /**
     * Fetch user notifications safely mapping to native column parameters
     */
    public function getUserNotifications()
    {
        return Notification::where('notifiable_id', Auth::id()) // FIXED: user_id changed to notifiable_id
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Mark an alert tracking item as read
     */
    public function markAsRead($id)
    {
        return Notification::where('id', $id)
            ->where('notifiable_id', Auth::id()) // FIXED: user_id changed to notifiable_id
            ->update(['is_read' => true]);
    }
}