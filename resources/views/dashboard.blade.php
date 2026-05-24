<x-layouts.app>
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-heading font-bold text-brand-dark tracking-tight">Overview Dashboard</h1>
            <p class="text-sm text-brand-muted">Welcome back! Here is a performance summary across your ConHive community network.</p>
        </div>
        <div>
            <x-button variant="accent" size="md" onclick="toggleModal('quickActionOverview')" class="cursor-pointer">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Quick Actions
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-dashboard-widget title="Total Registered Users" value="1,248" trend="12.3%" :trendUp="true">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </x-dashboard-widget>

        <x-dashboard-widget title="Active Clubs" value="42" trend="4.1%" :trendUp="true">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 112-2h6a2 2 0 112 2v2M7 7h10"></path></svg>
        </x-dashboard-widget>

        <x-dashboard-widget title="Upcoming Events Scheduled" value="18" trend="8.5%" :trendUp="true">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </x-dashboard-widget>

        <x-dashboard-widget title="Feed Engagement Rate" value="68.4%" trend="2.1%" :trendUp="false">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </x-dashboard-widget>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-base font-heading font-bold text-brand-dark">Trending Clubs Active This Week</h3>
                    <a href="#" class="text-xs font-semibold text-brand-primary hover:underline">View All &rarr;</a>
                </div>
                <div class="divide-y divide-brand-border">
                    <div class="py-3.5 flex items-center justify-between first:pt-0 last:pb-0">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-primary/10 text-brand-primary flex items-center justify-center font-bold font-heading">TI</div>
                            <div>
                                <h4 class="text-sm font-semibold text-brand-dark">Tech Innovators Collective</h4>
                                <p class="text-xs text-brand-muted">AI, advanced Next.js, and backend system architecture.</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-sm text-xs font-medium bg-brand-bg border border-brand-border text-brand-primary">482 Members</span>
                    </div>
                </div>
            </x-card>
        </div>

        <div>
            <x-card>
                <h3 class="text-base font-heading font-bold text-brand-dark mb-4">Live System Activity Logs</h3>
                <div class="space-y-4">
                    <div class="flex space-x-3 text-xs">
                        <div class="flex flex-col items-center">
                            <div class="w-2.5 h-2.5 rounded-full bg-brand-accent ring-4 ring-brand-bg"></div>
                        </div>
                        <div>
                            <p class="text-brand-dark font-medium">New member registered on ConHive.</p>
                            <span class="text-[10px] text-brand-muted">Just now</span>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    <x-modal id="quickActionOverview" title="Quick Platform Action Controls">
        <p class="text-sm text-brand-muted mb-4">Select an immediate shortcut handler workflow to add new entries to ConHive:</p>
        <div class="grid grid-cols-2 gap-4">
            <button class="p-4 border border-brand-border hover:border-brand-accent rounded-xl text-left hover:bg-brand-bg transition-all cursor-pointer">
                <span class="block text-sm font-bold text-brand-dark">Create New Club</span>
                <span class="text-xs text-brand-muted">Launch interest hub</span>
            </button>
            <button class="p-4 border border-brand-border hover:border-brand-accent rounded-xl text-left hover:bg-brand-bg transition-all cursor-pointer">
                <span class="block text-sm font-bold text-brand-dark">Schedule Event</span>
                <span class="text-xs text-brand-muted">Set calendar date</span>
            </button>
        </div>
    </x-modal>
</x-layouts.app>