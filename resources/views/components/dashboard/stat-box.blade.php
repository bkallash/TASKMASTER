@props([
    'label',
    'value',
    'valueId' => null,
    'valueClass' => 'text-primary',
])

<div {{ $attributes->merge(['class' => 'border border-border-subtle px-4 py-2']) }}>
    <div class="font-label-mono text-label-mono text-text-secondary">{{ $label }}</div>
    <div @class(['font-headline-sm text-headline-sm', $valueClass]) @if ($valueId) id="{{ $valueId }}" @endif>
        {{ $value }}
    </div>
</div>
