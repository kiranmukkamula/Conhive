<x-layouts.app>
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-heading font-bold text-brand-dark tracking-tight">Events Calendar</h1>
            <p class="text-sm text-brand-muted">Coordinate meetups, track RSVPs, and manage your schedule across interest hubs.</p>
        </div>
        @if(isset($adminClubs) && $adminClubs->isNotEmpty() && auth()->user()->role === 'admin')
            <div>
                <x-button variant="primary" size="md" onclick="toggleModal('scheduleEventModal')" class="cursor-pointer">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Schedule New Event
                </x-button>
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-brand-primary/5 border border-brand-primary/20 rounded-xl text-brand-primary text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="grid grid-cols-1 gap-6">
                @if(!isset($selectedClub))
                    <div class="mb-4">
                        <h2 class="text-xl font-heading font-bold text-brand-dark mb-2">Your Joined Clubs</h2>
                        <p class="text-xs text-brand-muted">Select a club below to view its upcoming events.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @forelse($userClubs as $club)
                            <a href="{{ route('events.index', $club->id) }}" class="block">
                                <x-card class="hover:border-brand-primary transition-all cursor-pointer h-full flex flex-col justify-center items-center text-center py-8">
                                    <h3 class="text-lg font-heading font-bold text-brand-dark mb-1">{{ $club->name }}</h3>
                                    <span class="text-xs text-brand-muted">View Events &rarr;</span>
                                </x-card>
                            </a>
                        @empty
                            <div class="col-span-2 bg-white border border-brand-border rounded-xl p-12 text-center shadow-premium">
                                <p class="text-sm text-brand-muted">You have not joined any clubs yet. Join a club to see its events here.</p>
                            </div>
                        @endforelse
                    </div>
                @else
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-heading font-bold text-brand-dark mb-1">Events for {{ $selectedClub->name }}</h2>
                        </div>
                        <a href="{{ route('events.index') }}" class="text-xs font-semibold text-brand-primary hover:underline">&larr; Back to Clubs</a>
                    </div>
                    @forelse($events as $event)
                        <x-card class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                            <div class="flex items-start space-x-4">
                                <div class="w-14 h-14 bg-brand-bg border border-brand-border rounded-xl flex flex-col items-center justify-center text-center p-2 shadow-xs shrink-0">
                                    <span class="text-[10px] uppercase font-bold text-brand-primary tracking-wider">
                                        {{ \Carbon\Carbon::parse($event->event_date)->format('M') }}
                                    </span>
                                    <span class="text-lg font-heading font-bold text-brand-dark leading-tight">
                                        {{ \Carbon\Carbon::parse($event->event_date)->format('d') }}
                                    </span>
                                </div>
                                <div>
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span class="text-xs font-semibold text-brand-primary bg-brand-primary/5 px-2 py-0.5 rounded-xs border border-brand-primary/10">
                                            {{ $event->club->name ?? 'Global Community' }}
                                        </span>
                                        <span class="text-xs text-brand-muted flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1 text-brand-muted/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $event->location }}
                                        </span>
                                    </div>
                                    <h3 class="text-base font-heading font-bold text-brand-dark mb-1">{{ $event->title }}</h3>
                                    <p class="text-xs text-brand-muted leading-relaxed">{{ $event->description }}</p>
                                </div>
                            </div>
                            
                            <div class="w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-brand-border flex items-center justify-between md:justify-end space-x-4 shrink-0">
                                <span class="text-xs text-brand-muted font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ \Carbon\Carbon::parse($event->event_date)->format('h:i A') }}
                                </span>
                            </div>
                        </x-card>
                    @empty
                        <div class="bg-white border border-brand-border rounded-xl p-12 text-center shadow-premium">
                            <p class="text-sm text-brand-muted">No upcoming hobby activities scheduled for this club yet.</p>
                        </div>
                    @endforelse
                @endif
            </div>
        </div>

        <div>
            <x-card>
                <h3 class="text-sm font-heading font-bold text-brand-dark uppercase tracking-wider mb-3">Event Guidelines</h3>
                <div class="p-3 bg-brand-bg border border-brand-border rounded-xl text-xs text-brand-muted leading-relaxed">
                    <span class="font-bold text-brand-dark block mb-1">💡 Scheduling Pro-tip</span>
                    Ensure your local Vite asset compiler is running (`npm run dev`) to process the layout transformations seamlessly.
                </div>
            </x-card>
        </div>
    </div>

    <x-modal id="scheduleEventModal" title="Schedule an Official Club Event">
        <form action="{{ route('events.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Event Title</label>
                <input type="text" id="title" name="title" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary bg-white">
            </div>

            <div>
                <label for="club_id" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Host Club Namespace</label>
                <select id="club_id" name="club_id" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary bg-white">
                    @if(isset($adminClubs))
                        @foreach($adminClubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="event_date" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Date &amp; Time</label>
                    <input type="datetime-local" id="event_date" name="event_date" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary bg-white">
                </div>
                <div>
                    <label for="location" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Location Venue</label>
                    <input type="text" id="location" name="location" placeholder="e.g. Discord Hub or Room 302" class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary bg-white">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Agenda Summary &amp; Log details</label>
                <textarea id="description" name="description" rows="4" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary bg-white"></textarea>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <x-button type="button" variant="secondary" onclick="toggleModal('scheduleEventModal')">Cancel</x-button>
                <x-button type="submit" variant="primary">Publish Schedule</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>