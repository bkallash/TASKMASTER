@extends('layouts.dashboard-layout')

@section('title', 'TASKMASTER_ Activity Log')

@section('body-class', 'overflow-hidden h-screen')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar grid-bg')
@section('content-outer-class', 'p-gutter md:p-container-padding')
@section('content-max-width', 'max-w-5xl')

@section('page-header')
    <x-dashboard.page-header class="h-auto py-4">
        <x-slot:leading>
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-status-purple text-2xl">terminal</span>
                <div>
                    <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">ACTIVITY_LOG</h1>
                    <p class="font-body-sm text-body-sm text-text-secondary">SYSTEM EVENT STREAM &amp; AUDIT TRAIL</p>
                </div>
            </div>
        </x-slot:leading>
        <x-slot:stats>
            <div class="flex items-center gap-3">
                <div class="border border-border-subtle bg-surface/30 px-4 py-2 rounded-[10px] min-w-[90px] text-center">
                    <div class="font-label-mono text-[10px] text-text-secondary uppercase">Total Events</div>
                    <div class="font-headline-md text-headline-md text-primary mt-0.5">{{ $totalLogs }}</div>
                </div>
                <div class="border border-border-subtle bg-surface/30 px-4 py-2 rounded-[10px] min-w-[90px] text-center">
                    <div class="font-label-mono text-[10px] text-text-secondary uppercase">Today</div>
                    <div class="font-headline-md text-headline-md text-status-green mt-0.5">{{ $todayLogs }}</div>
                </div>
            </div>
        </x-slot:stats>
    </x-dashboard.page-header>
@endsection

@php
    $eventColors = [
        'task.created'    => ['bg' => 'bg-status-green/10',  'border' => 'border-status-green/30',  'text' => 'text-status-green',  'dot' => 'bg-status-green'],
        'task.updated'    => ['bg' => 'bg-status-blue/10',   'border' => 'border-status-blue/30',   'text' => 'text-status-blue',   'dot' => 'bg-status-blue'],
        'task.completed'  => ['bg' => 'bg-status-cyan/10',   'border' => 'border-status-cyan/30',   'text' => 'text-status-cyan',   'dot' => 'bg-status-cyan'],
        'task.deleted'    => ['bg' => 'bg-status-red/10',    'border' => 'border-status-red/30',    'text' => 'text-status-red',    'dot' => 'bg-status-red'],
        'project.created' => ['bg' => 'bg-status-green/10',  'border' => 'border-status-green/30',  'text' => 'text-status-green',  'dot' => 'bg-status-green'],
        'project.updated' => ['bg' => 'bg-status-blue/10',   'border' => 'border-status-blue/30',   'text' => 'text-status-blue',   'dot' => 'bg-status-blue'],
        'project.deleted' => ['bg' => 'bg-status-red/10',    'border' => 'border-status-red/30',    'text' => 'text-status-red',    'dot' => 'bg-status-red'],
    ];

    $eventIcons = [
        'task.created'    => 'add_task',
        'task.updated'    => 'edit',
        'task.completed'  => 'task_alt',
        'task.deleted'    => 'delete',
        'project.created' => 'create_new_folder',
        'project.updated' => 'drive_file_rename_outline',
        'project.deleted' => 'folder_delete',
    ];

    $eventLabels = [
        'task.created'    => 'TASK_CREATED',
        'task.updated'    => 'TASK_UPDATED',
        'task.completed'  => 'TASK_COMPLETED',
        'task.deleted'    => 'TASK_DELETED',
        'project.created' => 'PROJECT_CREATED',
        'project.updated' => 'PROJECT_UPDATED',
        'project.deleted' => 'PROJECT_DELETED',
    ];
@endphp

@section('content')
    <div class="flex flex-col gap-6 pb-24">

        {{-- ── Filters ── --}}
        <section class="border border-border-subtle bg-surface-container-lowest/40 backdrop-blur-md p-4 rounded-[16px] shadow-sm">
            <form method="GET" action="{{ route('logs') }}" id="log-filter-form" class="flex flex-wrap items-end gap-3">
                {{-- Event type --}}
                <div class="flex flex-col gap-1.5 flex-1 min-w-[160px]">
                    <label class="font-label-mono text-[10px] text-text-secondary uppercase tracking-wider" for="filter-event">Event Type</label>
                    <select id="filter-event" name="event"
                        class="bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono px-3 py-2 rounded-[8px] focus:border-primary/60 focus:outline-none transition-colors appearance-none cursor-pointer">
                        <option value="">All Events</option>
                        @foreach($eventLabels as $val => $label)
                            <option value="{{ $val }}" @selected(request('event') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Subject type --}}
                <div class="flex flex-col gap-1.5 min-w-[140px]">
                    <label class="font-label-mono text-[10px] text-text-secondary uppercase tracking-wider" for="filter-subject">Subject</label>
                    <select id="filter-subject" name="subject_type"
                        class="bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono px-3 py-2 rounded-[8px] focus:border-primary/60 focus:outline-none transition-colors appearance-none cursor-pointer">
                        <option value="">All Subjects</option>
                        <option value="task"    @selected(request('subject_type') === 'task')>Tasks</option>
                        <option value="project" @selected(request('subject_type') === 'project')>Projects</option>
                    </select>
                </div>

                {{-- Date from --}}
                <div class="flex flex-col gap-1.5 min-w-[150px]">
                    <label class="font-label-mono text-[10px] text-text-secondary uppercase tracking-wider" for="filter-date-from">From</label>
                    <input id="filter-date-from" name="date_from" type="date"
                        value="{{ request('date_from') }}"
                        class="bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono px-3 py-2 rounded-[8px] focus:border-primary/60 focus:outline-none transition-colors">
                </div>

                {{-- Date to --}}
                <div class="flex flex-col gap-1.5 min-w-[150px]">
                    <label class="font-label-mono text-[10px] text-text-secondary uppercase tracking-wider" for="filter-date-to">To</label>
                    <input id="filter-date-to" name="date_to" type="date"
                        value="{{ request('date_to') }}"
                        class="bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono px-3 py-2 rounded-[8px] focus:border-primary/60 focus:outline-none transition-colors">
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <button type="submit" id="log-filter-submit"
                        class="bg-primary text-background font-label-caps text-xs py-2 px-5 rounded-[8px] hover:bg-surface-tint transition-all font-bold">
                        FILTER
                    </button>
                    @if(request()->hasAny(['event', 'subject_type', 'date_from', 'date_to']))
                        <a href="{{ route('logs') }}" id="log-filter-clear"
                            class="border border-border-subtle text-text-secondary font-label-caps text-xs py-2 px-4 rounded-[8px] hover:text-primary hover:border-primary/40 transition-all">
                            CLEAR
                        </a>
                    @endif
                </div>
            </form>
        </section>

        {{-- ── Log Feed ── --}}
        <section class="border border-border-subtle bg-surface-container-lowest/40 backdrop-blur-md rounded-[16px] shadow-sm overflow-hidden">

            {{-- Terminal header bar --}}
            <div class="flex items-center justify-between px-5 py-3 border-b border-border-subtle bg-[#050505]/60">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-status-red/70"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-status-orange/70"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-status-green/70"></span>
                    <span class="font-label-mono text-[10px] text-text-secondary ml-3 tracking-wider uppercase">event_stream.log</span>
                </div>
                <span class="font-label-mono text-[10px] text-text-secondary">{{ $logs->total() }} records</span>
            </div>

            @if($logs->isEmpty())
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-24 px-8 text-center">
                    <span class="material-symbols-outlined text-text-secondary/30 text-5xl mb-4">terminal</span>
                    <h3 class="font-headline-sm text-headline-sm text-text-secondary">NO_EVENTS_RECORDED</h3>
                    <p class="font-body-sm text-body-sm text-text-secondary/60 mt-2 max-w-xs">
                        Activity events will appear here as you create, update, or delete tasks and projects.
                    </p>
                </div>
            @else
                {{-- Log rows --}}
                <div class="divide-y divide-border-subtle/40" id="log-feed">
                    @foreach($logs as $index => $log)
                        @php
                            $colors    = $eventColors[$log->event] ?? ['bg' => 'bg-surface/20', 'border' => 'border-border-subtle', 'text' => 'text-text-secondary', 'dot' => 'bg-text-secondary'];
                            $icon      = $eventIcons[$log->event] ?? 'info';
                            $label     = $eventLabels[$log->event] ?? strtoupper($log->event);
                            $metadata  = $log->metadata ?? [];
                            $hasDetail = !empty($metadata);
                            $rowId     = 'log-row-' . $log->id;
                        @endphp

                        <div class="group relative log-row" id="{{ $rowId }}">
                            {{-- Main log row --}}
                            <div class="flex items-start gap-4 px-5 py-3.5 hover:bg-white/[0.02] transition-colors {{ $hasDetail ? 'cursor-pointer' : '' }}"
                                 @if($hasDetail) onclick="toggleLogDetail('{{ $rowId }}')" @endif>

                                {{-- Timeline dot --}}
                                <div class="flex flex-col items-center gap-1 pt-0.5 shrink-0">
                                    <span class="w-2 h-2 rounded-full {{ $colors['dot'] }} shrink-0 mt-1"></span>
                                    @if(!$loop->last)
                                        <div class="w-px flex-1 bg-border-subtle/30 min-h-[20px]"></div>
                                    @endif
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        {{-- Event badge --}}
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-[5px] {{ $colors['bg'] }} {{ $colors['border'] }} border font-label-mono text-[10px] {{ $colors['text'] }} tracking-wider shrink-0">
                                            <span class="material-symbols-outlined text-[12px]">{{ $icon }}</span>
                                            {{ $label }}
                                        </span>

                                        {{-- Subject type pill --}}
                                        <span class="font-label-mono text-[10px] text-text-secondary/60 uppercase tracking-wider">
                                            {{ $log->subject_type }}
                                        </span>

                                        {{-- Expand icon if has details --}}
                                        @if($hasDetail)
                                            <span class="material-symbols-outlined text-[14px] text-text-secondary/40 ml-auto log-chevron transition-transform duration-200" id="{{ $rowId }}-chevron">
                                                expand_more
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Subject title --}}
                                    <p class="font-body-sm text-body-sm text-primary truncate">
                                        {{ $log->subject_title ?? 'Unknown' }}
                                    </p>

                                    {{-- Timestamp --}}
                                    <p class="font-label-mono text-[10px] text-text-secondary/50 mt-0.5">
                                        {{ $log->created_at->format('Y.m.d_H:i:s') }}
                                        &nbsp;&bull;&nbsp;
                                        {{ $log->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>

                            {{-- Expandable metadata panel --}}
                            @if($hasDetail)
                                <div class="log-detail hidden px-5 pb-4 ml-10" id="{{ $rowId }}-detail">
                                    <div class="border border-border-subtle/50 bg-[#050505] rounded-[8px] p-4 font-label-mono text-[11px] text-text-secondary overflow-x-auto">
                                        <div class="text-text-secondary/50 mb-2 text-[10px] uppercase tracking-wider">// metadata</div>

                                        @if($log->event === 'task.updated' && isset($metadata['changes']))
                                            @if(empty($metadata['changes']))
                                                <div class="text-text-secondary/50 italic">No field changes recorded.</div>
                                            @else
                                                <table class="w-full text-left">
                                                    <thead>
                                                        <tr class="text-text-secondary/50 text-[10px] uppercase border-b border-border-subtle/30">
                                                            <th class="pb-1.5 pr-6 font-normal">field</th>
                                                            <th class="pb-1.5 pr-6 font-normal">from</th>
                                                            <th class="pb-1.5 font-normal">to</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($metadata['changes'] as $field => $change)
                                                            <tr class="border-b border-border-subtle/20 last:border-0">
                                                                <td class="py-1.5 pr-6 text-status-blue">{{ $field }}</td>
                                                                <td class="py-1.5 pr-6 text-status-red/80">
                                                                    @if(is_array($change))
                                                                        {{ $change['from'] ?? '–' }}
                                                                    @else
                                                                        –
                                                                    @endif
                                                                </td>
                                                                <td class="py-1.5 text-status-green/80">
                                                                    @if(is_array($change))
                                                                        {{ $change['to'] ?? '–' }}
                                                                    @else
                                                                        changed
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endif
                                        @elseif($log->event === 'task.completed' && isset($metadata['old_status']))
                                            <div class="flex gap-6">
                                                <div>
                                                    <span class="text-text-secondary/50 block text-[10px]">previous_status</span>
                                                    <span class="text-status-red/80">{{ $metadata['old_status'] }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-text-secondary/50 block text-[10px]">new_status</span>
                                                    <span class="text-status-green">{{ $metadata['new_status'] }}</span>
                                                </div>
                                            </div>
                                        @else
                                            <pre class="whitespace-pre-wrap break-words leading-relaxed">{{ json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- ── Pagination ── --}}
                @if($logs->hasPages())
                    <div class="px-5 py-4 border-t border-border-subtle/60 flex items-center justify-between gap-4">
                        <span class="font-label-mono text-[10px] text-text-secondary">
                            Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} events
                        </span>
                        <div class="flex items-center gap-1">
                            @if($logs->onFirstPage())
                                <span class="px-3 py-1.5 border border-border-subtle/40 font-label-mono text-[10px] text-text-secondary/30 rounded-[6px] cursor-not-allowed">&laquo; PREV</span>
                            @else
                                <a href="{{ $logs->previousPageUrl() }}" id="log-page-prev"
                                    class="px-3 py-1.5 border border-border-subtle font-label-mono text-[10px] text-text-secondary hover:text-primary hover:border-primary/40 rounded-[6px] transition-colors">&laquo; PREV</a>
                            @endif

                            @foreach($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
                                @if($page === $logs->currentPage())
                                    <span class="px-3 py-1.5 bg-primary text-background font-label-mono text-[10px] font-bold rounded-[6px]">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" id="log-page-{{ $page }}"
                                        class="px-3 py-1.5 border border-border-subtle font-label-mono text-[10px] text-text-secondary hover:text-primary hover:border-primary/40 rounded-[6px] transition-colors">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if($logs->hasMorePages())
                                <a href="{{ $logs->nextPageUrl() }}" id="log-page-next"
                                    class="px-3 py-1.5 border border-border-subtle font-label-mono text-[10px] text-text-secondary hover:text-primary hover:border-primary/40 rounded-[6px] transition-colors">NEXT &raquo;</a>
                            @else
                                <span class="px-3 py-1.5 border border-border-subtle/40 font-label-mono text-[10px] text-text-secondary/30 rounded-[6px] cursor-not-allowed">NEXT &raquo;</span>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection

@push('scripts')
<script>
    function toggleLogDetail(rowId) {
        const detail  = document.getElementById(rowId + '-detail');
        const chevron = document.getElementById(rowId + '-chevron');
        if (!detail) return;

        const isHidden = detail.classList.contains('hidden');
        detail.classList.toggle('hidden', !isHidden);
        if (chevron) {
            chevron.style.transform = isHidden ? 'rotate(180deg)' : '';
        }
    }
</script>
@endpush
