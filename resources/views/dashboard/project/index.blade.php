@extends('layouts.dashboard-layout')

@section('title', 'TASKMASTER_ Projects Dashboard')

@section('body-class', 'overflow-hidden h-screen')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar grid-bg')
@section('content-outer-class', 'p-0')
@section('content-max-width', 'max-w-none')

@section('page-header')
    <div
        class="sticky top-0 z-30 bg-background/90 backdrop-blur-sm border-b border-border-subtle px-gutter md:px-container-padding py-4 flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
        <div>
            <h1 class="font-headline-md text-headline-md text-primary">PROJECTS</h1>
            <p class="font-label-mono text-label-mono text-text-secondary mt-1">ACTIVE: {{ $projects->count() }}</p>
        </div>
        <div class="flex w-full md:w-auto gap-4 items-center">
            <div class="relative w-full md:w-64">
                <input
                    class="w-full bg-background border border-border-subtle text-primary font-label-mono text-label-mono px-4 py-2 focus:outline-none focus:border-primary focus:ring-0 placeholder:text-text-secondary"
                    placeholder="+ New project..." type="text" />
            </div>
            <button id="open-create-modal"
                class="bg-primary text-background font-label-mono text-label-mono px-6 py-2 border border-primary hover:bg-transparent hover:text-primary transition-colors whitespace-nowrap"
                type="button">
                CREATE _
            </button>
        </div>
    </div>
@endsection

@section('content')
    <div class="p-gutter md:p-container-padding">
        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-card-gap bg-transparent border border-border-subtle">
            @forelse($projects as $project)
                <x-project-card :project="$project" />
            @empty
                <div
                    class="col-span-full bg-surface-container-lowest border border-border-subtle p-16 sm:p-20 flex flex-col items-center justify-center min-h-96 relative overflow-hidden">
                    <div
                        class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(10,132,255,0.08),transparent_40%),radial-gradient(circle_at_bottom_left,rgba(191,90,242,0.06),transparent_40%)] pointer-events-none">
                    </div>
                    <div class="relative z-10 flex flex-col items-center gap-4">
                        <span
                            class="material-symbols-outlined text-text-secondary text-6xl mb-2 opacity-50">folder_open</span>
                        <h2 class="font-headline-md text-headline-md text-primary tracking-tighter">
                            NO_PROJECTS_INITIALIZED</h2>
                        <p class="font-body-sm text-body-sm text-text-secondary text-center max-w-md mb-4">
                            Start by creating your first project. Organize tasks and collaborate more effectively.
                        </p>
                        <button id="create-first-project-btn" type="button"
                            class="mt-6 bg-primary text-background px-6 py-2 font-label-mono text-label-mono font-bold hover:bg-surface-tint transition-colors border border-primary">
                            CREATE_FIRST_PROJECT _
                        </button>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <x-scripts.project-delete />
    @include('dashboard.project._create_modal')
@endpush
