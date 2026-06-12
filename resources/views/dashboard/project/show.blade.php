@extends('layouts.dashboard-layout')

@section('title')
    {{ data_get($project, 'title', $project) }} - TaskMaster
@endsection

@section('body-class', 'overflow-hidden h-screen')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar grid-bg')
@section('content-outer-class', 'p-gutter md:p-container-padding')
@section('content-max-width', 'max-w-5xl')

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

    <div class="space-y-6 pb-24">
        <!-- Header -->
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ route('projects.index') }}" 
                   class="font-label-mono text-label-mono text-text-secondary/80 hover:text-primary shrink-0 flex items-center gap-1.5 border border-border-subtle bg-[#0c0c0c] px-3 py-1.5 rounded-[8px] transition-all">
                    <span class="material-symbols-outlined text-[14px]">arrow_back</span> BACK
                </a>
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-3 h-3 rounded-full shrink-0 animate-pulse" style="background-color: {{ $accent }}; box-shadow: 0 0 8px {{ $accent }};"></span>
                    <h1 class="font-display-lg text-display-lg text-primary truncate tracking-tight">{{ $title }}</h1>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Open Tasks Stat -->
                <div class="border border-border-subtle bg-surface/30 px-4 py-2 rounded-[10px] min-w-[80px] shadow-sm relative overflow-hidden group hover:border-border-subtle/80 transition-colors">
                    <div class="font-label-mono text-[10px] text-text-secondary uppercase">Open</div>
                    <div class="font-headline-sm text-headline-sm text-primary mt-0.5" id="summaryOpenCount">
                        {{ $incompleteTasks->count() }}
                    </div>
                </div>
                <!-- Done Tasks Stat -->
                <div class="border border-border-subtle bg-surface/30 px-4 py-2 rounded-[10px] min-w-[80px] shadow-sm relative overflow-hidden group hover:border-border-subtle/80 transition-colors">
                    <div class="font-label-mono text-[10px] text-text-secondary uppercase">Done</div>
                    <div class="font-headline-sm text-headline-sm text-status-green mt-0.5" id="summaryDoneCount">
                        {{ $completedTasks->count() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Description Box -->
        <div class="bg-surface-container-lowest/60 backdrop-blur-md p-6 border border-border-subtle/70 rounded-[16px] shadow-sm relative overflow-hidden">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-2 tracking-tight">Description</h2>
            <p class="text-body-sm text-text-secondary/80 leading-relaxed">{{ $description }}</p>

            @if(!empty($tags) && count($tags) > 0)
                <h3 class="font-label-mono text-[10px] text-text-secondary/70 mt-5 mb-2 uppercase tracking-wider">Tags</h3>
                <div class="flex gap-2 flex-wrap">
                    @foreach($tags as $tag)
                        <span class="font-label-mono text-[10px] text-text-secondary bg-[#0a0a0a]/50 px-2.5 py-1 rounded-[6px] border border-border-subtle/60">#{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Dual Column Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <!-- Left Column: Incomplete Tasks -->
            <section class="bg-surface-container-lowest/60 border border-border-subtle p-5 rounded-[16px] shadow-sm backdrop-blur-md flex flex-col min-h-[400px]">
                <div class="flex justify-between items-center pb-4 border-b border-border-subtle/60 mb-4">
                    <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-status-orange text-lg">pending_actions</span>
                        Incomplete Tasks
                    </h3>
                    <span class="font-label-mono text-xs text-text-secondary bg-surface px-2.5 py-1 rounded-full border border-border-subtle" id="incompleteTasksCount">
                        {{ $incompleteTasks->count() }} Tasks
                    </span>
                </div>

                <div id="incompleteTasksList" class="flex-1 flex flex-col gap-3 overflow-y-auto max-h-[60vh] custom-scrollbar pr-1">
                    @forelse ($incompleteTasks as $task)
                        <x-today-task-card :task="$task" />
                    @empty
                        <div id="incompleteEmpty" class="flex-1 flex flex-col items-center justify-center p-8 text-center min-h-[300px]">
                            <span class="material-symbols-outlined text-text-secondary/50 text-4xl mb-3">task_alt</span>
                            <h3 class="font-headline-sm text-headline-sm text-primary">ALL_CLEAR</h3>
                            <p class="font-body-sm text-body-sm text-text-secondary mt-1">No incomplete tasks registered.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Right Column: Completed Tasks -->
            <section class="bg-surface-container-lowest/60 border border-border-subtle p-5 rounded-[16px] shadow-sm backdrop-blur-md flex flex-col min-h-[400px]">
                <div class="flex justify-between items-center pb-4 border-b border-border-subtle/60 mb-4">
                    <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-status-green text-lg">check_circle</span>
                        Completed Tasks
                    </h3>
                    <span class="font-label-mono text-xs text-text-secondary bg-surface px-2.5 py-1 rounded-full border border-border-subtle" id="completedTasksCount">
                        {{ $completedTasks->count() }} Tasks
                    </span>
                </div>

                <div id="completedTasksList" class="flex-1 flex flex-col gap-3 overflow-y-auto max-h-[60vh] custom-scrollbar pr-1">
                    @forelse ($completedTasks as $task)
                        <x-today-task-card :task="$task" />
                    @empty
                        <div id="completedEmpty" class="flex-1 flex flex-col items-center justify-center p-8 text-center min-h-[300px]">
                            <span class="material-symbols-outlined text-text-secondary/50 text-4xl mb-3">task_alt</span>
                            <h3 class="font-headline-sm text-headline-sm text-text-secondary">AWAITING_WORK</h3>
                            <p class="font-body-sm text-body-sm text-text-secondary mt-1">Completed tasks will compile here.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <x-scripts.dual-column-task-board openListId="incompleteTasksList" doneListId="completedTasksList"
        openCountId="incompleteTasksCount" doneCountId="completedTasksCount" openEmptyId="incompleteEmpty"
        doneEmptyId="completedEmpty" summaryOpenId="summaryOpenCount" summaryDoneId="summaryDoneCount" />
@endpush
