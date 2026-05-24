<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Auth;

class EventService
{
    /**
     * Fetch all upcoming scheduled events with club relationships and attendee tallies.
     */
    public function getUpcomingEvents()
    {
        return Event::with(['club', 'registrations'])
            ->withCount('registrations')
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->get();
    }

    public function getEventsForClub($clubId)
    {
        return Event::with('club')
            ->where('club_id', $clubId)
            ->orderBy('event_date', 'asc')
            ->get();
    }

    /**
     * Create a new event entry tied to a specific club.
     */
    public function createEvent(array $data)
    {
        return Event::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'event_date' => $data['event_date'],
            'location' => $data['location'] ?? 'Virtual Hub',
            'club_id' => $data['club_id'],
            'user_id' => Auth::id(),
        ]);
    }

    /**
     * Register a unique user RSVP for a scheduled event.
     */
    public function rsvpToEvent($eventId)
    {
        $userId = Auth::id();

        // Enforce strict protection against duplicate entries
        $exists = EventRegistration::where('event_id', $eventId)
            ->where('user_id', $userId)
            ->exists();

        if ($exists) {
            return false;
        }

        return EventRegistration::create([
            'event_id' => $eventId,
            'user_id' => $userId,
            'status' => 'attending'
        ]);
    }
}