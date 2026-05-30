<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>TaskMaster - Today's Tasks</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed-variant": "#474646",
                        "outline": "#8e9192",
                        "on-background": "#e5e2e1",
                        "surface": "#131313",
                        "on-tertiary-fixed-variant": "#454747",
                        "inverse-surface": "#e5e2e1",
                        "status-purple": "#BF5AF2",
                        "on-error-container": "#ffdad6",
                        "on-surface": "#e5e2e1",
                        "surface-container-high": "#2a2a2a",
                        "surface-variant": "#353534",
                        "status-green": "#32D74B",
                        "surface-tint": "#c6c6c7",
                        "primary": "#ffffff",
                        "primary-fixed": "#e2e2e2",
                        "error": "#ffb4ab",
                        "on-secondary-fixed": "#1c1b1b",
                        "on-tertiary": "#2f3131",
                        "secondary-fixed": "#e5e2e1",
                        "on-primary": "#2f3131",
                        "tertiary-fixed-dim": "#c6c6c7",
                        "on-primary-container": "#636565",
                        "inverse-primary": "#5d5f5f",
                        "tertiary": "#ffffff",
                        "tertiary-container": "#e2e2e2",
                        "primary-container": "#e2e2e2",
                        "on-primary-fixed-variant": "#454747",
                        "secondary-container": "#4a4949",
                        "on-tertiary-container": "#636565",
                        "error-container": "#93000a",
                        "on-error": "#690005",
                        "surface-container-highest": "#353534",
                        "status-red": "#FF453A",
                        "tertiary-fixed": "#e2e2e2",
                        "background": "#131313",
                        "secondary-fixed-dim": "#c8c6c5",
                        "text-primary": "#FFFFFF",
                        "inverse-on-surface": "#313030",
                        "on-secondary-container": "#bab8b7",
                        "on-primary-fixed": "#1a1c1c",
                        "outline-variant": "#444748",
                        "on-surface-variant": "#c4c7c8",
                        "surface-container": "#201f1f",
                        "text-secondary": "#808080",
                        "surface-container-lowest": "#0e0e0e",
                        "status-blue": "#0A84FF",
                        "primary-fixed-dim": "#c6c6c7",
                        "surface-container-low": "#1c1b1b",
                        "secondary": "#c8c6c5",
                        "border-subtle": "#262626",
                        "status-orange": "#FF9F0A",
                        "on-tertiary-fixed": "#1a1c1c",
                        "on-secondary": "#313030",
                        "surface-bright": "#3a3939",
                        "surface-dim": "#131313"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "16px",
                        "unit": "4px",
                        "sidebar-width": "240px",
                        "card-gap": "1px",
                        "container-padding": "24px"
                    },
                    "fontFamily": {
                        "display-lg": [
                            "JetBrains Mono"
                        ],
                        "headline-md": [
                            "JetBrains Mono"
                        ],
                        "metric-huge": [
                            "JetBrains Mono"
                        ],
                        "label-caps": [
                            "JetBrains Mono"
                        ],
                        "headline-sm": [
                            "JetBrains Mono"
                        ],
                        "body-sm": [
                            "JetBrains Mono"
                        ],
                        "body-lg": [
                            "JetBrains Mono"
                        ],
                        "label-mono": [
                            "JetBrains Mono"
                        ]
                    },
                    "fontSize": {
                        "display-lg": [
                            "40px",
                            {
                                "lineHeight": "48px",
                                "letterSpacing": "-0.02em",
                                "fontWeight": "700"
                            }
                        ],
                        "headline-md": [
                            "24px",
                            {
                                "lineHeight": "32px",
                                "fontWeight": "600"
                            }
                        ],
                        "metric-huge": [
                            "48px",
                            {
                                "lineHeight": "48px",
                                "fontWeight": "300"
                            }
                        ],
                        "label-caps": [
                            "12px",
                            {
                                "lineHeight": "16px",
                                "letterSpacing": "0.1em",
                                "fontWeight": "700"
                            }
                        ],
                        "headline-sm": [
                            "20px",
                            {
                                "lineHeight": "28px",
                                "fontWeight": "600"
                            }
                        ],
                        "body-sm": [
                            "14px",
                            {
                                "lineHeight": "20px",
                                "fontWeight": "400"
                            }
                        ],
                        "body-lg": [
                            "16px",
                            {
                                "lineHeight": "24px",
                                "fontWeight": "400"
                            }
                        ],
                        "label-mono": [
                            "12px",
                            {
                                "lineHeight": "16px",
                                "fontWeight": "500"
                            }
                        ]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #0A0A0A;
            /* Deepest black for Terminal Brutalism */
        }

        /* Custom scrollbar for webkit */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0A0A0A;
            border-left: 1px solid #262626;
        }

        ::-webkit-scrollbar-thumb {
            background: #262626;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #444748;
        }

        .task-row:hover {
            border-color: #ffffff;
            /* Glow effect on hover */
        }

        .task-row:hover .task-status-box {
            border-color: #ffffff;
        }

        .task-row.status-done .task-title {
            text-decoration: line-through;
            color: #808080;
        }
    </style>
</head>

<body class="text-on-background font-body-sm min-h-screen flex antialiased">
    <!-- TopAppBar (Mobile Only - Suppressed on Desktop) -->
    <div
        class="md:hidden fixed top-0 w-full z-50 bg-background border-b border-border-subtle flex justify-between items-center px-gutter h-16">
        <div class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">TASKMASTER_</div>
        <div class="flex items-center gap-4">
            <span
                class="material-symbols-outlined text-primary cursor-pointer hover:text-primary transition-colors duration-150">menu</span>
        </div>
    </div>
    <x-sidebar id="sidebar"
        class="fixed left-0 top-0 h-screen w-sidebar-width bg-surface border-r border-border-subtle flex flex-col z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
    </x-sidebar>
    <!-- Main Content Canvas -->
    <main class="flex-1 md:ml-60 pt-16 md:pt-0 min-h-screen flex flex-col">
        <!-- Top App Bar equivalent for Web Content Area -->
        <header
            class="hidden md:flex justify-between items-center px-container-padding h-20 border-b border-border-subtle w-full bg-background sticky top-0 z-30">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div>
                        <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">Today's Tasks</h1>
                        <p class="font-body-sm text-body-sm text-text-secondary" id="current-date-display"></p>
                    </div>
                </div>
                <div class="hidden lg:flex items-center gap-2 text-text-secondary">
                    <span class="font-label-mono text-label-mono">LIVE</span>
                    <span class="w-2 h-2 rounded-full bg-status-green"></span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="border border-border-subtle px-4 py-2">
                    <div class="font-label-mono text-label-mono text-text-secondary">TOTAL</div>
                    <div class="font-headline-sm text-headline-sm text-text-primary" id="summaryTotalCount">
                        {{ $todayTasks->count() + $completedTodayTasks->count() }}
                    </div>
                </div>
                <div class="border border-border-subtle px-4 py-2">
                    <div class="font-label-mono text-label-mono text-text-secondary">DONE</div>
                    <div class="font-headline-sm text-headline-sm text-status-green" id="summaryDoneCount">
                        {{ $completedTodayTasks->count() }}
                    </div>
                </div>
            </div>
        </header>
        <!-- Canvas Content -->
        <div class="p-container-padding flex-1 flex flex-col gap-6 max-w-6xl mx-auto w-full">
            <!-- Page Header -->
            <!-- Task Lists -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 border border-border-subtle bg-background">
                <section class="bg-background flex flex-col min-h-125">
                    <div
                        class="p-4 border-b border-border-subtle bg-surface-container-lowest flex justify-between items-center">
                        <h3 class="font-headline-sm text-headline-sm text-text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined text-status-orange text-lg">bolt</span>
                            TODAY
                        </h3>
                        <span class="font-label-mono text-label-mono text-text-secondary" id="todayTasksCount">
                            {{ $todayTasks->count() }} Tasks
                        </span>
                    </div>
                    <div class="flex-1 flex flex-col gap-3 bg-background overflow-auto max-h-[60vh] p-2"
                        id="todayTasksList">
                        @forelse ($todayTasks as $task)
                            <x-today-task-card :task="$task" />
                        @empty
                            <div class="bg-background flex-1 p-6 flex items-center justify-center border-t border-border-subtle"
                                id="todayEmpty">
                                <div class="flex flex-col items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-text-secondary text-3xl">check_circle</span>
                                    <p class="font-label-mono text-label-mono text-text-secondary">NO_TASKS_TODAY</p>
                                </div>
                            </div>
                        @endforelse
                        <div class="bg-background p-4 border-t border-border-subtle">
                            <div
                                class="border border-border-subtle bg-surface p-4 flex items-center gap-4 focus-within:border-primary transition-colors">
                                <span class="font-label-mono text-label-mono text-text-secondary">&gt;_</span>
                                <input
                                    class="bg-transparent border-none outline-none flex-1 font-body-sm text-body-sm text-primary placeholder-text-secondary focus:ring-0"
                                    id="quickTaskInput" placeholder="Quick add task..." type="text" />
                                <button
                                    class="font-label-mono text-label-mono text-primary hover:bg-surface-container-high px-3 py-1 border border-transparent hover:border-border-subtle transition-all"
                                    id="quickTaskAdd" type="button">
                                    ADD
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="bg-background flex flex-col min-h-125">
                    <div
                        class="p-4 border-b border-border-subtle bg-surface-container-lowest flex justify-between items-center">
                        <h3 class="font-headline-sm text-headline-sm text-text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined text-status-green text-lg">check_circle</span>
                            COMPLETED TODAY
                        </h3>
                        <span class="font-label-mono text-label-mono text-text-secondary" id="completedTodayTasksCount">
                            {{ $completedTodayTasks->count() }} Tasks
                        </span>
                    </div>
                    <div class="flex-1 flex flex-col gap-3 bg-background overflow-auto max-h-[60vh] p-2"
                        id="completedTodayTasksList">
                        @forelse ($completedTodayTasks as $task)
                            <x-today-task-card :task="$task" />
                        @empty
                            <div class="bg-background flex-1 p-6 flex items-center justify-center border-t border-border-subtle"
                                id="completedTodayEmpty">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="material-symbols-outlined text-text-secondary text-3xl">task_alt</span>
                                    <p class="font-label-mono text-label-mono text-text-secondary">NO_COMPLETED_TASKS
                                    </p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </main>
    <x-task-details-drawer />
    <script>
        // Simple script to format and inject current date in a technical format
        document.addEventListener('DOMContentLoaded', () => {
            const dateDisplay = document.getElementById('current-date-display');
            if (dateDisplay) {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const days = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
                const dayName = days[now.getDay()];

                dateDisplay.textContent = `${year}.${month}.${day}_${dayName}`;
            }
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        const todayTasksList = document.getElementById('todayTasksList');
        const completedTodayTasksList = document.getElementById('completedTodayTasksList');
        const todayTasksCount = document.getElementById('todayTasksCount');
        const completedTodayTasksCount = document.getElementById('completedTodayTasksCount');
        const completedTodayEmpty = document.getElementById('completedTodayEmpty');
        const todayEmpty = document.getElementById('todayEmpty');
        const quickTaskInput = document.getElementById('quickTaskInput');
        const quickTaskAdd = document.getElementById('quickTaskAdd');
        const summaryTotalCount = document.getElementById('summaryTotalCount');
        const summaryDoneCount = document.getElementById('summaryDoneCount');

        const updateCount = (element, nextValue) => {
            if (!element) {
                return;
            }
            element.textContent = `${nextValue} Tasks`;
        };

        const parseCount = (element) => {
            if (!element) {
                return 0;
            }
            const value = parseInt(element.textContent || '0', 10);
            return Number.isNaN(value) ? 0 : value;
        };

        const syncSummaryCounts = () => {
            if (!summaryDoneCount || !summaryTotalCount) {
                return;
            }

            const todayCount = parseCount(todayTasksCount);
            const completedCount = parseCount(completedTodayTasksCount);

            summaryDoneCount.textContent = `${completedCount}`;
            summaryTotalCount.textContent = `${todayCount + completedCount}`;
        };

        const ensureCompletedEmptyState = (count) => {
            if (!completedTodayTasksList) {
                return;
            }
            if (count > 0) {
                if (completedTodayEmpty) {
                    completedTodayEmpty.classList.add('hidden');
                }
                return;
            }
            if (completedTodayEmpty) {
                completedTodayEmpty.classList.remove('hidden');
            }
        };

        const ensureTodayEmptyState = (count) => {
            if (!todayTasksList) {
                return;
            }
            if (count > 0) {
                if (todayEmpty) {
                    todayEmpty.classList.add('hidden');
                }
                return;
            }
            if (todayEmpty) {
                todayEmpty.classList.remove('hidden');
            }
        };

        const toggleTaskStyles = (card, isCompleted) => {
            if (!card) {
                return;
            }
            card.classList.toggle('status-done', isCompleted);
            card.style.opacity = isCompleted ? '0.5' : '1';

            const checkbox = card.querySelector('[data-complete-task="true"]');
            if (checkbox) {
                checkbox.dataset.completed = isCompleted ? 'true' : 'false';
                checkbox.classList.toggle('border-status-green', isCompleted);
                checkbox.classList.toggle('border-border-subtle', !isCompleted);
                const icon = checkbox.querySelector('span');
                if (icon) {
                    icon.classList.toggle('opacity-100', isCompleted);
                    icon.classList.toggle('opacity-0', !isCompleted);
                }
            }

            const priorityChip = card.querySelector('[data-priority-chip="true"]');
            if (priorityChip) {
                const defaultClass = priorityChip.dataset.priorityClass || '';
                const completedClass = priorityChip.dataset.priorityCompletedClass || '';
                defaultClass.split(' ').filter(Boolean).forEach((cls) => priorityChip.classList.remove(cls));
                completedClass.split(' ').filter(Boolean).forEach((cls) => priorityChip.classList.remove(cls));
                (isCompleted ? completedClass : defaultClass)
                .split(' ')
                    .filter(Boolean)
                    .forEach((cls) => priorityChip.classList.add(cls));
            }

            const timeElement = card.querySelector('[data-task-time="true"]');
            if (timeElement) {
                const defaultClass = timeElement.dataset.timeClass || '';
                const completedClass = timeElement.dataset.timeCompletedClass || '';
                defaultClass.split(' ').filter(Boolean).forEach((cls) => timeElement.classList.remove(cls));
                completedClass.split(' ').filter(Boolean).forEach((cls) => timeElement.classList.remove(cls));
                (isCompleted ? completedClass : defaultClass)
                .split(' ')
                    .filter(Boolean)
                    .forEach((cls) => timeElement.classList.add(cls));
            }
        };

        document.querySelectorAll('[data-complete-task="true"]').forEach((btn) => {
            btn.addEventListener('click', async (event) => {
                event.stopPropagation();
                const isCompleted = btn.dataset.completed === 'true';

                const taskId = btn.dataset.taskId;
                if (!taskId) {
                    return;
                }

                try {
                    const response = await fetch(`/task/${taskId}`, {
                        method: 'PATCH',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                        },
                        body: JSON.stringify({
                            status: isCompleted ? 'pending' : 'completed'
                        }),
                    });

                    if (!response.ok) {
                        return;
                    }

                    const card = btn.closest('[data-task-card="true"]');
                    if (!card) {
                        return;
                    }

                    if (isCompleted) {
                        toggleTaskStyles(card, false);
                        const existing = todayTasksList?.querySelector(
                            `[data-task-card="true"][data-task-id="${taskId}"]`
                        );
                        if (!existing && todayTasksList) {
                            todayTasksList.prepend(card);
                            const todayCount = parseCount(todayTasksCount) + 1;
                            const completedCount = Math.max(0, parseCount(completedTodayTasksCount) -
                                1);
                            updateCount(todayTasksCount, todayCount);
                            updateCount(completedTodayTasksCount, completedCount);
                            syncSummaryCounts();
                            ensureTodayEmptyState(todayCount);
                            ensureCompletedEmptyState(completedCount);
                        }
                    } else {
                        toggleTaskStyles(card, true);
                        const existing = completedTodayTasksList?.querySelector(
                            `[data-task-card="true"][data-task-id="${taskId}"]`
                        );
                        if (!existing && completedTodayTasksList) {
                            completedTodayTasksList.prepend(card);
                            const todayCount = Math.max(0, parseCount(todayTasksCount) - 1);
                            const completedCount = parseCount(completedTodayTasksCount) + 1;
                            updateCount(todayTasksCount, todayCount);
                            updateCount(completedTodayTasksCount, completedCount);
                            syncSummaryCounts();
                            ensureTodayEmptyState(todayCount);
                            ensureCompletedEmptyState(completedCount);
                        }
                    }
                } catch (error) {
                    return;
                }
            });
        });

        const submitQuickTask = async () => {
            if (!quickTaskInput) {
                return;
            }
            const title = quickTaskInput.value.trim();
            if (!title) {
                return;
            }

            const now = new Date();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const today = `${now.getFullYear()}-${month}-${day}`;

            const formData = new FormData();
            formData.append('title', title);
            formData.append('priority', 'MED');
            formData.append('due_date', today);
            formData.append('due_time', '00:00');

            try {
                const response = await fetch("{{ route('task.store') }}", {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    return;
                }

                quickTaskInput.value = '';
                window.location.reload();
            } catch (error) {
                return;
            }
        };

        if (quickTaskAdd) {
            quickTaskAdd.addEventListener('click', submitQuickTask);
        }

        if (quickTaskInput) {
            quickTaskInput.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    submitQuickTask();
                }
            });
        }

        syncSummaryCounts();
    </script>
</body>

</html>
