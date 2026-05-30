<!DOCTYPE html>
<html class="dark" lang="en" style="">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>TASKMASTER_ // NEW_PROJECT_INIT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error-container": "#93000a",
                        "on-tertiary-fixed": "#1a1c1c",
                        "background": "#0A0A0A",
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
                        "surface": "#121212",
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
                        "full": "0px"
                    },
                    "spacing": {
                        "unit": "4px",
                        "gutter": "16px",
                        "card-gap": "1px",
                        "sidebar-width": "240px",
                        "container-padding": "24px"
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
                        "display-lg": ["40px", {
                            "lineHeight": "48px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "metric-huge": ["48px", {
                            "lineHeight": "48px",
                            "fontWeight": "300"
                        }],
                        "label-mono": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "label-caps": ["12px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.1em",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'JetBrains Mono', monospace;
            background-color: #0A0A0A;
            color: #FFFFFF;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #FFFFFF !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #0A0A0A;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #262626;
        }
    </style>
</head>

<body class="bg-background text-text-primary overflow-hidden">
    <!-- Top Navigation Shell -->
    <header
        class="fixed top-0 left-0 w-full h-16 flex justify-between items-center px-gutter bg-background border-b border-border-subtle z-50">
        <div class="flex items-center gap-8">
            <span class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">TASKMASTER_</span>
            <nav class="hidden md:flex gap-6">
                <a class="font-label-mono text-label-mono text-primary border-b border-primary pb-1"
                    href="#">DOCS</a>
                <a class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors duration-150"
                    href="#">API</a>
                <a class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors duration-150"
                    href="#">SYSTEM</a>
            </nav>
        </div>
        <div class="flex items-center gap-4">
            <span class="font-label-mono text-label-mono text-text-secondary">SYNC</span>
            <button
                class="bg-primary text-background font-label-mono text-label-mono px-4 py-2 hover:opacity-80 transition-opacity">CREATE
                _</button>
        </div>
    </header>
    <x-sidebar class="fixed left-0 top-0 h-screen pt-16 bg-surface border-r border-border-subtle z-40 flex flex-col">
    </x-sidebar>
    <!-- Main Content Canvas -->
    <main class="ml-sidebar-width pt-16 min-h-screen relative flex items-center justify-center p-gutter">
        <!-- Background Grid Grid Decoration -->
        <div class="absolute inset-0 z-0 pointer-events-none opacity-20"
            style="background-image: linear-gradient(#262626 1px, transparent 1px), linear-gradient(90deg, #262626 1px, transparent 1px); background-size: 40px 40px;">
        </div>
        <!-- NEW_PROJECT_INIT Form Modal -->
        <div class="relative z-10 w-full max-w-2xl bg-surface border border-border-subtle shadow-2xl">
            <!-- Modal Header -->
            <div class="border-b border-border-subtle p-6 flex justify-between items-center">
                <div>
                    <h1 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">NEW_PROJECT_INIT
                    </h1>
                    <p class="font-label-mono text-label-mono text-text-secondary mt-1">
                        SYSTEM://RESOURCES/INITIALIZE_SEQUENCE</p>
                </div>
                <button class="text-text-secondary hover:text-primary">
                    <span class="material-symbols-outlined" data-icon="close">close</span>
                </button>
            </div>
            <!-- Form Content -->
            <form class="p-8 space-y-8">
                <!-- Project Name -->
                <div class="space-y-2">
                    <label class="block font-label-mono text-label-mono text-text-secondary">PROJECT_NAME_STRING</label>
                    <input
                        class="w-full bg-surface-container-lowest border border-border-subtle p-4 font-body-lg text-body-lg text-primary placeholder:text-text-secondary placeholder:opacity-30 focus:border-primary transition-colors"
                        placeholder="e.g. CORE_ENGINE_V2" type="text">
                </div>
                <!-- Description -->
                <div class="space-y-2">
                    <label
                        class="block font-label-mono text-label-mono text-text-secondary">SEQUENCE_DESCRIPTION</label>
                    <textarea
                        class="w-full bg-surface-container-lowest border border-border-subtle p-4 font-body-sm text-body-sm text-primary placeholder:text-text-secondary placeholder:opacity-30 focus:border-primary transition-colors resize-none"
                        placeholder="Enter high-level operational parameters..." rows="4"></textarea>
                </div>
                <!-- Tech Stack Pills -->
                <div class="space-y-3">


                </div>
                <!-- Accent Selector -->
                <div class="space-y-3">
                    <label class="block font-label-mono text-label-mono text-text-secondary">SYSTEM_COLOR_ACCENT</label>
                    <div class="flex gap-4">
                        <label class="relative cursor-pointer group">
                            <input checked="" class="sr-only" name="accent" type="radio">
                            <div
                                class="w-8 h-8 bg-status-green border-2 border-white transition-all ring-offset-2 ring-offset-background">
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input class="sr-only" name="accent" type="radio">
                            <div
                                class="w-8 h-8 bg-status-blue border-2 border-white transition-all ring-offset-2 ring-offset-background">
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input class="sr-only" name="accent" type="radio">
                            <div
                                class="w-8 h-8 bg-status-orange border-2 border-white transition-all ring-offset-2 ring-offset-background">
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input class="sr-only" name="accent" type="radio">
                            <div
                                class="w-8 h-8 bg-status-red border-2 border-white transition-all ring-offset-2 ring-offset-background">
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input class="sr-only" name="accent" type="radio">
                            <div
                                class="w-8 h-8 bg-status-purple border-2 border-white transition-all ring-offset-2 ring-offset-background">
                            </div>
                        </label>
                    </div>
                </div>
                <!-- Footer Actions -->
                <div class="pt-8 border-t border-border-subtle flex flex-col md:flex-row md:justify-end gap-4">
                    <button
                        class="order-2 md:order-1 px-8 py-3 border border-border-subtle text-text-secondary font-label-mono text-label-mono hover:text-primary hover:border-primary transition-all"
                        type="button">
                        CANCEL
                    </button>
                    <button
                        class="order-1 md:order-2 px-8 py-3 bg-primary text-background font-bold font-label-mono text-label-mono hover:opacity-90 transition-all flex items-center justify-center gap-2"
                        type="submit">
                        INITIALIZE_PROJECT <span class="opacity-50">_</span>
                    </button>
                </div>
            </form>
            <!-- Metadata Overlay -->
            <div
                class="absolute -bottom-10 right-0 font-label-mono text-[10px] text-text-secondary opacity-30 select-none">
                ENCRYPTED_HANDSHAKE_SECURED // 128-BIT // NODE_04
            </div>
        </div>
        <!-- Ambient Design Element -->
        <div class="fixed bottom-12 right-12 opacity-5 pointer-events-none hidden lg:block">
            <pre class="font-label-mono text-[8px] leading-tight">01010100 01000001 01010011 01001011
01001101 01000001 01010011 01010100
01000101 01010010 01011111 01010110
            </pre>
        </div>
    </main>
    <script>
        // Micro-interactions for form inputs
        const inputs = document.querySelectorAll('input[type="text"], textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('label').style.color = '#FFFFFF';
            });
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('label').style.color = '#808080';
            });
        });

        // Toggle accent selector effect
        const accents = document.querySelectorAll('input[name="accent"]');
        accents.forEach(accent => {
            accent.addEventListener('change', (e) => {
                accents.forEach(a => a.nextElementSibling.classList.remove('border-white'));
                if (e.target.checked) {
                    e.target.nextElementSibling.classList.add('border-white');
                }
            });
        });

        // Initialize first accent as active border
        accents[0].nextElementSibling.classList.add('border-white');
    </script>


</body>

</html>
