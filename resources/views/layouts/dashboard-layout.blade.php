<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'TaskMaster')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'background': '#0a0a0a',
                        'surface': '#131313',
                        'surface-container-low': '#1c1b1b',
                        'surface-container-high': '#2a2a2a',
                        'surface-container-highest': '#353534',
                        'surface-bright': '#3a3939',
                        'surface-dim': '#131313',
                        'surface-container': '#201f1f',
                        'border-subtle': '#262626',
                        'primary': '#ffffff',
                        'on-background': '#e5e2e1',
                        'text-primary': '#ffffff',
                        'text-secondary': '#808080',
                        'status-green': '#32D74B',
                        'status-red': '#FF453A',
                        'status-orange': '#FF9F0A',
                        'status-blue': '#0A84FF',
                    },
                    spacing: {
                        gutter: '16px',
                        unit: '4px',
                        'sidebar-width': '240px',
                        'container-padding': '24px',
                    },
                    fontFamily: {
                        'display-lg': ['JetBrains Mono'],
                        'headline-md': ['JetBrains Mono'],
                        'headline-sm': ['JetBrains Mono'],
                        'body-sm': ['JetBrains Mono'],
                        'body-lg': ['JetBrains Mono'],
                        'label-mono': ['JetBrains Mono'],
                    },
                    fontSize: {
                        'display-lg': ['40px', {
                            lineHeight: '48px',
                            letterSpacing: '-0.02em',
                            fontWeight: '700'
                        }],
                        'headline-md': ['24px', {
                            lineHeight: '32px',
                            fontWeight: '600'
                        }],
                        'headline-sm': ['20px', {
                            lineHeight: '28px',
                            fontWeight: '600'
                        }],
                        'body-sm': ['14px', {
                            lineHeight: '20px',
                            fontWeight: '400'
                        }],
                        'body-lg': ['16px', {
                            lineHeight: '24px',
                            fontWeight: '400'
                        }],
                        'label-mono': ['12px', {
                            lineHeight: '16px',
                            fontWeight: '500'
                        }],
                    },
                },
            },
        };
    </script>
    <style>
        body {
            background-color: #0a0a0a;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0a0a0a;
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

<body class="text-on-background font-body-sm min-h-screen flex antialiased">
    <div
        class="md:hidden fixed top-0 w-full z-50 bg-background border-b border-border-subtle flex justify-between items-center px-gutter h-16">
        <div class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">TASKMASTER_</div>
        <div class="flex items-center gap-4">
            <span
                class="material-symbols-outlined text-primary cursor-pointer hover:text-primary transition-colors duration-150">menu</span>
        </div>
    </div>

    <x-sidebar />

    <main class="flex-1 md:ml-60 pt-16 md:pt-0 min-h-screen flex flex-col">
        <header
            class="hidden md:flex justify-end items-center px-container-padding h-16 border-b border-border-subtle w-full bg-background sticky top-0 z-30">
            <div class="flex items-center gap-6 font-label-mono text-label-mono text-text-secondary">
                <a class="hover:text-primary transition-colors duration-150" href="#">DOCS</a>
                <a class="hover:text-primary transition-colors duration-150" href="#">API</a>
                <a class="hover:text-primary transition-colors duration-150" href="#">SYSTEM</a>
                <button
                    class="flex items-center gap-2 hover:text-primary transition-colors duration-150 border border-border-subtle px-3 py-1 ml-4"
                    type="button">
                    SYNC
                </button>
            </div>
        </header>

        <div class="p-container-padding flex-1 flex flex-col gap-6 max-w-5xl mx-auto w-full">
            @yield('content')
        </div>
    </main>
</body>

</html>
