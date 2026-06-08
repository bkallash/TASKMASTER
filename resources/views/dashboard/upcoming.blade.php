@extends('layouts.dashboard-layout')

@section('title', 'TaskMaster - Upcoming Schedule')

@section('body-class', 'h-screen overflow-hidden grid-bg')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar')
@section('content-max-width', 'max-w-5xl')

@section('page-header')
    <x-dashboard.page-header>
        <x-slot:leading>
            <span class="font-headline-md text-headline-md text-primary">UPCOMING_SCHEDULE</span>
        </x-slot:leading>
        <x-slot:actions>
            <div class="relative group">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-text-secondary group-focus-within:text-primary text-[16px]">search</span>
                <input
                    class="bg-background border border-border-subtle text-primary font-label-mono text-label-mono pl-9 pr-4 py-1 focus:outline-none focus:border-primary transition-colors w-48 placeholder-text-secondary"
                    placeholder="SEARCH _" type="text" />
            </div>
            <button class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors"
                type="button">
                SYNC
            </button>
        </x-slot:actions>
    </x-dashboard.page-header>
    <div class="md:hidden px-gutter py-4 border-b border-border-subtle bg-background">
        <h1 class="font-headline-md text-headline-md text-primary">UPCOMING_SCHEDULE</h1>
    </div>
@endsection

@section('content')
    <div class="space-y-10 pb-24">
        <section class="border border-border-subtle bg-surface-container-lowest p-5 sm:p-6 relative overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(10,132,255,0.12),transparent_35%),radial-gradient(circle_at_bottom_left,rgba(191,90,242,0.1),transparent_30%)]">
            </div>
            <div class="relative flex flex-col gap-6">
                <div class="flex items-center gap-3 text-text-secondary">
                    <span class="material-symbols-outlined text-status-blue text-lg">calendar_month</span>
                    <span class="font-label-mono text-label-mono uppercase tracking-[0.24em]">Tasks after today</span>
                </div>
                <div class="flex flex-col gap-3 max-w-2xl">
                    <h2 class="font-display-lg text-display-lg text-primary tracking-tighter">YOUR NEXT TASKS</h2>
                    <p class="font-body-lg text-body-lg text-text-secondary">
                        Everything due after today, grouped by day so the next few deadlines are easy to review.
                    </p>
                </div>
            </div>
        </section>

        @forelse ($upcomingTaskGroups as $group)
            <section class="space-y-4">
                <div class="flex items-end gap-4 flex-wrap">
                    <div>
                        <h2 class="font-headline-sm text-headline-sm text-primary uppercase">{{ $group['label'] }}</h2>
                        <p class="font-label-mono text-label-mono text-text-secondary uppercase tracking-[0.18em]">
                            {{ $group['date']->format('l, M j') }}
                        </p>
                    </div>
                    <div class="h-px bg-border-subtle flex-1 mb-2"></div>
                    <span class="font-label-mono text-label-mono text-text-secondary uppercase tracking-[0.18em]">
                        {{ $group['count'] }} TASK{{ $group['count'] === 1 ? '' : 'S' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    @foreach ($group['tasks'] as $task)
                        <x-upcoming-task-card :task="$task" />
                    @endforeach
                </div>
            </section>
        @empty
            <section
                class="border border-border-subtle bg-surface-container-lowest p-8 sm:p-10 flex items-center justify-center min-h-80">
                <div class="flex flex-col items-center gap-4 text-center max-w-md">
                    <span class="material-symbols-outlined text-text-secondary text-4xl">event_busy</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">NO_TASKS_AFTER_TODAY</h2>
                    <p class="font-body-sm text-body-sm text-text-secondary">
                        Future tasks will appear here once they are scheduled for tomorrow or later.
                    </p>
                </div>
            </section>
        @endforelse
    </div>
@endsection

@push('scripts')
    <x-scripts.in-place-task-completion />
@endpush
