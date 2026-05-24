<x-layouts.app>
    <div class="h-[calc(100vh-120px)] bg-white border border-brand-border rounded-2xl overflow-hidden shadow-premium flex">
        
        <!-- Sidebar -->
        <div class="w-80 border-r border-brand-border flex flex-col bg-brand-bg/30 shrink-0">
            @if(!$selectedClub)
                <div class="p-4 border-b border-brand-border bg-white">
                    <h3 class="font-heading font-bold text-brand-dark text-base">Your Clubs</h3>
                </div>
                <div class="flex-1 overflow-y-auto p-2 space-y-1">
                    @forelse($userClubs as $club)
                        <a href="{{ route('messages.index', ['club' => $club->id]) }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all text-sm hover:bg-white text-brand-dark">
                            <div class="w-8 h-8 rounded-full font-bold flex items-center justify-center shrink-0 bg-brand-bg border border-brand-border text-brand-primary">
                                {{ strtoupper(substr($club->name, 0, 2)) }}
                            </div>
                            <span class="font-medium truncate">{{ $club->name }}</span>
                        </a>
                    @empty
                        <div class="p-4 text-center text-xs text-brand-muted">You haven't joined any clubs yet.</div>
                    @endforelse
                </div>
            @else
                <div class="p-4 border-b border-brand-border bg-white flex items-center justify-between">
                    <h3 class="font-heading font-bold text-brand-dark text-base truncate pr-2">{{ $selectedClub->name }}</h3>
                    <a href="{{ route('messages.index') }}" class="text-xs font-semibold text-brand-primary hover:underline shrink-0">&larr; Back</a>
                </div>
                <div class="flex-1 overflow-y-auto p-2 space-y-1">
                    <a href="{{ route('messages.index', ['club' => $selectedClub->id]) }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all text-sm {{ $isGroupChat ? 'bg-brand-primary text-white shadow-xs' : 'hover:bg-white text-brand-dark' }}">
                        <div class="w-8 h-8 rounded-full font-bold flex items-center justify-center shrink-0 {{ $isGroupChat ? 'bg-brand-accent text-brand-dark' : 'bg-brand-primary text-brand-accent' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="font-medium truncate">Club Group Chat</span>
                    </a>
                    
                    <div class="pt-4 pb-2 px-3 text-[10px] uppercase font-bold text-brand-muted tracking-wider">Members</div>
                    @foreach($selectedClub->users as $user)
                        @if($user->id !== auth()->id())
                            <a href="{{ route('messages.index', ['club' => $selectedClub->id, 'user' => $user->id]) }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all text-sm {{ $activeUser && $activeUser->id === $user->id ? 'bg-brand-primary text-white shadow-xs' : 'hover:bg-white text-brand-dark' }}">
                                <div class="w-8 h-8 rounded-full font-bold flex items-center justify-center shrink-0 {{ $activeUser && $activeUser->id === $user->id ? 'bg-brand-accent text-brand-dark' : 'bg-brand-bg border border-brand-border text-brand-primary' }}">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <span class="font-medium truncate">{{ $user->name }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Chat Area -->
        <div class="flex-1 flex flex-col justify-between bg-brand-bg/10 min-w-0">
            @if($selectedClub)
                <div class="p-4 bg-white border-b border-brand-border flex items-center shadow-xs">
                    <h4 class="font-heading font-bold text-brand-dark text-sm">
                        {{ $isGroupChat ? $selectedClub->name . ' - Group Chat' : $activeUser->name }}
                    </h4>
                </div>
                
                <div id="chat-messages-container" class="flex-1 overflow-y-auto p-6 space-y-4 flex flex-col">
                    @include('messages.partials.chat_messages')
                </div>

                <div class="p-4 bg-white border-t border-brand-border">
                    <form action="{{ route('messages.store') }}" method="POST" class="flex items-center space-x-3">
                        @csrf
                        <input type="hidden" name="club_id" value="{{ $selectedClub->id }}">
                        @if(!$isGroupChat && $activeUser)
                            <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
                        @endif
                        <input type="text" name="content" placeholder="Type a premium classy message..." required class="flex-1 text-sm bg-brand-bg border border-brand-border rounded-xl px-4 py-2.5 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary">
                        <x-button type="submit" variant="primary" class="cursor-pointer">Send</x-button>
                    </form>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center h-full">
                    <p class="text-sm text-brand-muted">Select a club from the sidebar to view group or personal chats.</p>
                </div>
            @endif
        </div>
    </div>

    @if($selectedClub)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('chat-messages-container');
            const clubId = "{{ $selectedClub->id }}";
            const userId = "{{ $activeUser ? $activeUser->id : '' }}";
            
            // Auto scroll on load
            if (container) {
                container.scrollTop = container.scrollHeight;
            }

            // Polling function
            setInterval(() => {
                let url = `/messages/fetch?club=${clubId}`;
                if (userId) {
                    url += `&user=${userId}`;
                }

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.text();
                    })
                    .then(html => {
                        // Only scroll if we are already near the bottom
                        const isNearBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 100;
                        
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = html;
                        
                        // Compare if there's new content (very basic check)
                        if (container.innerHTML !== tempDiv.innerHTML) {
                            container.innerHTML = html;
                            if (isNearBottom) {
                                container.scrollTop = container.scrollHeight;
                            }
                        }
                    })
                    .catch(err => console.error('Error fetching messages:', err));
            }, 3000);
        });
    </script>
    @endif
</x-layouts.app>