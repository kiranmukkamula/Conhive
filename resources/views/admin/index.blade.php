<x-layouts.app>
    <div class="mb-8">
        <h1 class="text-2xl font-heading font-bold text-brand-dark tracking-tight">System Performance Analytics</h1>
        <p class="text-sm text-brand-muted">Protected dashboard layer for global membership tallies, audits, and database records.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-brand-dark text-white rounded-xl p-6 shadow-premium border border-white/5">
            <span class="text-xs font-bold uppercase text-brand-accent tracking-wider block mb-1">Total Network Users</span>
            <h3 class="text-3xl font-heading font-bold tracking-tight">{{ $metrics['users_count'] }}</h3>
        </div>
        <div class="bg-white border border-brand-border rounded-xl p-6 shadow-premium">
            <span class="text-xs font-bold uppercase text-brand-muted tracking-wider block mb-1">Active Hive Clubs</span>
            <h3 class="text-3xl font-heading font-bold text-brand-dark tracking-tight">{{ $metrics['clubs_count'] }}</h3>
        </div>
        <div class="bg-white border border-brand-border rounded-xl p-6 shadow-premium">
            <span class="text-xs font-bold uppercase text-brand-muted tracking-wider block mb-1">Events Managed Calendar</span>
            <h3 class="text-3xl font-heading font-bold text-brand-dark tracking-tight">{{ $metrics['events_count'] }}</h3>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-brand-primary/5 border border-brand-primary/20 rounded-xl text-brand-primary text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($club)
        <div class="mb-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-8">
                <!-- Settings & Stats -->
                <x-card>
                    <h3 class="text-lg font-heading font-bold text-brand-dark mb-4">Manage {{ $club->name }}</h3>
                <form action="{{ route('admin.club.settings') }}" method="POST" class="space-y-4 mb-6 pb-6 border-b border-brand-border">
                    @csrf
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Accepting New Members</span>
                            <span class="block text-xs text-brand-muted">Allow users to discover and join your club</span>
                        </div>
                        <input type="checkbox" name="is_accepting_members" value="1" {{ $club->is_accepting_members ? 'checked' : '' }} class="rounded text-brand-primary focus:ring-brand-primary h-5 w-5">
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Require Approval</span>
                            <span class="block text-xs text-brand-muted">Manually review new join requests</span>
                        </div>
                        <input type="checkbox" name="requires_approval" value="1" {{ $club->requires_approval ? 'checked' : '' }} class="rounded text-brand-primary focus:ring-brand-primary h-5 w-5">
                    </div>
                    <div class="flex justify-end">
                        <x-button type="submit" variant="primary" size="sm">Save Settings</x-button>
                    </div>
                </form>
                
                <h4 class="text-sm font-bold text-brand-dark mb-3">Current Members ({{ $members->count() }})</h4>
                <div class="max-h-48 overflow-y-auto space-y-2">
                    @forelse($members as $member)
                        <div class="flex items-center space-x-3 p-2 bg-brand-bg rounded-lg">
                            <div class="w-8 h-8 rounded-full bg-brand-primary text-white flex items-center justify-center text-xs font-bold">{{ strtoupper(substr($member->user->name, 0, 2)) }}</div>
                            <span class="text-sm font-medium text-brand-dark">{{ $member->user->name }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-brand-muted">No members yet.</p>
                    @endforelse
                </div>
            </x-card>
            </div>

            <!-- Events Launched -->
            <x-card>
                <h3 class="text-lg font-heading font-bold text-brand-dark mb-4">Events Launched</h3>
                <div class="space-y-4 max-h-96 overflow-y-auto">
                    @forelse($club->events as $event)
                        <div class="flex flex-col justify-between p-4 bg-brand-bg rounded-xl border border-brand-border">
                            <span class="block text-sm font-bold text-brand-dark">{{ $event->title }}</span>
                            <span class="block text-xs text-brand-muted mt-1">{{ Str::limit($event->description, 60) }}</span>
                            <span class="block text-[10px] text-brand-primary mt-2 font-semibold flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y h:i A') }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center p-8 border border-dashed border-brand-border rounded-xl">
                            <p class="text-sm text-brand-muted">No events launched yet.</p>
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    @endif

    <x-card>
        <h3 class="text-base font-heading font-bold text-brand-dark mb-4">Live Activity Audit Trails Logs</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-brand-dark">
                <thead class="bg-brand-bg text-brand-muted text-xs font-bold uppercase tracking-wider border-b border-brand-border">
                    <tr>
                        <th class="p-3">User Operator</th>
                        <th class="p-3">Action Description Payload</th>
                        <th class="p-3">Timestamp Tracking</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($metrics['logs'] as $log)
                        <tr>
                            <td class="p-3 font-semibold">{{ $log->user->name ?? 'System Context' }}</td>
                            <td class="p-3 text-brand-muted">{{ $log->action }}</td>
                            <td class="p-3 text-xs text-brand-muted">{{ $log->created_at->toDateTimeString() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-brand-muted text-xs">No activity logs capture streams written inside the current session.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-layouts.app>