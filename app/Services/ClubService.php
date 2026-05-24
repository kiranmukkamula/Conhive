<?php

namespace App\Services;

use App\Models\Club;
use App\Models\ClubMember;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ClubService
{
    /**
     * Get all clubs with their categories and member counts.
     */
    public function getAllClubs()
    {
        return Club::with(['category', 'members'])->withCount('members')->get();
    }

    /**
     * Get premium trending clubs based on membership size.
     */
    public function getTrendingClubs($limit = 3)
    {
        return Club::withCount('members')
            ->orderBy('members_count', 'desc')
            ->take($limit)
            ->get();
    }

    /**
     * Create a premium hobby club profile entity.
     */
    public function createClub(array $data)
    {
        $club = Club::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'user_id' => Auth::id(),
            'tags' => json_encode($data['tags'] ?? []),
        ]);

        ClubMember::create([
            'club_id' => $club->id,
            'user_id' => Auth::id(),
            'role' => 'owner',
            'status' => 'approved'
        ]);

        return $club;
    }

    /**
     * Build standard member join registration.
     */
    public function joinClub($clubId)
    {
        $userId = Auth::id();
        $club = Club::findOrFail($clubId);

        if (!$club->is_accepting_members) {
            throw new \Exception('This club is currently not accepting new members.');
        }

        // Prevent duplicates
        $exists = ClubMember::where('club_id', $clubId)->where('user_id', $userId)->exists();
        if ($exists) {
            return false;
        }

        $status = $club->requires_approval ? 'pending' : 'approved';

        $member = ClubMember::create([
            'club_id' => $clubId,
            'user_id' => $userId,
            'role' => 'member',
            'status' => $status
        ]);

        if ($status === 'pending') {
            \App\Models\Notification::create([
                'notifiable_id' => $club->user_id,
                'notifiable_type' => 'App\Models\User',
                'data' => Auth::user()->name . ' has requested to join your club ' . $club->name,
            ]);
        }

        return $member;
    }
}