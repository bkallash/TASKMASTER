<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Register Account</title>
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
                        "display-lg": ["JetBrains Mono"],
                        "label-mono": ["JetBrains Mono"],
                        "label-caps": ["JetBrains Mono"],
                        "headline-sm": ["JetBrains Mono"],
                        "headline-md": ["JetBrains Mono"],
                        "body-sm": ["JetBrains Mono"],
                        "body-lg": ["JetBrains Mono"],
                        "metric-huge": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "display-lg": ["40px", {
                            "lineHeight": "48px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-mono": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "label-caps": ["12px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.1em",
                            "fontWeight": "700"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "metric-huge": ["48px", {
                            "lineHeight": "48px",
                            "fontWeight": "300"
                        }]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #0A0A0A;
            color: #FFFFFF;
        }

        .input-glow:focus {
            border-color: #FFFFFF;
            outline: none;
            box-shadow: none;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center font-body-lg p-gutter">
    <div class="w-full max-w-md bg-surface border border-border-subtle p-container-padding">
        <div class="mb-8">
            <h1 class="font-display-lg text-display-lg text-primary tracking-tighter mb-2">Register Account</h1>
            <p class="font-label-mono text-label-mono text-text-secondary">System Access Provisioning</p>
        </div>
        <form class="space-y-6">
            <div class="space-y-2">
                <label class="block font-label-mono text-label-mono text-text-secondary uppercase" for="name">Full
                    Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-text-secondary">
                        <span class="material-symbols-outlined text-[16px]">person</span>
                    </span>
                    <input
                        class="w-full bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono pl-10 py-3 input-glow transition-colors rounded-none placeholder:text-text-secondary/50"
                        id="name" name="name" placeholder="ENTER_NAME_" required="" type="text" />
                </div>
            </div>
            <div class="space-y-2">
                <label class="block font-label-mono text-label-mono text-text-secondary uppercase" for="email">Email
                    Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-text-secondary">
                        <span class="material-symbols-outlined text-[16px]">mail</span>
                    </span>
                    <input
                        class="w-full bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono pl-10 py-3 input-glow transition-colors rounded-none placeholder:text-text-secondary/50"
                        id="email" name="email" placeholder="ENTER_EMAIL_" required="" type="email" />
                </div>
            </div>
            <div class="space-y-2">
                <label class="block font-label-mono text-label-mono text-text-secondary uppercase"
                    for="password">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-text-secondary">
                        <span class="material-symbols-outlined text-[16px]">lock</span>
                    </span>
                    <input
                        class="w-full bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono pl-10 py-3 input-glow transition-colors rounded-none placeholder:text-text-secondary/50"
                        id="password" name="password" placeholder="ENTER_PASSWORD_" required="" type="password" />
                </div>
            </div>
            <button
                class="w-full bg-primary text-background font-label-caps text-label-caps py-4 hover:bg-surface-tint transition-colors mt-8 flex justify-between items-center px-4"
                type="submit">
                <span>PROVISION_USER</span>
                <span class="font-label-mono">&gt;</span>
            </button>
        </form>
        <div class="mt-8 pt-6 border-t border-border-subtle text-center">
            <a class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors flex items-center justify-center gap-2"
                href="#">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span>
                RETURN_TO_LOGIN
            </a>
        </div>
    </div>
</body>

</html>
