<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FeedService;

class FeedController extends Controller
{
    protected $feedService;

    public function __construct(FeedService $feedService)
    {
        $this->feedService = $feedService;
    }

    public function index()
    {
        $posts = $this->feedService->getGlobalFeed();
        $userClubs = auth()->check() ? auth()->user()->clubs : collect();
        return view('feed.index', compact('posts', 'userClubs'));
    }

    public function storePost(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string|max:1000',
            'club_id' => 'nullable|exists:clubs,id',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = '/storage/' . $request->file('image')->store('posts', 'public');
        }

        $this->feedService->createPost($data);

        return redirect()->route('feed.index')->with('success', 'Shared with the hive community!');
    }

    public function storeComment(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string|max:500',
            'post_id' => 'required|exists:posts,id',
        ]);

        $this->feedService->addComment($data);

        return redirect()->route('feed.index')->with('success', 'Comment appended successfully!');
    }

    public function like($id)
    {
        $status = $this->feedService->toggleLike($id);
        return redirect()->route('feed.index');
    }
}