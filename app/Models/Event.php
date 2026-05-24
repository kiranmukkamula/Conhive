<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'club_id',
        'user_id',
    ];

    /**
     * Get the club that hosts this event.
     */
    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    /**
     * Get the user who created this event.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * FIXED: Define the relationship for attendees/registrations
     */
    public function registrations()
    {
        // Explicitly map the foreign key to resolve the column lookup collision
        return $this->hasMany(EventRegistration::class, 'event_id');
    }
}