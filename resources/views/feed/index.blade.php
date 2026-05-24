<x-layouts.app>
    <div class="mb-8">
        <h1 class="text-2xl font-heading font-bold text-brand-dark tracking-tight">Community Feed</h1>
        <p class="text-sm text-brand-muted">Share insights, start group discussions, and review timeline activity updates.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-brand-primary/5 border border-brand-primary/20 rounded-xl text-brand-primary text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <form action="{{ route('feed.post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-full bg-brand-primary text-brand-accent font-semibold flex items-center justify-center text-xs shadow-inner shrink-0 mt-1">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                        </div>
                        <textarea name="content" rows="3" placeholder="What's happening in your club network today?" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary placeholder-brand-muted/60"></textarea>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-brand-border">
                        <div class="flex space-x-3">
                            <label class="cursor-pointer text-brand-muted hover:text-brand-primary transition-colors flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-xs font-medium">Attach Image</span>
                                <input type="file" name="image" class="hidden" accept="image/*">
                            </label>
                            
                            <select name="club_id" class="text-xs bg-brand-bg border border-brand-border rounded-md px-2 py-1 text-brand-dark focus:outline-hidden">
                                <option value="">Global Community</option>
                                @if(isset($userClubs))
                                    @foreach($userClubs as $club)
                                        <option value="{{ $club->id }}">{{ $club->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <x-button type="submit" variant="primary" size="sm">Share Post</x-button>
                    </div>
                </form>
            </x-card>

            <div class="space-y-6">
                @forelse($posts as $post)
                    <x-card>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-brand-dark border border-brand-border text-brand-accent font-semibold flex items-center justify-center text-xs shadow-inner">
                                    {{ strtoupper(substr($post->user->name ?? 'M', 0, 2)) }}
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-brand-dark">
                                        {{ $post->user->name ?? 'Hive Creator' }}
                                        @if($post->club)
                                            <span class="text-brand-muted font-normal text-xs ml-1">• {{ $post->club->name }}</span>
                                        @endif
                                    </h4>
                                    <span class="text-[10px] text-brand-muted font-medium">{{ $post->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-sm text-brand-dark leading-relaxed mb-4">{{ $post->content }}</p>
                        @if($post->image)
                            <div class="mb-4 rounded-xl overflow-hidden shadow-sm">
                                <img src="{{ $post->image }}" alt="Post image" class="w-full object-cover max-h-96">
                            </div>
                        @endif

                        <div class="pt-3 border-t border-brand-border flex items-center space-x-6 text-xs font-semibold text-brand-muted">
                            <form action="{{ route('feed.post.like', $post->id) }}" method="POST" class="inline">
                                @csrf
                                @php
                                    $isLiked = $post->likes->where('user_id', auth()->id())->isNotEmpty();
                                @endphp
                                <button type="submit" class="flex items-center space-x-1.5 cursor-pointer {{ $isLiked ? 'text-red-500 hover:text-red-600' : 'hover:text-brand-primary' }}">
                                    <svg class="w-4 h-4 {{ $isLiked ? 'fill-current' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    <span>{{ $post->likes_count }} Likes</span>
                                </button>
                            </form>
                            <span class="flex items-center space-x-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                <span>{{ $post->comments_count }} Replies</span>
                            </span>
                        </div>

                        <div class="mt-4 pt-4 bg-brand-bg/50 border-t border-brand-border/60 rounded-lg p-3 space-y-3">
                            @foreach($post->comments as $comment)
                                <div class="text-xs bg-white p-2.5 rounded-lg border border-brand-border/40 shadow-xs">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-brand-dark">{{ $comment->user->name ?? 'User' }}</span>
                                        <span class="text-[9px] text-brand-muted">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-brand-muted leading-relaxed">{{ $comment->content }}</p>
                                </div>
                            @endforeach

                            <form action="{{ route('feed.comment.store') }}" method="POST" class="mt-3 pt-2 flex items-center space-x-2">
                                @csrf
                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                <input type="text" name="content" placeholder="Write a classy response reply..." required class="w-full text-xs bg-white border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary">
                                <x-button type="submit" variant="secondary" size="sm" class="shrink-0 cursor-pointer">Reply</x-button>
                            </form>
                        </div>
                    </x-card>
                @empty
                    <div class="bg-white border border-brand-border rounded-xl p-12 text-center shadow-premium">
                        <p class="text-sm text-brand-muted">The discussion feed is empty. Start the conversation by publishing the first post!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div>
            <x-card>
                <h3 class="text-sm font-heading font-bold text-brand-dark uppercase tracking-wider mb-3">Feed Standards</h3>
                <p class="text-xs text-brand-muted leading-relaxed">
                    Welcome to the central pulse of ConHive. Share ideas, request club entry privileges, and connect with other community builders elegantly.
                </p>
            </x-card>
        </div>
    </div>
</x-layouts.app>