<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ClubService;
use App\Models\Category;
use App\Models\Club;

class ClubController extends Controller
{
    protected $clubService;

    public function __construct(ClubService $clubService)
    {
        $this->clubService = $clubService;
    }

    public function index()
    {
        $clubs = $this->clubService->getAllClubs();
        $trending = $this->clubService->getTrendingClubs(3);
        $categories = Category::all(); // Used for database relationship binding in forms

        return view('clubs.index', compact('clubs', 'trending', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Optional array format parsing for tags element field
        $data['tags'] = ['Hobby', 'Community'];

        if (auth()->user()->clubs()->wherePivot('role', 'owner')->exists() || Club::where('user_id', auth()->id())->exists()) {
            return redirect()->back()->with('error', 'You can only own one club.');
        }

        $this->clubService->createClub($data);

        return redirect()->route('clubs.index')->with('success', 'Club spawned successfully!');
    }

    public function join($id)
    {
        try {
            $member = $this->clubService->joinClub($id);
            if (!$member) {
                return redirect()->route('clubs.index')->with('error', 'You are already in this club!');
            }
            if ($member->status === 'pending') {
                $adminName = $member->club->creator->name ?? 'Admin';
                return redirect()->route('clubs.index')->with('join_pending', 'request has sent to admin:' . $adminName);
            }
            return redirect()->route('clubs.index')->with('join_success', 'Successfully added to club! Please visit events session.');
        } catch (\Exception $e) {
            return redirect()->route('clubs.index')->with('error', $e->getMessage());
        }
    }
}