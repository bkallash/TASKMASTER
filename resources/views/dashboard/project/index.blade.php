<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>TASKMASTER_ Projects Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&amp;display=swap"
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
                        "text-secondary": "#808080",
                        "status-red": "#FF453A",
                        "on-primary-container": "#636565",
                        "on-secondary-fixed": "#1c1b1b",
                        "outline-variant": "#444748",
                        "secondary-container": "#4a4949",
                        "on-secondary": "#313030",
                        "status-orange": "#FF9F0A",
                        "status-green": "#32D74B",
                        "surface-container-lowest": "#0e0e0e",
                        "on-primary-fixed-variant": "#454747",
                        "background": "#131313",
                        "surface-tint": "#c6c6c7",
                        "on-tertiary-container": "#636565",
                        "primary": "#ffffff",
                        "status-blue": "#0A84FF",
                        "on-primary": "#2f3131",
                        "secondary-fixed-dim": "#c8c6c5",
                        "inverse-surface": "#e5e2e1",
                        "surface-container": "#201f1f",
                        "on-background": "#e5e2e1",
                        "status-purple": "#BF5AF2",
                        "surface-bright": "#3a3939",
                        "secondary-fixed": "#e5e2e1",
                        "inverse-on-surface": "#313030",
                        "on-error": "#690005",
                        "outline": "#8e9192",
                        "secondary": "#c8c6c5",
                        "error-container": "#93000a",
                        "surface": "#131313",
                        "primary-fixed-dim": "#c6c6c7",
                        "on-surface": "#e5e2e1",
                        "on-surface-variant": "#c4c7c8",
                        "tertiary-fixed-dim": "#c6c6c7",
                        "error": "#ffb4ab",
                        "primary-container": "#e2e2e2",
                        "surface-container-high": "#2a2a2a",
                        "tertiary-fixed": "#e2e2e2",
                        "on-error-container": "#ffdad6",
                        "surface-container-low": "#1c1b1b",
                        "tertiary-container": "#e2e2e2",
                        "on-secondary-container": "#bab8b7",
                        "surface-container-highest": "#353534",
                        "on-tertiary": "#2f3131",
                        "text-primary": "#FFFFFF",
                        "primary-fixed": "#e2e2e2",
                        "tertiary": "#ffffff",
                        "border-subtle": "#262626",
                        "on-tertiary-fixed": "#1a1c1c",
                        "surface-variant": "#353534",
                        "surface-dim": "#131313",
                        "inverse-primary": "#5d5f5f",
                        "on-secondary-fixed-variant": "#474646",
                        "on-primary-fixed": "#1a1c1c",
                        "on-tertiary-fixed-variant": "#454747"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "16px",
                        "card-gap": "1px",
                        "container-padding": "24px",
                        "unit": "4px",
                        "sidebar-width": "240px"
                    },
                    "fontFamily": {
                        "display-lg": [
                            "JetBrains Mono"
                        ],
                        "label-mono": [
                            "JetBrains Mono"
                        ],
                        "label-caps": [
                            "JetBrains Mono"
                        ],
                        "headline-sm": [
                            "JetBrains Mono"
                        ],
                        "headline-md": [
                            "JetBrains Mono"
                        ],
                        "body-sm": [
                            "JetBrains Mono"
                        ],
                        "body-lg": [
                            "JetBrains Mono"
                        ],
                        "metric-huge": [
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
                        "label-mono": [
                            "12px",
                            {
                                "lineHeight": "16px",
                                "fontWeight": "500"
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
                        "headline-md": [
                            "24px",
                            {
                                "lineHeight": "32px",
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
                        "metric-huge": [
                            "48px",
                            {
                                "lineHeight": "48px",
                                "fontWeight": "300"
                            }
                        ]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #0A0A0A;
            color: #FFFFFF;
        }

        .grid-bg {
            background-size: 24px 24px;
            background-image: linear-gradient(to right, #262626 1px, transparent 1px),
                linear-gradient(to bottom, #262626 1px, transparent 1px);
            background-position: top left;
        }

        .project-card:hover {
            border-color: var(--accent-color);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #0A0A0A;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #262626;
            border-radius: 4px;
        }
    </style>
</head>

<body class="font-body-lg text-body-lg text-primary bg-[#0A0A0A] overflow-hidden flex h-screen w-full">
    <!-- Mobile Header (Visible only on md<) -->
    <header
        class="md:hidden fixed top-0 w-full z-50 flex justify-between items-center px-gutter h-16 border-b border-border-subtle bg-surface">
        <div class="font-display-lg text-display-lg text-primary">TASKMASTER_</div>
        <button class="text-primary p-2" id="mobile-menu-btn">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>
    <!-- SideNavBar -->
    <x-sidebar id="sidebar"
        class="fixed md:static left-0 top-0 h-screen w-sidebar-width bg-surface dark:bg-surface flex flex-col border-r border-border-subtle z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
    </x-sidebar>
    <!-- Main Content Canvas -->
    <main class="flex-1 h-screen overflow-y-auto custom-scrollbar pt-16 md:pt-0 bg-[#0A0A0A] grid-bg">
        <!-- Top Control Bar -->
        <div
            class="sticky top-0 z-30 bg-[#0A0A0A]/90 backdrop-blur-sm border-b border-border-subtle px-gutter md:px-container-padding py-4 flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
            <div>
                <h1 class="font-headline-md text-headline-md text-primary">PROJECTS</h1>
                <p class="font-label-mono text-label-mono text-text-secondary mt-1">ACTIVE: 3 | ARCHIVED: 12</p>
            </div>
            <div class="flex w-full md:w-auto gap-4 items-center">
                <div class="relative w-full md:w-64">
                    <input
                        class="w-full bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono px-4 py-2 focus:outline-none focus:border-primary focus:ring-0 placeholder:text-text-secondary"
                        placeholder="+ New project..." type="text" />
                </div>
                <button id="open-create-modal"
                    class="bg-primary text-background font-label-mono text-label-mono px-6 py-2 border border-primary hover:bg-transparent hover:text-primary transition-colors whitespace-nowrap">
                    CREATE _
                </button>
            </div>
        </div>
        <!-- Projects Grid -->
        <div class="p-gutter md:p-container-padding">
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-card-gap bg-transparent border border-border-subtle">
                @php
                    $colorMap = [
                        'red' => ['color' => '#FF453A', 'name' => 'status-red'],
                        'orange' => ['color' => '#FF9F0A', 'name' => 'status-orange'],
                        'yellow' => ['color' => '#FFD60A', 'name' => 'yellow-400'],
                        'green' => ['color' => '#32D74B', 'name' => 'status-green'],
                        'cyan' => ['color' => '#22D3EE', 'name' => 'cyan-400'],
                        'blue' => ['color' => '#0A84FF', 'name' => 'status-blue'],
                        'indigo' => ['color' => '#6366F1', 'name' => 'indigo-500'],
                        'purple' => ['color' => '#BF5AF2', 'name' => 'status-purple'],
                    ];
                @endphp

                @forelse($projects as $project)
                    @php
                        $color = $colorMap[$project->color] ?? $colorMap['red'];
                        $taskCount = $project->tasks ? $project->tasks->count() : 0;
                    @endphp
                    <div class="bg-background border border-border-subtle p-6 flex flex-col h-64 project-card transition-colors duration-150 group cursor-pointer hover:bg-surface-container relative"
                        style="--accent-color: {{ $color['color'] }};" data-project-id="{{ $project->id }}">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-3">
                                <span class="text-xs leading-none" style="color: {{ $color['color'] }};">■</span>
                                <h2 class="font-headline-sm text-headline-sm text-primary group-hover:opacity-80 transition-opacity truncate"
                                    style="color: inherit;" title="{{ $project->title }}">
                                    {{ $project->title }}</h2>
                            </div>
                            <button
                                class="project-delete-btn-main text-text-secondary hover:text-status-red transition-all p-1 relative z-10"
                                type="button" data-project-id="{{ $project->id }}" onclick="event.stopPropagation()">
                                <span class="material-symbols-outlined text-sm">delete</span>
                            </button>
                        </div>
                        <p class="font-body-sm text-body-sm text-text-secondary flex-1 line-clamp-3">
                            {{ $project->description ?: 'No description' }}
                        </p>
                        <div class="mt-auto">
                            <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                                <span class="font-label-mono text-label-mono text-text-secondary uppercase">Tasks</span>
                                <span
                                    class="font-metric-huge text-metric-huge text-primary leading-none">{{ str_pad($taskCount, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>


                    </div>
                @empty
                    <!-- Empty State Message -->
                    <div
                        class="col-span-full bg-surface-container-lowest border border-border-subtle p-16 sm:p-20 flex flex-col items-center justify-center min-h-96 relative overflow-hidden">
                        <!-- Ambient background gradient -->
                        <div
                            class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(10,132,255,0.08),transparent_40%),radial-gradient(circle_at_bottom_left,rgba(191,90,242,0.06),transparent_40%)] pointer-events-none">
                        </div>

                        <!-- Content -->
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
    </main>
    <script>
        // Mobile Sidebar Toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');

        if (mobileBtn && sidebar) {
            mobileBtn.addEventListener('click', () => {
                const isClosed = sidebar.classList.contains('-translate-x-full');
                if (isClosed) {
                    sidebar.classList.remove('-translate-x-full');
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        }

        // Project Delete Confirmation Handler
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const confirmingButtons = new Set();

        document.querySelectorAll('.project-delete-btn-main').forEach(btn => {
            btn.addEventListener('click', async (event) => {
                event.stopPropagation();
                const projectId = btn.dataset.projectId;

                // First click - show confirmation state
                if (!confirmingButtons.has(projectId)) {
                    confirmingButtons.add(projectId);
                    btn.classList.add('scale-125', 'text-status-red');
                    btn.classList.remove('text-text-secondary');

                    // Reset after 3 seconds if not confirmed
                    setTimeout(() => {
                        if (confirmingButtons.has(projectId)) {
                            confirmingButtons.delete(projectId);
                            btn.classList.remove('scale-125', 'text-status-red');
                            btn.classList.add('text-text-secondary');
                        }
                    }, 3000);
                    return;
                }

                // Second click - delete
                confirmingButtons.delete(projectId);
                btn.classList.remove('scale-125', 'text-status-red');
                btn.classList.add('text-text-secondary');

                try {
                    const response = await fetch(`/projects/${projectId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });

                    if (!response.ok) {
                        alert('Unable to delete project.');
                        return;
                    }

                    window.location.reload();
                } catch (error) {
                    alert('Network error while deleting project.');
                }
            });
        });

        // Cancel confirmation when clicking outside
        document.addEventListener('click', () => {
            confirmingButtons.forEach(projectId => {
                const btn = document.querySelector(
                    `.project-delete-btn-main[data-project-id="${projectId}"]`);
                if (btn) {
                    confirmingButtons.delete(projectId);
                    btn.classList.remove('scale-125', 'text-status-red');
                    btn.classList.add('text-text-secondary');
                }
            });
            confirmingButtons.clear();
        });
    </script>
    @include('dashboard.project._create_modal')
</body>

</html>
