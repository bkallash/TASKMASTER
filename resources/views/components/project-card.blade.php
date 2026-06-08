@props(['project'])

@php
    $color = \App\Support\ProjectColorMap::resolve($project->color);
    $taskCount = $project->tasks_count ?? ($project->tasks ? $project->tasks->count() : 0);
@endphp

<a href="{{ route('projects.show', $project) }}"
    {{ $attributes->merge([
        'class' =>
            'bg-background border border-border-subtle p-6 flex flex-col h-64 project-card transition-colors duration-150 group cursor-pointer hover:bg-surface-container relative',
        'style' => '--accent-color: ' . $color['color'] . ';',
        'data-project-id' => $project->id,
    ]) }}>
    <div class="flex justify-between items-start mb-4">
        <div class="flex items-center gap-3 min-w-0">
            <span class="text-xs leading-none shrink-0" style="color: {{ $color['color'] }};">■</span>
            <h2 class="font-headline-sm text-headline-sm text-primary group-hover:opacity-80 transition-opacity truncate"
                title="{{ $project->title }}">
                {{ $project->title }}
            </h2>
        </div>
        <button
            class="project-delete-btn-main text-text-secondary hover:text-status-red transition-all p-1 relative z-10 shrink-0"
            type="button" data-project-id="{{ $project->id }}"
            onclick="event.stopPropagation(); event.preventDefault();">
            <span class="material-symbols-outlined text-sm">delete</span>
        </button>
    </div>
    <p class="font-body-sm text-body-sm text-text-secondary flex-1 line-clamp-3">
        {{ $project->description ?: 'No description' }}
    </p>
    <div class="mt-auto">
        <div class="flex justify-between items-end border-t border-border-subtle pt-4">
            <span class="font-label-mono text-label-mono text-text-secondary uppercase">Tasks</span>
            <span class="font-metric-huge text-metric-huge text-primary leading-none">
                {{ str_pad($taskCount, 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>
</a>
