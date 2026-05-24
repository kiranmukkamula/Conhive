@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md'
])

@php
    $baseStyles = 'inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 focus:outline-hidden focus:ring-2 focus:ring-offset-2';
    
    $variants = [
        'primary' => 'bg-brand-primary text-white hover:bg-opacity-90 focus:ring-brand-primary shadow-sm',
        'secondary' => 'bg-white text-brand-dark border border-brand-border hover:bg-brand-bg focus:ring-brand-dark',
        'accent' => 'bg-brand-accent text-brand-dark font-semibold hover:bg-opacity-90 focus:ring-brand-accent shadow-sm',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 shadow-sm'
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-base'
    ];

    $classes = $baseStyles . ' ' . $variants[$variant] . ' ' . $sizes[$size];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>