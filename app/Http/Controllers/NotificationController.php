<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $notifications = $this->notificationService->getUserNotifications();
        return view('notifications.index', compact('notifications'));
    }

    public function read($id)
    {
        $this->notificationService->markAsRead($id);
        return redirect()->back();
    }
}