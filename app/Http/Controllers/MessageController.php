<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MessageService;

class MessageController extends Controller
{
    protected $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $userClubs = $user ? $user->clubs()->with('users')->get() : collect();
        $selectedClub = null;
        $activeUser = null;
        $messages = collect();
        $isGroupChat = false;

        if ($request->has('club')) {
            $selectedClub = $userClubs->where('id', $request->club)->first();
            if ($selectedClub) {
                if ($request->has('user')) {
                    $activeUser = \App\Models\User::findOrFail($request->user);
                    $messages = $this->messageService->getChatHistory($activeUser->id, $selectedClub->id);
                } else {
                    $isGroupChat = true;
                    $messages = $this->messageService->getClubChatHistory($selectedClub->id);
                }
            }
        }

        return view('messages.index', compact('userClubs', 'selectedClub', 'activeUser', 'messages', 'isGroupChat'));
    }

    public function fetch(Request $request)
    {
        $userClubs = auth()->user()->clubs()->with('users')->get();
        $selectedClub = null;
        $messages = collect();
        $isGroupChat = false;

        if ($request->has('club')) {
            $selectedClub = $userClubs->where('id', $request->club)->first();
            if ($selectedClub) {
                if ($request->has('user') && $request->user != '') {
                    $messages = $this->messageService->getChatHistory($request->user, $selectedClub->id);
                } else {
                    $isGroupChat = true;
                    $messages = $this->messageService->getClubChatHistory($selectedClub->id);
                }
            }
        }

        return view('messages.partials.chat_messages', compact('messages', 'isGroupChat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string',
            'club_id' => 'required|exists:clubs,id',
            'receiver_id' => 'nullable|exists:users,id',
        ]);

        $this->messageService->sendMessage($data);

        if ($request->receiver_id) {
            return redirect()->route('messages.index', ['club' => $request->club_id, 'user' => $request->receiver_id]);
        }
        
        return redirect()->route('messages.index', ['club' => $request->club_id]);
    }
}