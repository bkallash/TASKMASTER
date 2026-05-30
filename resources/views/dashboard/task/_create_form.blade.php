@php
    $taskTags = $tags ?? collect();
@endphp

<div
    class="flex flex-col h-full min-h-0 bg-transparent text-primary font-body-lg selection:bg-primary selection:text-background">
    <header
        class="flex justify-between items-center px-container-padding py-4 border-b border-border-subtle bg-surface-container-lowest">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">add_box</span>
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

    <form class="flex flex-col flex-1 min-h-0" action="{{ route('task.store') }}" id="createTaskForm" method="POST">
        @csrf
        <div class="p-container-padding flex flex-col gap-6 flex-1 min-h-0 overflow-y-auto">
            <div class="flex flex-col gap-2">
                <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="taskName">Task
                    Name</label>
                <input autocomplete="off" autofocus name="title" required
                    class="w-full bg-surface-container-lowest border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-outline transition-colors"
                    id="taskName" placeholder="Enter task designation..." type="text">
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="taskDesc">Description
                    (writing #tag will add it to task tags)</label>
                <textarea name="description"
                    class="w-full bg-surface-container-lowest border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-outline transition-colors resize-y min-h-[100px]"
                    id="taskDesc" placeholder="Initialize task parameters..." rows="4"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-px bg-border-subtle border border-border-subtle">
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
                            <input checked class="peer sr-only" name="priority" type="radio" value="MED" required>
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
                    @if ($taskTags->count())
                        <div class="flex flex-wrap gap-2" id="tagSuggestions"
                            data-tags='@json($taskTags->values())'>
                            @foreach ($taskTags->take(3) as $tag)
                                <span
                                    class="border border-border-subtle px-2 py-1 font-label-mono text-label-mono text-text-secondary">#{{ $tag }}</span>
                            @endforeach
                        </div>
                        <input type="hidden" name="tags" id="selectedTags" value="[]">
                    @endif
                </div>
            </div>
        </div>

        <footer
            class="mt-auto shrink-0 border-t border-border-subtle bg-surface-container-lowest p-4 flex justify-end gap-4">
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
</div>

<script>
    (() => {
        const cancelNewTask = document.getElementById('cancelNewTask');
        const createTaskForm = document.getElementById('createTaskForm');
        const modal = document.getElementById('taskCreateModal');
        const isModalContext = Boolean(modal);
        const todayUrl = "{{ route('today') }}";

        const closeTaskContext = () => {
            if (isModalContext) {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                return;
            }

            window.location.href = todayUrl;
        };

        if (cancelNewTask) {
            cancelNewTask.addEventListener('click', closeTaskContext);
        }

        if (createTaskForm) {
            createTaskForm.addEventListener('submit', async (event) => {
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

                    await response.json();

                    if (isModalContext) {
                        closeTaskContext();
                        window.location.reload();
                        return;
                    }

                    closeTaskContext();
                } catch (error) {
                    alert('Network error while creating task. Please retry.');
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
    })();
</script>
