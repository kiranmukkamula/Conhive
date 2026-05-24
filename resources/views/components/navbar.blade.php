<nav class="bg-brand-card border-b border-brand-border h-16 sticky top-0 z-40 px-6 flex items-center justify-between">
    <div class="w-96 relative">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-brand-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </span>
        <input type="text" placeholder="Search everything... (Press '/')" class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg pl-9 pr-4 py-2 text-brand-dark placeholder-brand-muted/70 focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary">
    </div>

    <div class="flex items-center space-x-4">


        <div class="flex items-center space-x-3 border-l border-brand-border pl-4">
            <div class="w-8 h-8 rounded-full bg-brand-primary text-brand-accent font-semibold flex items-center justify-center text-xs shadow-inner">
                {{ strtoupper(substr(auth()->user()->name ?? 'HI', 0, 2)) }}
            </div>
            <span class="text-sm font-medium text-brand-dark hidden md:inline">{{ auth()->user()->name ?? 'ConHive Member' }}</span>
        </div>
    </div>
</nav>