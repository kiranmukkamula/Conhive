<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MessageService
{
    public function getRecentConversations()
    {
        return User::where('id', '!=', Auth::id())->get();
    }

    public function getChatHistory($userId, $clubId)
    {
        $currentUserId = Auth::id();
        return Message::where(function($query) use ($currentUserId, $userId) {
            $query->where(function($q) use ($currentUserId, $userId) {
                $q->where('user_id', $currentUserId)->where('receiver_id', $userId);
            })->orWhere(function($q) use ($currentUserId, $userId) {
                $q->where('user_id', $userId)->where('receiver_id', $currentUserId);
            });
        })->where('club_id', $clubId)->orderBy('created_at', 'asc')->get();
    }

    public function getClubChatHistory($clubId)
    {
        return Message::with('user')
            ->where('club_id', $clubId)
            ->whereNull('receiver_id')
            ->orderBy('created_at', 'asc')->get();
    }

    public function sendMessage(array $data)
    {
        return Message::create([
            'user_id' => Auth::id(),
            'receiver_id' => $data['receiver_id'] ?? null,
            'club_id' => $data['club_id'],
            'content' => $data['content'],
            'is_read' => false
        ]);
    }
}