<?php

namespace App\Http\Controllers;

use App\Services\AdminService;
use App\Models\Club;
use App\Models\ClubMember;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function index()
    {
        $metrics = $this->adminService->getSystemMetrics();
        $club = Club::where('user_id', auth()->id())->first();
        $pendingRequests = collect();
        $members = collect();
        if ($club) {
            $pendingRequests = ClubMember::where('club_id', $club->id)->where('status', 'pending')->with('user')->get();
            $members = ClubMember::where('club_id', $club->id)->where('status', 'approved')->with('user')->get();
        }
        return view('admin.index', compact('metrics', 'club', 'pendingRequests', 'members'));
    }

    public function approveRequest($id) {
        $member = ClubMember::findOrFail($id);
        if ($member->club->user_id !== auth()->id()) abort(403);
        $member->update(['status' => 'approved']);
        
        \App\Models\Notification::create([
            'notifiable_id' => $member->user_id,
            'notifiable_type' => 'App\Models\User',
            'data' => 'Your request to join the club ' . $member->club->name . ' has been approved!'
        ]);
        return back()->with('success', 'Member approved successfully.');
    }

    public function rejectRequest($id) {
        $member = ClubMember::findOrFail($id);
        if ($member->club->user_id !== auth()->id()) abort(403);
        \App\Models\Notification::create([
            'notifiable_id' => $member->user_id,
            'notifiable_type' => 'App\Models\User',
            'data' => 'Your request to join the club ' . $member->club->name . ' has been rejected.'
        ]);

        $member->delete();
        return back()->with('success', 'Member request rejected.');
    }

    public function updateClubSettings(Request $request) {
        $club = Club::where('user_id', auth()->id())->firstOrFail();
        $club->update([
            'requires_approval' => $request->has('requires_approval'),
            'is_accepting_members' => $request->has('is_accepting_members'),
        ]);
        return back()->with('success', 'Club settings updated.');
    }
}