<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Taskmaster Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        body {
            font-family: 'JetBrains Mono', monospace;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .task-row.status-done .task-title {
            text-decoration: line-through;
            color: #808080;
        }

        .task-row.status-done .task-status-box {
            border-color: #32D74B;
        }
    </style>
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
</head>

<body
    class="bg-background text-on-background font-body-sm min-h-screen flex selection:bg-primary selection:text-background">
    <!-- SideNavBar (from JSON) -->
    <x-sidebar id="sidebar"
        class="hidden md:flex flex-col h-screen fixed left-0 top-0 bg-surface border-r border-border-subtle z-40"></x-sidebar>
    <!-- Main Canvas -->
    <main class="flex-1 md:ml-sidebar-width min-h-screen flex flex-col">
        <!-- TopAppBar (Mobile Fallback / Context) -->
        <header
            class="h-16 border-b border-border-subtle flex justify-between items-center px-gutter w-full bg-background dark:bg-background md:hidden">
            <span class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">TASKMASTER_</span>
            <button class="material-symbols-outlined text-primary">menu</button>
        </header>
        <!-- Dashboard Content -->
        <div class="p-container-padding flex-1">
            <!-- Header Area -->
            <div class="mb-12 border-b border-border-subtle pb-6 flex justify-between items-end">
                <div>
                    <h1 class="font-display-lg text-display-lg text-text-primary tracking-tight">DASHBOARD</h1>
                    <p class="font-label-mono text-label-mono text-text-secondary mt-2">SYSTEM_STATUS: <span
                            class="text-status-green">ONLINE</span></p>
                </div>
                <div class="hidden md:flex gap-4">
                    <div class="border border-border-subtle px-4 py-2 flex flex-col items-end">
                        <span class="font-label-mono text-label-mono text-text-secondary">ACTIVE_TASKS_THIS_WEEK</span>
                        <span class="font-headline-sm text-headline-sm text-text-primary">{{ $activeWeekTasks }}</span>
                    </div>
                    <div class="border border-border-subtle px-4 py-2 flex flex-col items-end">
                        <span class="font-label-mono text-label-mono text-text-secondary">COMPLETION_RATE</span>
                        <span class="font-headline-sm text-headline-sm text-text-primary">92%</span>
                    </div>
                </div>
            </div>
            <!-- No dashboard widgets -->
        </div>
    </main>
</body>

</html>
