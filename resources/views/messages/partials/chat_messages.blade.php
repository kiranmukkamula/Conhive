@forelse($messages as $msg)
    <div class="flex {{ $msg->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
        <div class="max-w-md px-4 py-2.5 rounded-2xl text-sm shadow-xs flex flex-col {{ $msg->user_id === auth()->id() ? 'bg-brand-primary text-white rounded-br-none' : 'bg-white border border-brand-border text-brand-dark rounded-bl-none' }}">
            @if($isGroupChat && $msg->user_id !== auth()->id())
                <span class="text-[10px] font-bold mb-1 text-brand-primary">{{ $msg->user->name }}</span>
            @endif
            <p class="leading-relaxed">{{ $msg->content }}</p>
            <span class="block text-[9px] mt-1 text-right {{ $msg->user_id === auth()->id() ? 'text-white/70' : 'text-brand-muted' }}">{{ $msg->created_at->format('H:i') }}</span>
        </div>
    </div>
@empty
    <div class="flex-1 flex flex-col items-center justify-center p-8 text-center h-full">
        <p class="text-sm text-brand-muted">No messages yet. Send a message to start the conversation!</p>
    </div>
@endforelse
