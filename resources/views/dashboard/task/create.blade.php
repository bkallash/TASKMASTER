<!DOCTYPE html>
<html class="dark" lang="en" style="">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>TASKMASTER_ // Create Task</title>
    <!-- Google Fonts: JetBrains Mono -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Tailwind Configuration -->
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
                        "DEFAULT": "0px", // Overridden for brutalism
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
        /* Custom scrollbar for brutalist aesthetic */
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

        /* Terminal cursor animation */
        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0;
            }
        }

        .caret-blink::after {
            content: '_';
            animation: blink 1s step-end infinite;
        }

        /* Focus styles for brutalist inputs */
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #FFFFFF !important;
            box-shadow: inset 0 0 0 1px #FFFFFF;
        }
    </style>
</head>

<body class="bg-transparent text-primary font-body-lg selection:bg-primary selection:text-background">
    <!-- Header -->
    <header
        class="flex justify-between items-center px-container-padding py-4 border-b border-border-subtle bg-surface-container-lowest">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary"
                style="font-variation-settings: 'FILL' 1;">add_box</span>
            <h1 class="font-headline-md text-headline-md text-primary tracking-tighter">NEW_TASK<span
                    class="caret-blink"></span></h1>
        </div>
        <div class="font-label-mono text-label-mono text-text-secondary">
            ID: TSK-
            <script>
                document.write(Math.floor(Math.random() * 9000) + 1000);
            </script>5284
        </div>
    </header>
    <!-- Form Body -->
    <form class="flex flex-col" action="{{ route('task.store') }}" id="createTaskForm" method="POST">
        @csrf
        <div class="p-container-padding flex flex-col gap-6">
            <!-- Task Name -->
            <div class="flex flex-col gap-2">
                <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="taskName">Task
                    Name</label>
                <input autocomplete="off" autofocus="" name="title" required
                    class="w-full bg-surface-container-lowest border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-outline transition-colors"
                    id="taskName" placeholder="Enter task designation..." type="text">
            </div>
            <!-- Description -->
            <div class="flex flex-col gap-2">
                <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="taskDesc">Description
                    (writing #tag will add it to task tags)</label>
                <textarea name="description"
                    class="w-full bg-surface-container-lowest border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-outline transition-colors resize-y min-h-[100px]"
                    id="taskDesc" placeholder="Initialize task parameters..." rows="4"></textarea>
            </div>
            <!-- Bento Grid for Metadata -->
            <div class="grid grid-cols-2 gap-px bg-border-subtle border border-border-subtle">
                <!-- Row 1: Project Selection -->
                <div
                    class="bg-surface p-4 flex flex-col gap-2 group hover:bg-surface-container-lowest transition-colors">
                    <label class="font-label-mono text-label-mono text-text-secondary uppercase flex items-center gap-2"
                        for="projectSelect">
                        <span class="material-symbols-outlined text-[16px]">folder_open</span> Project
                    </label>
                    <div class="relative">
                        <select
                            class="w-full bg-surface border border-border-subtle px-3 py-2 font-label-mono text-label-mono text-primary appearance-none cursor-pointer group-hover:border-outline transition-colors"
                            id="projectSelect" name="project_id">
                            <option value="">-- UNASSIGNED --</option>
                            <option value="sys">SYS_MAINTENANCE</option>
                            <option value="dev">DEV_FRONTEND</option>
                            <option value="ops">OPS_INFRASTRUCTURE</option>
                        </select>
                        <span
                            class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-text-secondary">arrow_drop_down</span>
                    </div>
                </div>
                <!-- Row 1: Priority -->
                <div
                    class="bg-surface p-4 flex flex-col gap-2 group hover:bg-surface-container-lowest transition-colors">
                    <label
                        class="font-label-mono text-label-mono text-text-secondary uppercase flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">flag</span> Priority Level
                    </label>
                    <div class="flex gap-px bg-border-subtle border border-border-subtle h-[34px]">
                        <label class="flex-1 cursor-pointer relative">
                            <input class="peer sr-only" name="priority" type="radio" value="LOW">
                            <div
                                class="w-full h-full bg-surface text-text-secondary font-label-mono text-label-mono flex items-center justify-center peer-checked:bg-primary peer-checked:text-background peer-checked:font-bold transition-all hover:text-primary">
                                LOW</div>
                            <div class="absolute top-0 left-0 w-full h-[2px] bg-status-blue hidden peer-checked:block">
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer relative">
                            <input checked="" class="peer sr-only" name="priority" type="radio" value="MED"
                                required>
                            <div
                                class="w-full h-full bg-surface text-text-secondary font-label-mono text-label-mono flex items-center justify-center peer-checked:bg-primary peer-checked:text-background peer-checked:font-bold transition-all hover:text-primary">
                                MED</div>
                            <div
                                class="absolute top-0 left-0 w-full h-[2px] bg-status-orange hidden peer-checked:block">
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer relative">
                            <input class="peer sr-only" name="priority" type="radio" value="HIGH">
                            <div
                                class="w-full h-full bg-surface text-text-secondary font-label-mono text-label-mono flex items-center justify-center peer-checked:bg-primary peer-checked:text-background peer-checked:font-bold transition-all hover:text-primary">
                                HIGH</div>
                            <div class="absolute top-0 left-0 w-full h-[2px] bg-status-red hidden peer-checked:block">
                            </div>
                        </label>
                    </div>
                </div>
                <!-- Row 2: Due Date -->
                <div
                    class="bg-surface p-4 flex flex-col gap-2 group hover:bg-surface-container-lowest transition-colors">
                    <label class="font-label-mono text-label-mono text-text-secondary uppercase flex items-center gap-2"
                        for="dueDate">
                        <span class="material-symbols-outlined text-[16px]">event</span> Due Date
                    </label>
                    <input name="due_date"
                        class="w-full bg-surface border border-border-subtle px-3 py-[7px] font-label-mono text-label-mono text-primary group-hover:border-outline transition-colors cursor-pointer"
                        id="dueDate" style="color-scheme: dark;" type="date" value="{{ now()->toDateString() }}">
                </div>
                <!-- Row 2: Due Time -->
                <div
                    class="bg-surface p-4 flex flex-col gap-2 group hover:bg-surface-container-lowest transition-colors">
                    <label class="font-label-mono text-label-mono text-text-secondary uppercase flex items-center gap-2"
                        for="dueTime">
                        <span class="material-symbols-outlined text-[16px]">schedule</span> Due Time
                    </label>
                    <input name="due_time"
                        class="w-full bg-surface border border-border-subtle px-3 py-[7px] font-label-mono text-label-mono text-primary group-hover:border-outline transition-colors cursor-pointer"
                        id="dueTime" step="300" style="color-scheme: dark;" type="time" value="00:00">
                </div>
                <!-- Row 3: Tags -->
                <div
                    class="bg-surface p-4 flex flex-col gap-2 group hover:bg-surface-container-lowest transition-colors col-span-2">
                    <label
                        class="font-label-mono text-label-mono text-text-secondary uppercase flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">Tag</span> Tags
                    </label>
                    <div class="relative flex items-center">
                        <input
                            class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 pr-10 font-label-mono text-label-mono text-primary placeholder:text-outline transition-colors"
                            placeholder="Search or create Tag..." type="text" id="tagSearch" autocomplete="off">
                        <span
                            class="material-symbols-outlined absolute right-3 text-text-secondary pointer-events-none text-[20px]">search</span>
                    </div>
                    @if (!empty($tags) && $tags->count())
                        <div class="flex flex-wrap gap-2" id="tagSuggestions"
                            data-tags='@json($tags->values())'>
                            @foreach ($tags->take(3) as $tag)
                                <span
                                    class="border border-border-subtle px-2 py-1 font-label-mono text-label-mono text-text-secondary">#{{ $tag }}</span>
                            @endforeach
                        </div>
                        <input type="hidden" name="tags" id="selectedTags" value="[]">
                    @endif
                </div>
            </div>
        </div>
        <!-- Footer Actions -->
        <footer class="mt-auto border-t border-border-subtle bg-surface-container-lowest p-4 flex justify-end gap-4">
            <button
                class="px-6 py-2 border border-border-subtle bg-transparent text-text-secondary font-label-mono text-label-mono hover:border-primary hover:text-primary transition-colors duration-150"
                id="cancelNewTask" type="button">
                CANCEL
            </button>
            <button
                class="px-6 py-2 bg-primary text-surface font-label-mono text-label-mono font-bold hover:bg-surface-tint hover:text-background transition-colors duration-150"
                type="submit">
                SAVE_CHANGES _
            </button>
        </footer>
    </form>
</body>

<script>
    const cancelNewTask = document.getElementById('cancelNewTask');
    const createTaskForm = document.getElementById('createTaskForm');

    if (cancelNewTask) {
        cancelNewTask.addEventListener('click', () => {
            if (window.parent && window.parent !== window) {
                window.parent.postMessage({
                    type: 'close-new-task-modal'
                }, window.location.origin);
            }
        });
    }

    if (createTaskForm) {
        createTaskForm.addEventListener('submit', async (event) => {
            const isEmbedded = window.parent && window.parent !== window;
            if (!isEmbedded) {
                return;
            }

            event.preventDefault();
            const formData = new FormData(createTaskForm);

            try {
                const response = await fetch(createTaskForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    if (response.status === 422) {
                        alert('Please check the form fields and try again.');
                    } else {
                        alert('Unable to create task right now. Please try again.');
                    }
                    return;
                }

                const payload = await response.json();
                window.parent.postMessage({
                    type: 'task-created',
                    task: payload.task || null,
                }, window.location.origin);
            } catch (error) {
                alert('Network error while creating task. Please retry.');
                return;
            }
        });
    }

    const tagInput = document.getElementById('tagSearch');
    const tagSuggestions = document.getElementById('tagSuggestions');

    if (tagInput && tagSuggestions) {
        const allTags = JSON.parse(tagSuggestions.dataset.tags || '[]');
        const selectedTags = new Set();
        const selectedTagsInput = document.getElementById('selectedTags');
        const renderTags = (list) => {
            tagSuggestions.innerHTML = '';
            const selectedList = Array.from(selectedTags);
            const filteredList = list.filter((tag) => !selectedTags.has(tag));
            const displayList = selectedList.concat(filteredList).slice(0, 6);

            displayList.forEach((tag) => {
                const chip = document.createElement('span');
                const isSelected = selectedTags.has(tag);
                chip.className = isSelected ?
                    'border border-primary px-2 py-1 font-label-mono text-label-mono text-background bg-primary' :
                    'border border-border-subtle px-2 py-1 font-label-mono text-label-mono text-text-secondary';
                chip.dataset.tag = tag;
                chip.textContent = `#${tag}`;
                tagSuggestions.appendChild(chip);
            });
        };

        const syncSelectedTags = () => {
            if (selectedTagsInput) {
                selectedTagsInput.value = JSON.stringify(Array.from(selectedTags));
            }
        };

        renderTags(allTags);

        tagInput.addEventListener('input', (event) => {
            const value = event.target.value.trim().toLowerCase();
            if (!value) {
                renderTags(allTags);
                return;
            }

            const filtered = allTags.filter((tag) => tag.toLowerCase().includes(value));
            renderTags(filtered);
        });

        tagSuggestions.addEventListener('click', (event) => {
            const target = event.target;
            if (!target || !target.dataset.tag) {
                return;
            }

            const tag = target.dataset.tag;
            if (selectedTags.has(tag)) {
                selectedTags.delete(tag);
            } else {
                selectedTags.add(tag);
            }

            syncSelectedTags();
            renderTags(allTags.filter((item) => item.toLowerCase().includes(tagInput.value.trim()
                .toLowerCase())));
        });
    }
</script>

</html>
