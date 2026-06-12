@extends('layouts.dashboard-layout')

@section('title', 'TaskMaster - Upcoming Schedule')

@section('body-class', 'overflow-hidden h-screen')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar grid-bg')
@section('content-outer-class', 'p-gutter md:p-container-padding')
@section('content-max-width', 'max-w-4xl')

@section('page-header')
    <x-dashboard.page-header :sticky="false" class="h-auto py-4">
        <x-slot:leading>
            <div class="flex flex-col gap-1">
                <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">Upcoming Schedule</h1>
                <p class="font-body-sm text-body-sm text-text-secondary/80">CHRONOLOGICAL EVENT PIPELINE AND FUTURE DEADLINES</p>
            </div>
        </x-slot:leading>
        <x-slot:actions>
            <div class="relative group">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-text-secondary/70 group-focus-within:text-primary text-[14px]">search</span>
            <input
                    class="bg-[#050505] border border-border-subtle text-primary font-label-mono text-label-mono pl-9 pr-4 py-1.5 rounded-[8px] focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/20 transition-all w-48 placeholder:text-text-secondary/50"
                    placeholder="SEARCH _" type="text" />
        </div>
        </x-slot:actions>
    </x-dashboard.page-header>
@endsection

@section('content')
    <div class="space-y-8 pb-24">
        <!-- Hero Section -->
        <section class="border border-border-subtle/80 bg-surface-container-lowest/50 backdrop-blur-md p-6 sm:p-8 rounded-[16px] shadow-sm relative overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(10,132,255,0.06),transparent_35%),radial-gradient(circle_at_bottom_left,rgba(191,90,242,0.04),transparent_30%)] pointer-events-none">
            </div>
            <div class="relative flex flex-col gap-4">
                <div class="flex items-center gap-2 text-text-secondary/70">
                    <span class="material-symbols-outlined text-status-blue text-sm">calendar_month</span>
                    <span class="font-label-mono text-label-mono uppercase tracking-[0.24em] text-[10px]">Future Execution Stream</span>
                </div>
                <div class="flex flex-col gap-2 max-w-2xl">
                    <h2 class="font-headline-md text-headline-md text-primary tracking-tight">YOUR NEXT DEADLINES</h2>
                    <p class="font-body-sm text-body-sm text-text-secondary/80 leading-relaxed">
                        Comprehensive log of all scheduled tasks due after today, dynamically structured by deadline.
                    </p>
                </div>
            </div>
        </section>

        <!-- Date Groups -->
        @forelse ($upcomingTaskGroups as $group)
            <section class="space-y-3">
                <div class="flex items-end gap-4 flex-wrap">
                    <div>
                        <h2 class="font-headline-sm text-headline-sm text-primary uppercase font-bold tracking-tight">{{ $group['label'] }}</h2>
                        <p class="font-label-mono text-[10px] text-text-secondary/70 uppercase tracking-[0.18em] mt-0.5">
                            {{ $group['date']->format('l, M j') }}
                        </p>
                    </div>
                    <div class="h-[1px] bg-border-subtle/50 flex-1 mb-2"></div>
                    <span class="font-label-mono text-[10px] text-text-secondary/70 uppercase tracking-[0.18em] bg-surface/30 px-2 py-0.5 rounded-full border border-border-subtle mb-1">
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
                class="border border-border-subtle bg-surface-container-lowest/40 backdrop-blur-md p-10 sm:p-16 flex items-center justify-center min-h-[300px] rounded-[16px] shadow-sm">
                <div class="flex flex-col items-center gap-3 text-center max-w-sm">
                    <span class="material-symbols-outlined text-text-secondary/40 text-5xl">event_busy</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary tracking-tight">NO_UPCOMING_TASKS</h2>
                    <p class="font-body-sm text-body-sm text-text-secondary/80 leading-relaxed">
                        No upcoming tasks have been registered beyond today's queue.
                    </p>
                </div>
            </section>
        @endforelse
    </div>
@endsection

@push('scripts')
    <x-scripts.in-place-task-completion />
@endpush
