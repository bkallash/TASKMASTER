@props(['task'])

@php
    $priority = strtoupper($task->priority ?? 'LOW');
    $priorityClasses = [
        'HIGH' => 'border-status-red text-status-red bg-[#FF453A1A]',
        'MED' => 'border-status-orange text-status-orange bg-[#FF9F0A1A]',
        'LOW' => 'border-status-blue text-status-blue bg-[#0A84FF1A]',
    ];
    $priorityClass = $priorityClasses[$priority] ?? $priorityClasses['LOW'];
    $completedPriorityClass = 'border-border-subtle text-text-secondary bg-transparent opacity-50';
    $completed = $task->status === 'completed';
    $date = $task->due_date;
    $timeLabel = $date ? $date->format('g:i A') : 'ALL_DAY';
    $dayLabel = $date ? $date->format('D M j') : 'NO_DUE_DATE';
    $projectTitle = $task->project?->title;
    $statusLabel = str_replace('_', ' ', strtoupper($task->status ?? 'pending'));
@endphp

<article @class([
    'task-row group border border-border-subtle bg-surface-container-low transition-all duration-150 hover:-translate-y-0.5 hover:border-primary/50 hover:bg-surface-container p-4 sm:p-5 shadow-[0_0_0_1px_rgba(255,255,255,0.02)]',
    'status-done' => $completed,
]) data-task-card="true" data-task-id="{{ $task->id }}"
    data-task-title="{{ e($task->title) }}" data-task-description="{{ e($task->description ?? '') }}"
    data-task-priority="{{ $priority }}" data-task-status="{{ $task->status ?? 'pending' }}"
    data-task-due-date="{{ optional($task->due_date)->format('Y-m-d') }}"
    data-task-due-time="{{ optional($task->due_date)->format('H:i') }}" data-task-tags='@json($task->tags ?? [])'>
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-start gap-4 min-w-0 flex-1">
            <button @class([
                'mt-1 h-5 w-5 shrink-0 border flex items-center justify-center task-status-box transition-colors duration-150',
                'border-status-green' => $completed,
                'border-border-subtle' => !$completed,
            ]) data-complete-task="true" data-task-id="{{ $task->id }}"
                data-completed="{{ $completed ? 'true' : 'false' }}" type="button">
                <span @class([
                    'material-symbols-outlined text-status-green text-[16px]',
                    'opacity-100' => $completed,
                    'opacity-0' => !$completed,
                ])>check</span>
            </button>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <h4 @class([
                        'font-body-lg text-body-lg truncate task-title',
                        'text-primary' => !$completed,
                        'text-text-secondary line-through' => $completed,
                    ])>{{ $task->title }}</h4>
                    <span @class([
                        'border px-2 py-0.5 font-label-mono text-label-mono uppercase tracking-[0.08em]',
                        $priorityClass => !$completed,
                        $completedPriorityClass => $completed,
                    ]) data-priority-chip="true"
                        data-priority-class="{{ $priorityClass }}"
                        data-priority-completed-class="{{ $completedPriorityClass }}">
                        {{ $priority }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-text-secondary mb-3">
                    @if ($projectTitle)
                        <span @class([
                            'border px-2 py-0.5 font-label-mono text-label-mono',
                            'border-border-subtle' => !$completed,
                            'border-border-subtle text-text-secondary opacity-50' => $completed,
                        ])>
                            {{ $projectTitle }}
                        </span>
                    @endif
                </div>

                @if (!empty($task->tags))
                    <div class="flex flex-wrap gap-2">
                        @foreach ($task->tags as $tag)
                            <span @class([
                                'border px-2 py-1 font-label-mono text-label-mono',
                                'border-border-subtle text-text-secondary' => !$completed,
                                'border-border-subtle text-text-secondary opacity-50' => $completed,
                            ])>
                                #{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4 lg:flex-col lg:items-end lg:gap-2 shrink-0">
            <div @class([
                'font-headline-sm text-headline-sm',
                'text-primary' => !$completed,
                'text-text-secondary opacity-50 line-through' => $completed,
            ]) data-task-time="true" data-time-class="text-primary"
                data-time-completed-class="text-text-secondary opacity-50 line-through">
                {{ $timeLabel }}
            </div>
            <div @class([
                'font-label-mono text-label-mono uppercase tracking-[0.2em]',
                'text-text-secondary' => !$completed,
                'text-text-secondary opacity-50' => $completed,
            ])>
                {{ $dayLabel }}
            </div>
            <span
                class="material-symbols-outlined text-text-secondary text-[18px] opacity-60 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all duration-150"
                aria-hidden="true">arrow_forward_ios</span>
        </div>
    </div>
</article>
