@props(['project'])

@php
    $color = \App\Support\ProjectColorMap::resolve($project->color);
    $taskCount = $project->tasks_count ?? ($project->tasks ? $project->tasks->count() : 0);
@endphp

<a href="{{ route('projects.show', $project) }}"
    {{ $attributes->merge([
        'class' =>
            'bg-[#131313] border border-border-subtle/70 p-6 flex flex-col h-64 project-card transition-all duration-200 group cursor-pointer hover:bg-[#181818] hover:border-primary/20 hover:shadow-sm rounded-[16px] relative',
        'style' => '--accent-color: ' . $color['color'] . ';',
        'data-project-id' => $project->id,
    ]) }}>
    <div class="flex justify-between items-start mb-4">
        <div class="flex items-center gap-3 min-w-0">
            <!-- Softer Glowing Accent Dot -->
            <span class="w-2.5 h-2.5 rounded-full shrink-0 animate-pulse" style="background-color: {{ $color['color'] }}; box-shadow: 0 0 6px {{ $color['color'] }};"></span>
            <h2 class="font-headline-sm text-headline-sm text-primary group-hover:opacity-85 transition-opacity truncate"
                title="{{ $project->title }}">
                {{ $project->title }}
            </h2>
        </div>
        <button
            class="project-delete-btn-main text-text-secondary/60 hover:text-status-red hover:scale-105 active:scale-95 transition-all p-1 relative z-10 shrink-0"
            type="button" data-project-id="{{ $project->id }}"
            onclick="event.stopPropagation(); event.preventDefault();">
            <span class="material-symbols-outlined text-sm">delete</span>
        </button>
    </div>
    <p class="font-body-sm text-body-sm text-text-secondary/80 flex-1 line-clamp-3 leading-relaxed">
        {{ $project->description ?: 'No description registered.' }}
    </p>
    <div class="mt-auto">
        <div class="flex justify-between items-end border-t border-border-subtle/50 pt-4">
            <span class="font-label-mono text-label-mono text-text-secondary/70 uppercase">Tasks</span>
            <span class="font-metric-huge text-metric-huge text-primary leading-none">
                {{ str_pad($taskCount, 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>
</a>
