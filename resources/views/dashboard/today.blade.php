@extends('layouts.dashboard-layout')

@section('title', "TaskMaster - Today's Tasks")

@section('page-header')
    <x-dashboard.page-header class="h-20">
        <x-slot:leading>
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">Today's Tasks</h1>
                    <p class="font-body-sm text-body-sm text-text-secondary" id="current-date-display"></p>
                </div>
            </div>
            <div class="hidden lg:flex items-center gap-2 text-text-secondary ml-6">
                <span class="font-label-mono text-label-mono">LIVE</span>
                <span class="w-2 h-2 rounded-full bg-status-green"></span>
            </div>
        </x-slot:leading>
        <x-slot:stats>
            <x-dashboard.stat-box label="TOTAL" :value="$todayTasks->count() + $completedTodayTasks->count()" valueId="summaryTotalCount" />
            <x-dashboard.stat-box label="DONE" :value="$completedTodayTasks->count()" valueId="summaryDoneCount"
                valueClass="text-status-green" />
        </x-slot:stats>
    </x-dashboard.page-header>
@endsection

@section('content')
    <div class="flex flex-col gap-6">
        <x-dashboard.task-board>
            <x-slot:left>
                <x-dashboard.task-column title="TODAY" icon="bolt" iconColor="text-status-orange"
                    countId="todayTasksCount" listId="todayTasksList" emptyId="todayEmpty" emptyIcon="check_circle"
                    emptyMessage="NO_TASKS_TODAY" :tasks="$todayTasks" minHeight="min-h-96">
                    <x-slot:footer>
                        <x-dashboard.quick-add-task />
                    </x-slot:footer>
                </x-dashboard.task-column>
            </x-slot:left>
            <x-slot:right>
                <x-dashboard.task-column title="COMPLETED TODAY" icon="check_circle" iconColor="text-status-green"
                    countId="completedTodayTasksCount" listId="completedTodayTasksList" emptyId="completedTodayEmpty"
                    emptyIcon="task_alt" emptyMessage="NO_COMPLETED_TASKS" :tasks="$completedTodayTasks"
                    minHeight="min-h-96" />
            </x-slot:right>
        </x-dashboard.task-board>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dateDisplay = document.getElementById('current-date-display');
            if (!dateDisplay) {
                return;
            }

            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const days = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];

            dateDisplay.textContent = `${year}.${month}.${day}_${days[now.getDay()]}`;
        });
    </script>
    <x-scripts.dual-column-task-board openListId="todayTasksList" doneListId="completedTodayTasksList"
        openCountId="todayTasksCount" doneCountId="completedTodayTasksCount" openEmptyId="todayEmpty"
        doneEmptyId="completedTodayEmpty" summaryTotalId="summaryTotalCount" summaryDoneId="summaryDoneCount" />
    <x-scripts.quick-add-task :storeUrl="route('task.store')" />
@endpush
