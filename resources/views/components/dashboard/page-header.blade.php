@props([
    'sticky' => true,
])

@php
    // Allow callers to override the height by passing h-auto (or any h-* class).
    // If no h-* override is present we default to h-14.
    $hasHeightOverride = $attributes->whereStartsWith('class')->first()
        && str_contains((string) $attributes->whereStartsWith('class')->first(), 'h-');
@endphp

<header {{ $attributes->class([
    'hidden md:flex justify-between items-center px-container-padding w-full border-b border-border-subtle bg-background z-30',
    'h-14'            => !$hasHeightOverride,
    'sticky top-0'    => $sticky,
]) }}>
    <div class="flex items-center gap-6 min-w-0">
        {{ $leading ?? '' }}
    </div>
    <div class="flex items-center gap-3 shrink-0">
        {{ $stats ?? '' }}
        {{ $actions ?? '' }}
    </div>
</header>
