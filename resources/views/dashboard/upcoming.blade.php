<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskMaster - Upcoming Schedule</title>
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
                    colors: {
                        'on-secondary-fixed-variant': '#474646',
                        outline: '#8e9192',
                        'on-background': '#e5e2e1',
                        surface: '#131313',
                        'on-tertiary-fixed-variant': '#454747',
                        'inverse-surface': '#e5e2e1',
                        'status-purple': '#BF5AF2',
                        'on-error-container': '#ffdad6',
                        'on-surface': '#e5e2e1',
                        'surface-container-high': '#2a2a2a',
                        'surface-variant': '#353534',
                        'status-green': '#32D74B',
                        'surface-tint': '#c6c6c7',
                        primary: '#ffffff',
                        'primary-fixed': '#e2e2e2',
                        error: '#ffb4ab',
                        'on-secondary-fixed': '#1c1b1b',
                        'on-tertiary': '#2f3131',
                        'secondary-fixed': '#e5e2e1',
                        'on-primary': '#2f3131',
                        'tertiary-fixed-dim': '#c6c6c7',
                        'on-primary-container': '#636565',
                        'inverse-primary': '#5d5f5f',
                        tertiary: '#ffffff',
                        'tertiary-container': '#e2e2e2',
                        'primary-container': '#e2e2e2',
                        'on-primary-fixed-variant': '#454747',
                        'secondary-container': '#4a4949',
                        'on-tertiary-container': '#636565',
                        'error-container': '#93000a',
                        'on-error': '#690005',
                        'surface-container-highest': '#353534',
                        'status-red': '#FF453A',
                        'tertiary-fixed': '#e2e2e2',
                        background: '#131313',
                        'secondary-fixed-dim': '#c8c6c5',
                        'text-primary': '#FFFFFF',
                        'inverse-on-surface': '#313030',
                        'on-secondary-container': '#bab8b7',
                        'on-primary-fixed': '#1a1c1c',
                        'outline-variant': '#444748',
                        'on-surface-variant': '#c4c7c8',
                        'surface-container': '#201f1f',
                        'text-secondary': '#808080',
                        'surface-container-lowest': '#0e0e0e',
                        'status-blue': '#0A84FF',
                        'primary-fixed-dim': '#c6c6c7',
                        'surface-container-low': '#1c1b1b',
                        secondary: '#c8c6c5',
                        'border-subtle': '#262626',
                        'status-orange': '#FF9F0A',
                        'on-tertiary-fixed': '#1a1c1c',
                        'on-secondary': '#313030',
                        'surface-bright': '#3a3939',
                        'surface-dim': '#131313',
                    },
                    borderRadius: {
                        DEFAULT: '0.25rem',
                        lg: '0.5rem',
                        xl: '0.75rem',
                        full: '9999px',
                    },
                    spacing: {
                        gutter: '16px',
                        unit: '4px',
                        'sidebar-width': '240px',
                        'card-gap': '1px',
                        'container-padding': '24px',
                    },
                    fontFamily: {
                        'display-lg': ['JetBrains Mono'],
                        'headline-md': ['JetBrains Mono'],
                        'metric-huge': ['JetBrains Mono'],
                        'label-caps': ['JetBrains Mono'],
                        'headline-sm': ['JetBrains Mono'],
                        'body-sm': ['JetBrains Mono'],
                        'body-lg': ['JetBrains Mono'],
                        'label-mono': ['JetBrains Mono'],
                    },
                    fontSize: {
                        'display-lg': ['40px', {
                            lineHeight: '48px',
                            letterSpacing: '-0.02em',
                            fontWeight: '700',
                        }],
                        'headline-md': ['24px', {
                            lineHeight: '32px',
                            fontWeight: '600',
                        }],
                        'metric-huge': ['48px', {
                            lineHeight: '48px',
                            fontWeight: '300',
                        }],
                        'label-caps': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.1em',
                            fontWeight: '700',
                        }],
                        'headline-sm': ['20px', {
                            lineHeight: '28px',
                            fontWeight: '600',
                        }],
                        'body-sm': ['14px', {
                            lineHeight: '20px',
                            fontWeight: '400',
                        }],
                        'body-lg': ['16px', {
                            lineHeight: '24px',
                            fontWeight: '400',
                        }],
                        'label-mono': ['12px', {
                            lineHeight: '16px',
                            fontWeight: '500',
                        }],
                    },
                },
            },
        };
    </script>
    <style>
        body {
            background-color: #0A0A0A;
        }

        .grid-bg {
            background-image:
                linear-gradient(to right, rgba(38, 38, 38, 0.5) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(38, 38, 38, 0.5) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        ::-webkit-scrollbar {
            width: 8px;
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
    </style>
</head>

<body
    class="text-text-primary font-body-sm antialiased h-screen flex overflow-hidden selection:bg-primary selection:text-background grid-bg">
    <header
        class="md:hidden flex justify-between items-center px-gutter w-full h-16 bg-background border-b border-border-subtle fixed top-0 z-50">
        <div class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">
            TASKMASTER_
        </div>
        <button class="text-text-secondary hover:text-primary transition-colors duration-150" id="mobile-menu-btn">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>
    <x-sidebar id="sidebar"
        class="fixed left-0 top-0 h-screen w-sidebar-width bg-surface border-r border-border-subtle flex flex-col z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
    </x-sidebar>
    <main class="flex-1 md:ml-60 pt-16 md:pt-0 h-full overflow-y-auto relative">
        <header
            class="hidden md:flex justify-between items-center px-container-padding w-full h-16 bg-background border-b border-border-subtle sticky top-0 z-30">
            <div class="flex items-center gap-6">
                <span class="font-headline-md text-headline-md text-primary">UPCOMING_SCHEDULE</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative group">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-text-secondary group-focus-within:text-primary text-[16px]">search</span>
                    <input
                        class="bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono pl-9 pr-4 py-1 focus:outline-none focus:border-primary transition-colors w-48 placeholder-text-secondary"
                        placeholder="SEARCH _" type="text" />
                </div>
                <button
                    class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors">SYNC</button>
            </div>
        </header>
        <div class="md:hidden px-gutter py-4 border-b border-border-subtle bg-background">
            <h1 class="font-headline-md text-headline-md text-primary">UPCOMING_SCHEDULE</h1>
        </div>

        <div class="p-gutter md:p-container-padding max-w-5xl mx-auto space-y-10 pb-24">
            <section
                class="border border-border-subtle bg-surface-container-lowest p-5 sm:p-6 relative overflow-hidden">
                <div
                    class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(10,132,255,0.12),transparent_35%),radial-gradient(circle_at_bottom_left,rgba(191,90,242,0.1),transparent_30%)]">
                </div>
                <div class="relative flex flex-col gap-6">
                    <div class="flex items-center gap-3 text-text-secondary">
                        <span class="material-symbols-outlined text-status-blue text-lg">calendar_month</span>
                        <span class="font-label-mono text-label-mono uppercase tracking-[0.24em]">Tasks after
                            today</span>
                    </div>
                    <div class="flex flex-col gap-3 max-w-2xl">
                        <h2 class="font-display-lg text-display-lg text-primary tracking-tighter">
                            YOUR NEXT TASKS</h2>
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
                            <h2 class="font-headline-sm text-headline-sm text-primary uppercase">{{ $group['label'] }}
                            </h2>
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
    </main>
    <x-task-details-drawer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const sidebar = document.getElementById('sidebar');

            if (mobileMenuBtn && sidebar) {
                mobileMenuBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    const icon = mobileMenuBtn.querySelector('.material-symbols-outlined');
                    if (sidebar.classList.contains('-translate-x-full')) {
                        icon.textContent = 'menu';
                    } else {
                        icon.textContent = 'close';
                    }
                });
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            const toggleTaskStyles = (card, isCompleted) => {
                if (!card) {
                    return;
                }

                card.classList.toggle('status-done', isCompleted);
                card.style.opacity = isCompleted ? '0.6' : '1';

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

                const title = card.querySelector('.task-title');
                if (title) {
                    title.classList.toggle('text-primary', !isCompleted);
                    title.classList.toggle('text-text-secondary', isCompleted);
                    title.classList.toggle('line-through', isCompleted);
                }

                const priorityChip = card.querySelector('[data-priority-chip="true"]');
                if (priorityChip) {
                    const defaultClass = priorityChip.dataset.priorityClass || '';
                    const completedClass = priorityChip.dataset.priorityCompletedClass || '';
                    defaultClass.split(' ').filter(Boolean).forEach((cls) => priorityChip.classList.remove(
                        cls));
                    completedClass.split(' ').filter(Boolean).forEach((cls) => priorityChip.classList.remove(
                        cls));
                    (isCompleted ? completedClass : defaultClass)
                    .split(' ')
                        .filter(Boolean)
                        .forEach((cls) => priorityChip.classList.add(cls));
                }

                card.querySelectorAll('.border-border-subtle, .text-text-secondary').forEach((element) => {
                    if (element.matches('[data-priority-chip="true"]')) {
                        return;
                    }
                    if (isCompleted) {
                        element.classList.add('opacity-50');
                    } else {
                        element.classList.remove('opacity-50');
                    }
                });

                const timeElement = card.querySelector('[data-task-time="true"]');
                if (timeElement) {
                    const defaultClass = timeElement.dataset.timeClass || '';
                    const completedClass = timeElement.dataset.timeCompletedClass || '';
                    defaultClass.split(' ').filter(Boolean).forEach((cls) => timeElement.classList.remove(cls));
                    completedClass.split(' ').filter(Boolean).forEach((cls) => timeElement.classList.remove(
                        cls));
                    (isCompleted ? completedClass : defaultClass)
                    .split(' ')
                        .filter(Boolean)
                        .forEach((cls) => timeElement.classList.add(cls));
                }
            };

            document.querySelectorAll('[data-complete-task="true"]').forEach((btn) => {
                btn.addEventListener('click', async (event) => {
                    event.stopPropagation();
                    const taskId = btn.dataset.taskId;
                    const isCompleted = btn.dataset.completed === 'true';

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
                        toggleTaskStyles(card, !isCompleted);
                    } catch (error) {
                        return;
                    }
                });
            });
        });
    </script>
</body>

</html>
