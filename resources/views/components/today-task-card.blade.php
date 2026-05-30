@props(['task'])

@php
    $priority = strtoupper($task->priority ?? 'LOW');
    $priorityClasses = [
        'HIGH' => 'border-status-red text-status-red',
        'MED' => 'border-status-orange text-status-orange',
        'LOW' => 'border-status-blue text-status-blue',
    ];
    $priorityClass = $priorityClasses[$priority] ?? $priorityClasses['LOW'];
    $completedPriorityClass = 'border-border-subtle text-text-secondary opacity-50';
    $completed = $task->status === 'completed';
    $timestamp = $task->due_date ? \Illuminate\Support\Carbon::parse($task->due_date)->format('H:i') : null;
    $timeDefaultClass = 'text-text-secondary';
    $timeCompletedClass = 'text-text-secondary opacity-50';
@endphp

<div @class([
    'task-row group bg-background border border-border-subtle p-4 flex items-center justify-between transition-colors duration-150 cursor-pointer',
    'status-done' => $completed,
]) data-task-card="true" data-task-id="{{ $task->id }}">
    <div class="flex items-center gap-4 flex-1">
        <button @class([
            'w-5 h-5 border flex items-center justify-center task-status-box transition-colors duration-150',
            'border-status-green' => $completed,
            'border-border-subtle' => !$completed,
        ]) data-complete-task="true" data-task-id="{{ $task->id }}"
            data-completed="{{ $completed ? 'true' : 'false' }}" type="button">
            <span @class([
                'material-symbols-outlined text-status-green',
                'opacity-100' => $completed,
                'opacity-0' => !$completed,
            ]) style="font-size: 16px;">check</span>
        </button>
        <div @class([
            'border px-2 py-0.5 font-label-mono text-label-mono',
            $priorityClass => !$completed,
            $completedPriorityClass => $completed,
        ]) data-priority-chip="true" data-priority-class="{{ $priorityClass }}"
            data-priority-completed-class="{{ $completedPriorityClass }}">
            {{ $priority }}
        </div>
        <div class="flex flex-col gap-2 min-w-0">
            <span class="font-body-lg text-body-lg text-primary task-title truncate">
                {{ $task->title }}
            </span>
            @if (!empty($task->tags))
                <div class="flex flex-wrap gap-2">
                    @foreach ($task->tags as $tag)
                        <span
                            class="border border-border-subtle px-2 py-1 font-label-mono text-label-mono text-text-secondary">#{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    @if ($timestamp)
        <div @class([
            'font-label-mono text-label-mono ml-4 whitespace-nowrap',
            $timeDefaultClass => !$completed,
            $timeCompletedClass => $completed,
        ]) data-task-time="true" data-time-class="{{ $timeDefaultClass }}"
            data-time-completed-class="{{ $timeCompletedClass }}">
            {{ $timestamp }}
        </div>
    @endif
</div>
