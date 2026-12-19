@props([
    'variant' => 'solid', // 'solid' (navbar) | 'soft' (auth card)
    'size' => 'md',
])

@php
    $boxClass = match ($variant) {
        'soft' => 'bg-brand-soft text-brand-ink ring-1 ring-brand/15',
        default => 'bg-gradient-to-br from-brand to-brand-strong text-white shadow-md shadow-brand/20',
    };
    $sizeClass = match ($size) {
        'lg' => 'h-12 w-12 rounded-2xl',
        'sm' => 'h-7 w-7 rounded-lg',
        default => 'h-9 w-9 rounded-xl',
    };
    $iconClass = match ($size) {
        'lg' => 'h-6 w-6',
        'sm' => 'h-4 w-4',
        default => 'h-5 w-5',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center {$sizeClass} {$boxClass}"]) }}>
    <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
    </svg>
</span>
