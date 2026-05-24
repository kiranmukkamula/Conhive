<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "=== DATABASE VERIFICATION ===\n";
echo "Users: " . \App\Models\User::count() . "\n";
echo "Clubs: " . \App\Models\Club::count() . "\n";
echo "Club Members: " . \App\Models\ClubMember::count() . "\n";
echo "Posts: " . \App\Models\Post::count() . "\n";
echo "Comments: " . \App\Models\Comment::count() . "\n";
echo "Likes: " . \App\Models\Like::count() . "\n";
echo "Events: " . \App\Models\Event::count() . "\n";
echo "\n=== CLUB DETAILS ===\n";

$clubs = \App\Models\Club::with('members', 'posts', 'creator')->get();
foreach ($clubs as $club) {
    echo "\nClub: {$club->name}\n";
    echo "  Creator: {$club->creator->name}\n";
    echo "  Members: {$club->members->count()}\n";
    echo "  Posts: {$club->posts->count()}\n";
    
    foreach ($club->posts as $post) {
        echo "    - Post by {$post->user->name}: " . substr($post->content, 0, 40) . "...\n";
        echo "      Comments: {$post->comments->count()}, Likes: {$post->likes->count()}\n";
    }
}
