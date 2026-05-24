<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-heading font-bold text-brand-dark tracking-tight">Notification Alerts Hub</h1>
            <p class="text-sm text-brand-muted">Stay calculated on real-time activity tracking, likes, and club invitations.</p>
        </div>

        <x-card class="divide-y divide-brand-border">
            @forelse($notifications as $notif)
                <div class="py-4 flex items-center justify-between first:pt-0 last:pb-0 {{ !$notif->is_read ? 'bg-brand-primary/5 -mx-6 px-6' : '' }}">
                    <div class="flex items-start space-x-3">
                        <div class="p-2 bg-white border border-brand-border rounded-lg text-brand-primary mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-brand-dark">{{ $notif->data }}</p>
                            <span class="text-[10px] text-brand-muted font-medium block mt-0.5">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @if(!$notif->is_read)
                        <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-brand-primary hover:underline cursor-pointer">Mark read</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-sm text-brand-muted">
                    No new network notifications registered within this environment.
                </div>
            @endforelse
        </x-card>
    </div>
</x-layouts.app>