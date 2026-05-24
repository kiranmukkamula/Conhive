@props([
    'hoverable' => false
])

<div {{ $attributes->merge([
    'class' => 'bg-brand-card border border-brand-border rounded-xl p-6 shadow-premium transition-all duration-200 ' . 
    ($hoverable ? 'hover:shadow-floating hover:border-brand-accent/40 transform hover:-translate-y-0.5' : '')
]) }}>
    {{ $slot }}
</div>