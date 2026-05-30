<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>TASKMASTER_ Login</title>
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
                        "DEFAULT": "0px",
                        "lg": "0px",
                        "xl": "0px",
                        "full": "0px"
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

        .input-brutal {
            background-color: #0A0A0A;
            border: 1px solid #262626;
            color: #FFFFFF;
        }

        .input-brutal:focus {
            border-color: #FFFFFF;
            outline: none;
            box-shadow: none;
        }

        .btn-brutal {
            background-color: #FFFFFF;
            color: #000000;
            border: 1px solid #FFFFFF;
        }

        .btn-brutal:hover {
            background-color: #0A0A0A;
            color: #FFFFFF;
        }

        .btn-ghost {
            background-color: transparent;
            color: #FFFFFF;
            border: 1px solid #262626;
        }

        .btn-ghost:hover {
            border-color: #FFFFFF;
        }

        .brutal-container {
            background-color: #121212;
            border: 1px solid #262626;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-container-padding font-body-lg">
    <div class="brutal-container w-full max-w-md p-8 flex flex-col gap-8">
        <div class="flex flex-col gap-2 items-center text-center">
            <h1 class="font-headline-md text-headline-md text-text-primary">Login</h1>
            <h2 class="font-label-caps text-label-caps text-text-secondary uppercase tracking-widest">TASKMASTER_</h2>
        </div>
        <form class="flex flex-col gap-6" onsubmit="event.preventDefault(); window.location.href='#';">
            <div class="flex flex-col gap-2">
                <label class="font-label-mono text-label-mono text-text-secondary" for="username">SYS_ID //
                    EMAIL</label>
                <input class="input-brutal w-full p-3 font-label-mono text-label-mono" id="username" name="username"
                    placeholder="user@system.core" required="" type="text" />
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-label-mono text-label-mono text-text-secondary" for="password">ACCESS_KEY //
                    PASSWORD</label>
                <input class="input-brutal w-full p-3 font-label-mono text-label-mono" id="password" name="password"
                    placeholder="********" required="" type="password" />
            </div>
            <div class="flex flex-col gap-4 mt-4">
                <button
                    class="btn-brutal w-full py-3 px-4 font-label-caps text-label-caps flex justify-between items-center group transition-colors duration-200"
                    type="submit">
                    <span>ENTER_SYSTEM</span>
                    <span class="group-hover:translate-x-1 transition-transform duration-200">_&gt;</span>
                </button>
                <a class="btn-ghost w-full py-3 px-4 text-center font-label-mono text-label-mono transition-colors duration-200 block text-text-secondary hover:text-text-primary"
                    href="#">
                    CREATE_ACCOUNT
                </a>
            </div>
        </form>
        <div class="mt-4 border-t border-border-subtle pt-4 text-center">
            <span class="font-label-mono text-label-mono text-status-orange flex items-center justify-center gap-2">
                <span class="w-2 h-2 bg-status-orange inline-block"></span>
                SYSTEM_RESTRICTED_ACCESS
            </span>
        </div>
    </div>
</body>

</html>
