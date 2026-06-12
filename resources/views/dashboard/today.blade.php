@extends('layouts.dashboard-layout')

@section('title', "TaskMaster - Today's Tasks")

@section('body-class', 'overflow-hidden h-screen')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar grid-bg')
@section('content-outer-class', 'p-gutter md:p-container-padding')
@section('content-max-width', 'max-w-5xl')

@section('page-header')
    @php
        $totalCount = $todayTasks->count() + $completedTodayTasks->count();
        $percent = $totalCount > 0 ? round(($completedTodayTasks->count() / $totalCount) * 100) : 0;
    @endphp
    <x-dashboard.page-header :sticky="false" class="h-auto py-4">
        <x-slot:leading>
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center gap-3">
                    <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">Today's Tasks</h1>
                    <div class="hidden sm:flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-status-green/10 text-status-green border border-status-green/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-status-green animate-pulse"></span>
                        <span class="font-label-mono text-[10px] tracking-wider font-bold">ONLINE</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-text-secondary/70 text-sm">schedule</span>
                    <span class="font-label-mono text-label-mono text-text-secondary/80" id="current-date-display"></span>
                </div>
            </div>
        </x-slot:leading>
        
        <x-slot:stats>
            <div class="flex items-center gap-4">
                <!-- Total Tasks Card -->
                <div class="border border-border-subtle bg-surface/30 px-4 py-2 rounded-[10px] min-w-[100px] shadow-sm relative overflow-hidden group hover:border-border-subtle/80 transition-colors">
                    <div class="font-label-mono text-[10px] text-text-secondary uppercase">Total Tasks</div>
                    <div class="font-headline-md text-headline-md text-primary mt-0.5" id="summaryTotalCount">
                        {{ $totalCount }}
                    </div>
                </div>
                <!-- Done Tasks Card -->
                <div class="border border-border-subtle bg-surface/30 px-4 py-2 rounded-[10px] min-w-[100px] shadow-sm relative overflow-hidden group hover:border-border-subtle/80 transition-colors">
                    <div class="font-label-mono text-[10px] text-text-secondary uppercase">Completed</div>
                    <div class="font-headline-md text-headline-md text-status-green mt-0.5" id="summaryDoneCount">
                        {{ $completedTodayTasks->count() }}
                    </div>
                </div>
            </div>
        </x-slot:stats>
    </x-dashboard.page-header>
@endsection

@section('content')
    @php
        $totalCount = $todayTasks->count() + $completedTodayTasks->count();
        $percent = $totalCount > 0 ? round(($completedTodayTasks->count() / $totalCount) * 100) : 0;
    @endphp
    <div class="flex flex-col gap-6 pb-24">
        <!-- Progress Diagnostic Dashboard -->
        <section class="border border-border-subtle bg-surface-container-lowest/40 backdrop-blur-md p-5 rounded-[16px] shadow-sm relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(50,215,75,0.02),transparent_35%)] pointer-events-none"></div>
            <div class="flex flex-col gap-3 relative z-10">
                <div class="flex justify-between items-center font-label-mono text-label-mono">
                    <span class="text-text-secondary uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-status-green">speed</span>
                        Task_Execution_Efficiency
                    </span>
                    <span class="text-status-green font-bold" id="progressPercentText">{{ $percent }}%</span>
                </div>
                <div class="w-full bg-[#121212] h-2.5 rounded-full overflow-hidden border border-border-subtle relative">
                    <div id="progressBar" class="bg-status-green h-full rounded-full transition-all duration-500 shadow-[0_0_8px_rgba(50,215,75,0.3)]" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        </section>

        <!-- Column Layout Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <!-- Left Column: Pending Tasks -->
            <section class="bg-surface-container-lowest/60 border border-border-subtle p-5 rounded-[16px] shadow-sm backdrop-blur-md flex flex-col min-h-[400px]">
                <div class="flex justify-between items-center pb-4 border-b border-border-subtle/60 mb-4">
                    <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-status-orange text-lg">bolt</span>
                        Active Tasks
                    </h3>
                    <span class="font-label-mono text-xs text-text-secondary bg-surface px-2.5 py-1 rounded-full border border-border-subtle" id="todayTasksCount">
                        {{ $todayTasks->count() }} Tasks
                    </span>
                </div>

                <div id="todayTasksList" class="flex-1 flex flex-col gap-3 overflow-y-auto max-h-[60vh] custom-scrollbar pr-1">
                    @forelse ($todayTasks as $task)
                        <x-today-task-card :task="$task" />
                    @empty
                        <div id="todayEmpty" class="flex-1 flex flex-col items-center justify-center p-8 text-center min-h-[300px]">
                            <span class="material-symbols-outlined text-text-secondary/50 text-4xl mb-3">check_circle</span>
                            <h3 class="font-headline-sm text-headline-sm text-primary">ALL_CLEAR</h3>
                            <p class="font-body-sm text-body-sm text-text-secondary mt-1">No pending tasks for today.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Quick Task Add block -->
                <div class="mt-5 pt-4 border-t border-border-subtle/60">
                    <div class="border border-border-subtle bg-[#050505] rounded-[10px] p-2.5 flex items-center gap-3 focus-within:border-primary/60 focus-within:ring-1 focus-within:ring-primary/20 transition-all shadow-inner">
                        <span class="font-label-mono text-label-mono text-text-secondary/70 pl-1 select-none">&gt;_</span>
                        <input
                            class="bg-transparent border-none outline-none flex-1 font-body-sm text-body-sm text-primary placeholder-text-secondary/50 focus:ring-0 p-0"
                            id="quickTaskInput" placeholder="Quick add task title..." type="text" autocomplete="off" />
                        <button
                            class="font-label-caps text-xs bg-primary text-background font-bold px-4 py-2 rounded-[6px] hover:bg-surface-tint transition-all"
                            id="quickTaskAdd" type="button">
                            ADD
                        </button>
                    </div>
                </div>
            </section>

            <!-- Right Column: Completed Tasks -->
            <section class="bg-surface-container-lowest/60 border border-border-subtle p-5 rounded-[16px] shadow-sm backdrop-blur-md flex flex-col min-h-[400px]">
                <div class="flex justify-between items-center pb-4 border-b border-border-subtle/60 mb-4">
                    <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-status-green text-lg">check_circle</span>
                        Completed Today
                    </h3>
                    <span class="font-label-mono text-xs text-text-secondary bg-surface px-2.5 py-1 rounded-full border border-border-subtle" id="completedTodayTasksCount">
                        {{ $completedTodayTasks->count() }} Tasks
                    </span>
                </div>

                <div id="completedTodayTasksList" class="flex-1 flex flex-col gap-3 overflow-y-auto max-h-[60vh] custom-scrollbar pr-1">
                    @forelse ($completedTodayTasks as $task)
                        <x-today-task-card :task="$task" />
                    @empty
                        <div id="completedTodayEmpty" class="flex-1 flex flex-col items-center justify-center p-8 text-center min-h-[300px]">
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Live system clock updater
            const dateDisplay = document.getElementById('current-date-display');
            if (dateDisplay) {
                const updateClock = () => {
                    const now = new Date();
                    const year = now.getFullYear();
                    const month = String(now.getMonth() + 1).padStart(2, '0');
                    const day = String(now.getDate()).padStart(2, '0');
                    const hour = String(now.getHours()).padStart(2, '0');
                    const minute = String(now.getMinutes()).padStart(2, '0');
                    const second = String(now.getSeconds()).padStart(2, '0');
                    const days = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
                    dateDisplay.textContent = `${year}.${month}.${day}_${hour}:${minute}:${second}_${days[now.getDay()]}`;
                };
                updateClock();
                setInterval(updateClock, 1000);
            }

            // Sync progress bar element based on stats change
            const summaryTotal = document.getElementById('summaryTotalCount');
            const summaryDone = document.getElementById('summaryDoneCount');
            const progressBar = document.getElementById('progressBar');
            const progressPercentText = document.getElementById('progressPercentText');

            const observer = new MutationObserver(() => {
                const total = parseInt(summaryTotal?.textContent || '0', 10);
                const done = parseInt(summaryDone?.textContent || '0', 10);
                const percent = total > 0 ? Math.round((done / total) * 100) : 0;
                
                if (progressBar) {
                    progressBar.style.width = `${percent}%`;
                }
                if (progressPercentText) {
                    progressPercentText.textContent = `${percent}%`;
                }
            });

            if (summaryTotal) observer.observe(summaryTotal, { childList: true, characterData: true, subtree: true });
            if (summaryDone) observer.observe(summaryDone, { childList: true, characterData: true, subtree: true });
        });
    </script>
    <x-scripts.dual-column-task-board openListId="todayTasksList" doneListId="completedTodayTasksList"
        openCountId="todayTasksCount" doneCountId="completedTodayTasksCount" openEmptyId="todayEmpty"
        doneEmptyId="completedTodayEmpty" summaryTotalId="summaryTotalCount" summaryDoneId="summaryDoneCount" />
    <x-scripts.quick-add-task :storeUrl="route('task.store')" />
@endpush
