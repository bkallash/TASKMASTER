@props([
    'icon' => 'task_alt',
    'message' => 'NO_TASKS',
    'id' => null,
    'size' => 'text-3xl',
])

<div @if ($id) id="{{ $id }}" @endif
    {{ $attributes->merge(['class' => 'bg-background flex-1 p-6 flex items-center justify-center border-t border-border-subtle']) }}>
    <div class="flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-text-secondary {{ $size }}">{{ $icon }}</span>
        <p class="font-label-mono text-label-mono text-text-secondary">{{ $message }}</p>
    </div>
</div>
