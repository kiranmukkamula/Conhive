@props([
    'title',
    'value',
    'trend' => null,
    'trendUp' => true
])

<div class="bg-brand-card border border-brand-border rounded-xl p-6 shadow-premium">
    <div class="flex justify-between items-start">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">{{ $title }}</p>
            <h3 class="text-3xl font-heading font-bold text-brand-dark tracking-tight">{{ $value }}</h3>
        </div>
        <div class="p-2.5 bg-brand-bg border border-brand-border rounded-lg text-brand-primary">
            {{ $slot }}
        </div>
    </div>
    @if($trend)
        <div class="mt-4 flex items-center text-xs">
            <span class="{{ $trendUp ? 'text-brand-primary font-semibold' : 'text-red-500 font-semibold' }} flex items-center mr-1.5">
                @if($trendUp)
                    <svg class="w-3.5 h-3.5 mr-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                @else
                    <svg class="w-3.5 h-3.5 mr-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L9 12.586V5a1 1 0 112 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                @endif
                {{ $trend }}
            </span>
            <span class="text-brand-muted">vs last month</span>
        </div>
    @endif
</div>