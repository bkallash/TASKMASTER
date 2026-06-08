@props([
    'title',
    'icon',
    'iconColor' => 'text-primary',
    'countId' => null,
    'listId' => null,
    'emptyId' => null,
    'emptyIcon' => 'task_alt',
    'emptyMessage' => 'NO_TASKS',
    'tasks' => null,
    'card' => 'today',
    'minHeight' => 'min-h-96',
])

<section {{ $attributes->merge(['class' => "bg-background flex flex-col {$minHeight}"]) }}>
    <div class="p-4 border-b border-border-subtle bg-surface-container-lowest flex justify-between items-center">
        <h3 class="font-headline-sm text-headline-sm text-text-primary flex items-center gap-2">
            <span class="material-symbols-outlined {{ $iconColor }} text-lg">{{ $icon }}</span>
            {{ $title }}
        </h3>
        @if ($countId)
            <span class="font-label-mono text-label-mono text-text-secondary" id="{{ $countId }}">
                {{ $tasks?->count() ?? 0 }} Tasks
            </span>
        @endif
    </div>
    <div @if ($listId) id="{{ $listId }}" @endif
        class="flex-1 flex flex-col gap-3 bg-background overflow-auto max-h-[60vh] p-2">
        @if ($tasks && $tasks->isNotEmpty())
            @foreach ($tasks as $task)
                @if ($card === 'upcoming')
                    <x-upcoming-task-card :task="$task" />
                @else
                    <x-today-task-card :task="$task" />
                @endif
            @endforeach
        @else
            <x-dashboard.empty-state :id="$emptyId" :icon="$emptyIcon" :message="$emptyMessage" />
        @endif
        {{ $footer ?? '' }}
    </div>
</section>
