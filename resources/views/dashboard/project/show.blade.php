<!DOCTYPE html>
<html class="dark" lang="en" style="width: 1280px; height: 1024px; overflow: hidden; position: relative;">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>TASKMASTER_ // CORE_API_V2</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'JetBrains Mono', monospace;
            background-color: #0A0A0A;
            color: #FFFFFF;
            margin: 0;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .grid-outline {
            border: 1px solid #262626;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #121212;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #262626;
        }

        .scanline {
            width: 100%;
            height: 2px;
            background: rgba(255, 255, 255, 0.03);
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
            animation: scan 8s linear infinite;
        }

        @keyframes scan {
            0% {
                top: 0;
            }

            100% {
                top: 100%;
            }
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error-container": "#93000a",
                        "on-tertiary-fixed": "#1a1c1c",
                        "background": "#131313",
                        "on-tertiary-container": "#636565",
                        "surface-variant": "#353534",
                        "primary-container": "#e2e2e2",
                        "secondary-fixed-dim": "#c8c6c5",
                        "surface-container-low": "#1c1b1b",
                        "on-secondary-fixed": "#1c1b1b",
                        "on-error-container": "#ffdad6",
                        "inverse-primary": "#5d5f5f",
                        "surface-container-high": "#2a2a2a",
                        "tertiary-container": "#e2e2e2",
                        "surface-tint": "#c6c6c7",
                        "inverse-surface": "#e5e2e1",
                        "status-orange": "#FF9F0A",
                        "surface-dim": "#131313",
                        "on-primary": "#2f3131",
                        "primary-fixed": "#e2e2e2",
                        "outline-variant": "#444748",
                        "secondary-container": "#4a4949",
                        "secondary-fixed": "#e5e2e1",
                        "on-surface-variant": "#c4c7c8",
                        "status-red": "#FF453A",
                        "primary": "#ffffff",
                        "tertiary-fixed": "#e2e2e2",
                        "on-secondary-fixed-variant": "#474646",
                        "status-blue": "#0A84FF",
                        "on-secondary": "#313030",
                        "status-green": "#32D74B",
                        "on-tertiary-fixed-variant": "#454747",
                        "secondary": "#c8c6c5",
                        "on-primary-fixed-variant": "#454747",
                        "inverse-on-surface": "#313030",
                        "text-secondary": "#808080",
                        "text-primary": "#FFFFFF",
                        "outline": "#8e9192",
                        "tertiary-fixed-dim": "#c6c6c7",
                        "primary-fixed-dim": "#c6c6c7",
                        "surface-container-lowest": "#0e0e0e",
                        "border-subtle": "#262626",
                        "on-surface": "#e5e2e1",
                        "error": "#ffb4ab",
                        "surface": "#131313",
                        "status-purple": "#BF5AF2",
                        "surface-bright": "#3a3939",
                        "on-primary-fixed": "#1a1c1c",
                        "tertiary": "#ffffff",
                        "surface-container-highest": "#353534",
                        "on-secondary-container": "#bab8b7",
                        "on-primary-container": "#636565",
                        "on-error": "#690005",
                        "on-background": "#e5e2e1",
                        "surface-container": "#201f1f",
                        "on-tertiary": "#2f3131"
                    },
                    "borderRadius": {
                        "DEFAULT": "0px",
                        "lg": "0px",
                        "xl": "0px",
                        "full": "9999px"
                    },
                    "spacing": {
                        "unit": "4px",
                        "gutter": "16px",
                        "card-gap": "1px",
                        "sidebar-width": "240px",
                        "container-padding": "20px"
                    },
                    "fontFamily": {
                        "display-lg": ["JetBrains Mono"],
                        "body-lg": ["JetBrains Mono"],
                        "metric-huge": ["JetBrains Mono"],
                        "label-mono": ["JetBrains Mono"],
                        "headline-sm": ["JetBrains Mono"],
                        "body-sm": ["JetBrains Mono"],
                        "label-caps": ["JetBrains Mono"],
                        "headline-md": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "display-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "metric-huge": ["40px", {
                            "lineHeight": "40px",
                            "fontWeight": "300"
                        }],
                        "label-mono": ["11px", {
                            "lineHeight": "14px",
                            "fontWeight": "500"
                        }],
                        "headline-sm": ["18px", {
                            "lineHeight": "24px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["13px", {
                            "lineHeight": "18px",
                            "fontWeight": "400"
                        }],
                        "label-caps": ["11px", {
                            "lineHeight": "14px",
                            "letterSpacing": "0.1em",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }]
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-background text-text-primary selection:bg-primary selection:text-background overflow-hidden">
    <!-- Top Navigation Bar -->
    <header
        class="fixed top-0 left-0 w-full h-14 flex justify-between items-center px-gutter bg-background z-50 border-b border-border-subtle">
        <div class="flex items-center gap-8">
            <span class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">TASKMASTER_</span>
            <nav class="hidden md:flex gap-4">
                <a class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors duration-150"
                    href="#">DOCS</a>
                <a class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors duration-150"
                    href="#">API</a>
                <a class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors duration-150"
                    href="#">SYSTEM</a>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <div class="hidden md:flex bg-surface-container border border-border-subtle px-2 py-1 items-center gap-2">
                <span class="material-symbols-outlined text-text-secondary text-xs">search</span>
                <input
                    class="bg-transparent border-none focus:ring-0 text-label-mono font-label-mono w-40 placeholder:text-text-secondary p-0"
                    placeholder="CMD+K TO SEARCH" type="text">
            </div>
            <button
                class="bg-primary text-background font-label-mono text-label-mono px-3 py-1.5 font-bold hover:opacity-80 transition-opacity">CREATE
                _</button>
            <button
                class="text-primary font-label-mono text-label-mono px-3 py-1.5 border border-border-subtle hover:bg-surface-container-high transition-all">SYNC</button>
        </div>
    </header>
    <!-- Side Navigation -->
    <x-sidebar
        class="fixed left-0 top-14 h-[calc(100vh-56px)] w-sidebar-width flex flex-col bg-surface border-r border-border-subtle z-40"></x-sidebar>
    <!-- Main Content Area -->
    <main
        class="ml-sidebar-width mt-14 h-[calc(100vh-56px)] overflow-y-auto custom-scrollbar bg-background p-container-padding relative">
        <div class="scanline"></div>
        <!-- Project Header Block -->
        <section class="grid grid-cols-12 gap-card-gap bg-border-subtle border border-border-subtle mb-6">
            <div class="col-span-12 md:col-span-9 bg-surface p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-status-blue"></div>
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <span
                        class="font-label-mono text-label-mono bg-surface-container-high px-2 py-0.5 border border-border-subtle">ID:
                        PRJ-002-V2</span>
                </div>
                <h1 class="font-display-lg text-display-lg mb-1">CORE_API_V2</h1>
                <p class="font-body-lg text-body-lg text-text-secondary max-w-3xl">High-throughput microservice
                    architecture for real-time task orchestration and telemetry synchronization.</p>
                <!-- Progress Indicator -->
                <div class="mt-6 max-w-xl">
                    <div class="flex justify-between font-label-mono text-label-mono mb-1.5">
                        <span class="">PROJECT_PROGRESS</span>
                        <span class="">50.0%</span>
                    </div>
                    <div
                        class="w-full h-3 bg-surface-container-lowest border border-border-subtle overflow-hidden relative">
                        <div class="h-full bg-primary" style="width: 50%;"></div>
                        <!-- Pattern overlay -->
                        <div class="absolute inset-0 opacity-20 pointer-events-none"
                            style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, #000 10px, #000 11px);">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Project Quick Stats -->
            <div
                class="col-span-12 md:col-span-3 bg-surface p-6 flex flex-col justify-between border-l border-border-subtle">
                <div class="space-y-4">
                    <div>
                        <p class="font-label-mono text-label-mono text-text-secondary mb-0.5">TASK_COMPLETION</p>
                        <p class="font-metric-huge text-metric-huge text-primary">12/24</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-border-subtle flex gap-2">
                    <button
                        class="flex-1 font-label-mono text-label-mono border border-border-subtle py-1.5 text-xs hover:bg-primary hover:text-background transition-colors uppercase">Logs</button>
                    <button
                        class="flex-1 font-label-mono text-label-mono border border-border-subtle py-1.5 text-xs hover:bg-primary hover:text-background transition-colors uppercase">Config</button>
                </div>
            </div>
        </section>
        <!-- Task Kanban / Grouped List -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Column: TODO (50%) -->
            <div class="flex flex-col gap-4">
                <div class="flex justify-between items-center border-b border-border-subtle pb-2">
                    <h2 class="font-headline-sm text-headline-sm flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-status-orange"></span> TODO <span
                            class="text-text-secondary text-label-mono text-sm">[08]</span>
                    </h2>
                    <span
                        class="material-symbols-outlined text-text-secondary cursor-pointer hover:text-primary">more_horiz</span>
                </div>
                <div class="space-y-3">
                    <!-- Task Card -->
                    <div class="bg-surface-container-low border border-border-subtle p-4 hover:border-status-orange group transition-colors"
                        style="transform: translateY(0px); box-shadow: none;">
                        <div class="flex justify-between mb-2">
                            <span class="font-label-mono text-label-mono text-text-secondary">#API-442</span>
                            <span
                                class="material-symbols-outlined text-text-secondary opacity-0 group-hover:opacity-100 transition-opacity text-sm">drag_indicator</span>
                        </div>
                        <p class="font-body-sm text-body-sm mb-3">IMPLEMENT_WEBSOCKET_AUTH_HANDSHAKE</p>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="text-[9px] font-label-mono border border-border-subtle px-1.5 py-0.5 uppercase">security</span>
                            <span
                                class="text-[9px] font-label-mono border border-border-subtle px-1.5 py-0.5 uppercase">ws</span>
                        </div>
                    </div>
                    <div class="bg-surface-container-low border border-border-subtle p-4 hover:border-status-orange group transition-colors"
                        style="transform: translateY(0px); box-shadow: none;">
                        <div class="flex justify-between mb-2">
                            <span class="font-label-mono text-label-mono text-text-secondary">#API-445</span>
                            <span
                                class="material-symbols-outlined text-text-secondary opacity-0 group-hover:opacity-100 transition-opacity text-sm">drag_indicator</span>
                        </div>
                        <p class="font-body-sm text-body-sm mb-3">REFACTOR_REDIS_CACHE_STRATEGY</p>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="text-[9px] font-label-mono border border-border-subtle px-1.5 py-0.5 uppercase">perf</span>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 border border-dashed border-border-subtle text-text-secondary font-label-mono text-label-mono hover:bg-surface-container-low transition-colors text-xs">
                        + APPEND_TASK
                    </button>
                </div>
            </div>
            <!-- Column: COMPLETED (50%) -->
            <div class="flex flex-col gap-4">
                <div class="flex justify-between items-center border-b border-border-subtle pb-2">
                    <h2 class="font-headline-sm text-headline-sm flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-status-green"></span> COMPLETED <span
                            class="text-text-secondary text-label-mono text-sm">[12]</span>
                    </h2>
                    <span
                        class="material-symbols-outlined text-text-secondary cursor-pointer hover:text-primary">more_horiz</span>
                </div>
                <div class="space-y-3">
                    <div class="bg-surface-container-low border border-border-subtle p-4 group transition-colors opacity-60 hover:opacity-100"
                        style="transform: translateY(0px); box-shadow: none;">
                        <div class="flex justify-between mb-2">
                            <span
                                class="font-label-mono text-label-mono text-text-secondary line-through">#API-412</span>
                            <span class="material-symbols-outlined text-status-green text-sm"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <p class="font-body-sm text-body-sm mb-3 line-through">SCHEMA_DEFINITION_V2</p>
                    </div>
                    <div class="bg-surface-container-low border border-border-subtle p-4 group transition-colors opacity-60 hover:opacity-100"
                        style="transform: translateY(0px); box-shadow: none;">
                        <div class="flex justify-between mb-2">
                            <span
                                class="font-label-mono text-label-mono text-text-secondary line-through">#API-405</span>
                            <span class="material-symbols-outlined text-status-green text-sm"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <p class="font-body-sm text-body-sm mb-3 line-through">LOAD_BALANCER_CONFIGURATION</p>
                    </div>
                    <div class="bg-surface-container-low border border-border-subtle p-4 group transition-colors opacity-60 hover:opacity-100"
                        style="transform: translateY(0px); box-shadow: none;">
                        <div class="flex justify-between mb-2">
                            <span
                                class="font-label-mono text-label-mono text-text-secondary line-through">#API-398</span>
                            <span class="material-symbols-outlined text-status-green text-sm"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <p class="font-body-sm text-body-sm mb-3 line-through">REDUNDANCY_TESTS_PASS_1</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- System Visual Background Texture -->
        <div class="mt-12 grid grid-cols-4 gap-1 opacity-20 pointer-events-none">
            <div class="h-24 border border-border-subtle overflow-hidden">
                <img class="w-full h-full object-cover grayscale" data-alt="Circuit board detail"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZIWFDEFbi4Af4N0IpwGLzXGioosOn5Xiy_srx5Bn2k6Qhdv2EZ4fZNkFgyynbLBWXJ2ldnMhYEp9h9waG0t4S-SRZ2EBD4CvwCuoOHfLxZAzVTfgzyENop7eRsvAHo8TSfu-EnqRNgMyDRqnIuc5GpTUoRTvZhrptfooOg0MrPR0Mg7ObE8C0GuARXGbrT2jq0GHgnoMCb5KbAh_MQeWJ3uFaQG5qmJEDIncLNjo1ADsurKVaA9pDXrLMrYp3JbwG3W5ZSUWddyy2">
            </div>
            <div
                class="h-24 border border-border-subtle p-3 font-label-mono text-[7px] overflow-hidden whitespace-pre text-text-secondary">
                [SYSTEM_INIT] ... OK
                [NETWORK_STACK] ... ONLINE
                [SECURITY_LAYER] ... ACTIVE
                [ENCRYPTION] ... AES_256_GCM
                [KERNEL_STABILITY] ... 99.8%
                [BUFFER_SIZE] ... 1024KB
                [SOCKETS_OPEN] ... 4821
            </div>
            <div class="h-24 border border-border-subtle overflow-hidden">
                <img class="w-full h-full object-cover grayscale" data-alt="Data center corridor"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXLBVFFq28eAHcANN1HAQTsiiSI347QOR_7qK3ozpfRD1mdqbC3oNk5jds7EVUPLbjSV3dwvFWSAdTmcSoancoQJeYkvcDYGmLTXYEUu3FkzkhHvibyKmD9AbU9jmycgBwXuHsED0mMlmtoeGd8DZiDmfkjwIGO21pyAruJFsN_YGlC-gqPhxXguABnLOvYQ2IGdxm6KgJr9snqSccIVnrll42gtizlRP32-XcUuSrOwC3VHwJh7IDK6Zk2s47PE73_-nBi-lZxqFs">
            </div>
            <div
                class="h-24 border border-border-subtle bg-surface-container-highest flex items-center justify-center p-4">
                <div class="w-full h-full border border-border-subtle relative flex items-center justify-center">
                    <span class="font-label-mono text-[7px] animate-pulse">TERMINAL_ACTIVE</span>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Micro-interaction for task cards
        document.querySelectorAll('.bg-surface-container-low').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-1px)';
                card.style.boxShadow = '0 4px 12px rgba(0,0,0,0.5)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = 'none';
            });
        });

        // Simulating some dynamic log updates
        const systemInitLabels = [
            "[CORE] Syncing nodes...",
            "[AUTH] Validating session...",
            "[DB] Querying status...",
            "[NET] Refreshing sockets..."
        ];

        setInterval(() => {
            const label = systemInitLabels[Math.floor(Math.random() * systemInitLabels.length)];
            console.log(`%c ${label}`, "color: #32D74B; font-family: monospace;");
        }, 3000);
    </script>


</body>

</html>
