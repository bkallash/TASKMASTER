@props([
    'sticky' => true,
])

<header {{ $attributes->class([
    'hidden md:flex justify-between items-center px-container-padding w-full border-b border-border-subtle bg-background z-30 h-14',
    'sticky top-0' => $sticky,
]) }}>
    <div class="flex items-center gap-6 min-w-0">
        {{ $leading ?? '' }}
    </div>
    <div class="flex items-center gap-3 shrink-0">
        {{ $stats ?? '' }}
        {{ $actions ?? '' }}
    </div>
</header>
