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
    $timestamp = $task->due_date ? \Illuminate\Support\Carbon::parse($task->due_date)->format('H:i') : null;
    $timeDefaultClass = 'text-text-secondary/80';
    $timeCompletedClass = 'text-text-secondary/40 line-through';
@endphp

<div @class([
    'task-row group bg-[#131313] border border-border-subtle/70 p-4 rounded-[12px] flex items-center justify-between transition-all duration-200 hover:border-primary/20 hover:bg-[#181818] hover:shadow-sm cursor-pointer',
    'status-done' => $completed,
]) data-task-card="true" data-task-id="{{ $task->id }}"
    data-task-title="{{ e($task->title) }}" data-task-description="{{ e($task->description ?? '') }}"
    data-task-priority="{{ $priority }}" data-task-status="{{ $task->status ?? 'pending' }}"
    data-task-due-date="{{ optional($task->due_date)->format('Y-m-d') }}"
    data-task-due-time="{{ optional($task->due_date)->format('H:i') }}" data-task-tags='@json($task->tags ?? [])'
    @if($completed) style="opacity: 0.5;" @endif>
    
    <div class="flex items-center gap-4 flex-1 min-w-0">
        <!-- Interactive Checkbox -->
        <button @class([
            'w-5 h-5 border rounded-[5px] flex items-center justify-center task-status-box transition-all duration-200 hover:scale-105 active:scale-95',
            'border-status-green bg-status-green/10' => $completed,
            'border-border-subtle bg-[#0c0c0c] hover:border-primary/50' => !$completed,
        ]) data-complete-task="true" data-task-id="{{ $task->id }}"
            data-completed="{{ $completed ? 'true' : 'false' }}" type="button">
            <span @class([
                'material-symbols-outlined text-status-green transition-all duration-200',
                'opacity-100 scale-100' => $completed,
                'opacity-0 scale-50' => !$completed,
            ]) style="font-size: 14px; font-weight: bold;">check</span>
        </button>

        <!-- Softer Priority Pill -->
        <div @class([
            'border px-2.5 py-0.5 font-label-mono text-[10px] tracking-wider rounded-[6px] transition-all duration-150',
            $priorityClass => !$completed,
            $completedPriorityClass => $completed,
        ]) data-priority-chip="true" data-priority-class="{{ $priorityClass }}"
            data-priority-completed-class="{{ $completedPriorityClass }}">
            {{ $priority }}
        </div>

        <!-- Title and Tags -->
        <div class="flex flex-col gap-1.5 min-w-0 flex-1">
            <span @class([
                'font-body-lg text-body-lg text-primary task-title truncate transition-all',
                'text-text-secondary/50 line-through' => $completed,
            ])>
                {{ $task->title }}
            </span>
            @if (!empty($task->tags))
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($task->tags as $tag)
                        <span class="border border-border-subtle/50 bg-[#0d0d0d]/40 px-2 py-0.5 rounded-[6px] font-label-mono text-[9px] text-text-secondary/80">
                            #{{ $tag }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Time and Navigation -->
    <div class="flex items-center gap-3.5 ml-4 shrink-0">
        @if ($timestamp)
            <div @class([
                'font-label-mono text-[11px] tracking-wide whitespace-nowrap',
                $timeDefaultClass => !$completed,
                $timeCompletedClass => $completed,
            ]) data-task-time="true" data-time-class="{{ $timeDefaultClass }}"
                data-time-completed-class="{{ $timeCompletedClass }}">
                {{ $timestamp }}
            </div>
        @endif
        <span
            class="material-symbols-outlined text-text-secondary/40 text-[16px] transition-transform duration-200 group-hover:text-primary group-hover:translate-x-0.5"
            aria-hidden="true">arrow_forward_ios</span>
    </div>
</div>
