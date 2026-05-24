<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class FeedService
{
    /**
     * Fetch the global discussion stream with interactive counters.
     */
    public function getGlobalFeed()
    {
        return Post::with(['user', 'club', 'comments.user', 'likes'])
            ->withCount(['likes', 'comments'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Create a text post entry inside the global timeline.
     */
    public function createPost(array $data)
    {
        return Post::create([
            'content' => $data['content'],
            'user_id' => Auth::id(),
            'club_id' => $data['club_id'] ?? null,
            'image' => $data['image'] ?? null,
        ]);
    }

    /**
     * Toggle a discussion post like interaction status.
     */
    public function toggleLike($postId)
    {
        $userId = Auth::id();
        $existingLike = Like::where('post_id', $postId)->where('user_id', $userId)->first();

        if ($existingLike) {
            $existingLike->delete();
            return 'unliked';
        }

        Like::create([
            'post_id' => $postId,
            'user_id' => $userId,
        ]);
        return 'liked';
    }

    /**
     * Add an engagement reply comment statement to an entry.
     */
    public function addComment(array $data)
    {
        return Comment::create([
            'content' => $data['content'],
            'post_id' => $data['post_id'],
            'user_id' => Auth::id(),
        ]);
    }
}