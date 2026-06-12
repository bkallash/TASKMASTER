@props(['task'])

@php
    $priority = strtoupper($task->priority ?? 'LOW');
    $priorityClasses = [
        'HIGH' => 'border-status-red/25 bg-status-red/5 text-status-red/90',
        'MED' => 'border-status-orange/25 bg-status-orange/5 text-status-orange/90',
        'LOW' => 'border-status-blue/25 bg-status-blue/5 text-status-blue/90',
    ];
    $priorityClass = $priorityClasses[$priority] ?? $priorityClasses['LOW'];
    $completedPriorityClass = 'border-border-subtle bg-surface/30 text-text-secondary/50 opacity-40';
    $completed = $task->status === 'completed';
    $date = $task->due_date;
    $timeLabel = $date ? $date->format('g:i A') : 'ALL_DAY';
    $dayLabel = $date ? $date->format('D M j') : 'NO_DUE_DATE';
    $projectTitle = $task->project?->title;
    $statusLabel = str_replace('_', ' ', strtoupper($task->status ?? 'pending'));
@endphp

<article @class([
    'task-row group border border-border-subtle/70 bg-[#131313] rounded-[12px] transition-all duration-200 hover:border-primary/20 hover:bg-[#181818] hover:shadow-sm p-4 sm:p-5',
    'status-done' => $completed,
]) data-task-card="true" data-task-id="{{ $task->id }}"
    data-task-title="{{ e($task->title) }}" data-task-description="{{ e($task->description ?? '') }}"
    data-task-priority="{{ $priority }}" data-task-status="{{ $task->status ?? 'pending' }}"
    data-task-due-date="{{ optional($task->due_date)->format('Y-m-d') }}"
    data-task-due-time="{{ optional($task->due_date)->format('H:i') }}" data-task-tags='@json($task->tags ?? [])'
    @if($completed) style="opacity: 0.5;" @endif>
    
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-start gap-4 min-w-0 flex-1">
            <!-- Interactive Checkbox -->
            <button @class([
                'mt-1 h-5 w-5 shrink-0 border rounded-[5px] flex items-center justify-center task-status-box transition-all duration-200 hover:scale-105 active:scale-95',
                'border-status-green bg-status-green/10' => $completed,
                'border-border-subtle bg-[#0c0c0c] hover:border-primary/50' => !$completed,
            ]) data-complete-task="true" data-task-id="{{ $task->id }}"
                data-completed="{{ $completed ? 'true' : 'false' }}" type="button">
                <span @class([
                    'material-symbols-outlined text-status-green text-[14px] transition-all duration-200',
                    'opacity-100 scale-100' => $completed,
                    'opacity-0 scale-50' => !$completed,
                ])>check</span>
            </button>
            
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2.5 mb-2">
                    <h4 @class([
                        'font-body-lg text-body-lg truncate task-title transition-all',
                        'text-primary' => !$completed,
                        'text-text-secondary/50 line-through' => $completed,
                    ])>{{ $task->title }}</h4>
                    <span @class([
                        'border px-2.5 py-0.5 font-label-mono text-[10px] tracking-wider rounded-[6px] transition-all duration-150',
                        $priorityClass => !$completed,
                        $completedPriorityClass => $completed,
                    ]) data-priority-chip="true"
                        data-priority-class="{{ $priorityClass }}"
                        data-priority-completed-class="{{ $completedPriorityClass }}">
                        {{ $priority }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2 mb-2.5">
                    @if ($projectTitle)
                        <span @class([
                            'border px-2 py-0.5 rounded-[6px] font-label-mono text-[9px] uppercase tracking-wider',
                            'border-border-subtle bg-[#0d0d0d]/30 text-text-secondary/80' => !$completed,
                            'border-border-subtle/40 bg-transparent text-text-secondary/40 opacity-50' => $completed,
                        ])>
                            {{ $projectTitle }}
                        </span>
                    @endif
                </div>

                @if (!empty($task->tags))
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($task->tags as $tag)
                            <span @class([
                                'border px-2 py-0.5 rounded-[6px] font-label-mono text-[9px]',
                                'border-border-subtle/50 bg-[#0d0d0d]/40 text-text-secondary/80' => !$completed,
                                'border-border-subtle/30 bg-transparent text-text-secondary/40 opacity-50' => $completed,
                            ])>
                                #{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Time and Navigation -->
        <div class="flex items-center gap-4 lg:flex-col lg:items-end lg:gap-1.5 shrink-0">
            <div @class([
                'font-headline-sm text-headline-sm tracking-tight transition-all',
                'text-primary' => !$completed,
                'text-text-secondary opacity-50 line-through' => $completed,
            ]) data-task-time="true" data-time-class="text-primary"
                data-time-completed-class="text-text-secondary opacity-50 line-through">
                {{ $timeLabel }}
            </div>
            <div @class([
                'font-label-mono text-[10px] uppercase tracking-[0.2em] transition-all',
                'text-text-secondary/80' => !$completed,
                'text-text-secondary/40' => $completed,
            ])>
                {{ $dayLabel }}
            </div>
            <span
                class="material-symbols-outlined text-text-secondary/40 text-[16px] transition-transform duration-200 group-hover:text-primary group-hover:translate-x-0.5"
                aria-hidden="true">arrow_forward_ios</span>
        </div>
    </div>
</article>
