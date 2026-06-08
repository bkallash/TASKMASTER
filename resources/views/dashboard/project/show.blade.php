@extends('layouts.dashboard-layout')

@section('title')
    {{ data_get($project, 'title', $project) }} - TaskMaster
@endsection

@section('content')
    @php
        $title = data_get($project, 'title', $project);
        $description = data_get($project, 'description', 'No description');
        $tags = data_get($project, 'tags', collect([]));
        $tasks = data_get($project, 'tasks', collect([]));
        $incompleteTasks = $tasks->filter(fn($task) => $task->status !== 'completed')->values();
        $completedTasks = $tasks->filter(fn($task) => $task->status === 'completed')->values();
        $accent = \App\Support\ProjectColorMap::hex(data_get($project, 'color', 'red'));
    @endphp

    <div class="py-8 space-y-6">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ route('projects.index') }}" class="text-text-secondary hover:text-primary shrink-0">← Back</a>
                <div class="flex items-center gap-3 min-w-0">
                    <span style="color: {{ $accent }};" class="shrink-0">■</span>
                    <h1 class="font-headline-md text-headline-md text-primary truncate">{{ $title }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <x-dashboard.stat-box label="OPEN" :value="$incompleteTasks->count()" valueId="summaryOpenCount" />
                <x-dashboard.stat-box label="DONE" :value="$completedTasks->count()" valueId="summaryDoneCount"
                    valueClass="text-status-green" />
            </div>
        </div>

        <div class="bg-surface-container p-6 border border-border-subtle">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-2">Description</h2>
            <p class="text-body-sm text-text-secondary">{{ $description }}</p>

            <h3 class="font-label-mono text-label-mono text-text-secondary mt-6 mb-2 uppercase">Tags</h3>
            <div class="flex gap-2 flex-wrap">
                @forelse($tags as $tag)
                    <span class="text-label-mono text-text-secondary bg-surface p-2 rounded">#{{ $tag }}</span>
                @empty
                    <span class="text-text-secondary">No tags</span>
                @endforelse
            </div>
        </div>

        <x-dashboard.task-board>
            <x-slot:left>
                <x-dashboard.task-column title="INCOMPLETE" icon="pending_actions" iconColor="text-status-orange"
                    countId="incompleteTasksCount" listId="incompleteTasksList" emptyId="incompleteEmpty"
                    emptyIcon="task_alt" emptyMessage="NO_INCOMPLETE_TASKS" :tasks="$incompleteTasks" />
            </x-slot:left>
            <x-slot:right>
                <x-dashboard.task-column title="COMPLETED" icon="check_circle" iconColor="text-status-green"
                    countId="completedTasksCount" listId="completedTasksList" emptyId="completedEmpty"
                    emptyIcon="check_circle" emptyMessage="NO_COMPLETED_TASKS" :tasks="$completedTasks" />
            </x-slot:right>
        </x-dashboard.task-board>
    </div>
@endsection

@push('scripts')
    <x-scripts.dual-column-task-board openListId="incompleteTasksList" doneListId="completedTasksList"
        openCountId="incompleteTasksCount" doneCountId="completedTasksCount" openEmptyId="incompleteEmpty"
        doneEmptyId="completedEmpty" summaryOpenId="summaryOpenCount" summaryDoneId="summaryDoneCount" />
@endpush
