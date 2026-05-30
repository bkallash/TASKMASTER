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
                <button
                    class="bg-primary text-background font-label-mono text-label-mono px-6 py-2 border border-primary hover:bg-transparent hover:text-primary transition-colors whitespace-nowrap">
                    CREATE _
                </button>
            </div>
        </div>
        <!-- Projects Grid -->
        <div class="p-gutter md:p-container-padding">
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-card-gap bg-border-subtle border border-border-subtle">
                <!-- Card 1 -->
                <div class="bg-[#121212] p-6 flex flex-col h-64 project-card transition-colors duration-150 group"
                    style="--accent-color: #FF453A;">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <span class="text-status-red text-xs leading-none">■</span>
                            <h2
                                class="font-headline-sm text-headline-sm text-primary group-hover:text-status-red transition-colors">
                                Core API v2</h2>
                        </div>
                        <span class="material-symbols-outlined text-text-secondary text-sm">more_horiz</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-text-secondary flex-1">
                        Refactoring legacy monolithic endpoints into microservices. Phase 1 deployment imminent.
                    </p>
                    <div class="mt-auto">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">BACKEND</span>
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">AWS</span>
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">NODE</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                            <span class="font-label-mono text-label-mono text-text-secondary uppercase">Tasks</span>
                            <span class="font-metric-huge text-metric-huge text-primary leading-none">24</span>
                        </div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="bg-[#121212] p-6 flex flex-col h-64 project-card transition-colors duration-150 group"
                    style="--accent-color: #0A84FF;">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <span class="text-status-blue text-xs leading-none">■</span>
                            <h2
                                class="font-headline-sm text-headline-sm text-primary group-hover:text-status-blue transition-colors">
                                Frontend Migration</h2>
                        </div>
                        <span class="material-symbols-outlined text-text-secondary text-sm">more_horiz</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-text-secondary flex-1">
                        Migrating dashboard views from Vue 2 to React 18. Integrating new routing logic.
                    </p>
                    <div class="mt-auto">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">REACT</span>
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">TYPESCRIPT</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                            <span class="font-label-mono text-label-mono text-text-secondary uppercase">Tasks</span>
                            <span class="font-metric-huge text-metric-huge text-primary leading-none">18</span>
                        </div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="bg-[#121212] p-6 flex flex-col h-64 project-card transition-colors duration-150 group"
                    style="--accent-color: #32D74B;">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <span class="text-status-green text-xs leading-none">■</span>
                            <h2
                                class="font-headline-sm text-headline-sm text-primary group-hover:text-status-green transition-colors">
                                Design System UI</h2>
                        </div>
                        <span class="material-symbols-outlined text-text-secondary text-sm">more_horiz</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-text-secondary flex-1">
                        Implementing Terminal Brutalism specs across all shared components.
                    </p>
                    <div class="mt-auto">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">FIGMA</span>
                            <span
                                class="border border-border-subtle px-2 py-1 font-label-mono text-[10px] text-text-secondary">TAILWIND</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                            <span class="font-label-mono text-label-mono text-text-secondary uppercase">Tasks</span>
                            <span class="font-metric-huge text-metric-huge text-primary leading-none">05</span>
                        </div>
                    </div>
                </div>
                <!-- Empty State / New Project CTA Card -->
                <div
                    class="bg-[#121212] p-6 flex flex-col items-center justify-center h-64 project-card border border-dashed border-border-subtle hover:border-primary transition-colors duration-150 cursor-pointer">
                    <span class="material-symbols-outlined text-text-secondary text-4xl mb-4">add</span>
                    <span class="font-label-mono text-label-mono text-text-secondary">INITIALIZE_NEW_PROJECT</span>
                </div>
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
    </script>
</body>

</html>
