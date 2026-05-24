<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EventService;
use App\Models\Club;

class EventController extends Controller
{
    protected $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    public function index($club_id = null)
    {
        $user = auth()->user();
        $userClubs = $user ? $user->clubs : collect();
        $selectedClub = null;
        $events = collect();

        if ($club_id) {
            $selectedClub = $userClubs->where('id', $club_id)->first();
            if ($selectedClub) {
                $events = $this->eventService->getEventsForClub($club_id);
            }
        }

        $adminClubs = $user ? Club::where('user_id', $user->id)->get() : collect();

        return view('events.index', compact('userClubs', 'selectedClub', 'events', 'adminClubs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date|after:now',
            'location' => 'nullable|string|max:255',
            'club_id' => 'required|exists:clubs,id',
        ]);

        $club = Club::findOrFail($data['club_id']);
        if ($club->user_id !== auth()->id()) {
            abort(403, 'You can only create events for clubs you manage.');
        }

        $this->eventService->createEvent($data);

        return redirect()->route('events.index')->with('success', 'Event scheduled successfully!');
    }

    // RSVP method removed as per requirements
}