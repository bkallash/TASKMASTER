<div class="fixed inset-0 z-50 hidden" id="taskDetailsDrawerRoot" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50" id="taskDetailsDrawerBackdrop"></div>

    <aside
        class="absolute right-0 top-0 h-full w-full max-w-md border-l border-border-subtle bg-surface shadow-2xl transform translate-x-full transition-transform duration-200"
        id="taskDetailsDrawerPanel">
        <div class="flex h-full flex-col">
            <header
                class="flex items-center justify-between border-b border-border-subtle px-5 py-4 bg-surface-container-low">
                <div>
                    <div class="font-label-mono text-label-mono text-text-secondary uppercase">Task Details</div>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Edit Task</h2>
                </div>
                <button type="button" id="taskDetailsDrawerClose"
                    class="border border-border-subtle px-2 py-1 text-text-secondary hover:text-primary hover:border-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </header>

            <form id="taskDetailsForm" class="flex-1 overflow-y-auto px-5 py-5 space-y-4">
                <div class="space-y-2">
                    <label for="taskDetailsTitle"
                        class="font-label-mono text-label-mono text-text-secondary uppercase">Title</label>
                    <input id="taskDetailsTitle" type="text"
                        class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-body-sm text-body-sm text-primary focus:border-primary" />
                </div>

                <div class="space-y-2">
                    <label for="taskDetailsDescription"
                        class="font-label-mono text-label-mono text-text-secondary uppercase">Description</label>
                    <textarea id="taskDetailsDescription" rows="4"
                        class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-body-sm text-body-sm text-primary resize-y focus:border-primary"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <label for="taskDetailsPriority"
                            class="font-label-mono text-label-mono text-text-secondary uppercase">Priority</label>
                        <select id="taskDetailsPriority"
                            class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-label-mono text-label-mono text-primary focus:border-primary">
                            <option value="LOW">LOW</option>
                            <option value="MED">MED</option>
                            <option value="HIGH">HIGH</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="taskDetailsStatus"
                            class="font-label-mono text-label-mono text-text-secondary uppercase">Status</label>
                        <select id="taskDetailsStatus"
                            class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-label-mono text-label-mono text-primary focus:border-primary">
                            <option value="pending">PENDING</option>
                            <option value="in_progress">IN_PROGRESS</option>
                            <option value="completed">COMPLETED</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <label for="taskDetailsDueDate"
                            class="font-label-mono text-label-mono text-text-secondary uppercase">Due Date</label>
                        <input id="taskDetailsDueDate" type="date"
                            class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-label-mono text-label-mono text-primary focus:border-primary"
                            style="color-scheme: dark;" />
                    </div>

                    <div class="space-y-2">
                        <label for="taskDetailsDueTime"
                            class="font-label-mono text-label-mono text-text-secondary uppercase">Due Time</label>
                        <input id="taskDetailsDueTime" type="time"
                            class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-label-mono text-label-mono text-primary focus:border-primary"
                            style="color-scheme: dark;" step="300" />
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="taskDetailsTags"
                        class="font-label-mono text-label-mono text-text-secondary uppercase">Tags</label>
                    <input id="taskDetailsTags" type="text" placeholder="tag1, tag2"
                        class="w-full bg-surface-container-lowest border border-border-subtle px-3 py-2 font-label-mono text-label-mono text-primary placeholder:text-text-secondary focus:border-primary" />
                </div>

                <p class="text-text-secondary font-label-mono text-label-mono">Tip: separate tags with commas.</p>
            </form>

            <footer
                class="border-t border-border-subtle p-4 flex items-center justify-between bg-surface-container-low">
                <button type="button" id="taskDetailsDelete"
                    class="border border-status-red text-status-red px-4 py-2 font-label-mono text-label-mono hover:bg-status-red hover:text-background transition-colors">
                    Delete
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" id="taskDetailsCancel"
                        class="border border-border-subtle text-text-secondary px-4 py-2 font-label-mono text-label-mono hover:text-primary hover:border-primary transition-colors">
                        Cancel
                    </button>
                    <button type="button" id="taskDetailsSave"
                        class="bg-primary text-background px-4 py-2 font-label-mono text-label-mono font-bold hover:bg-surface-tint transition-colors">
                        Save
                    </button>
                </div>
            </footer>
        </div>
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const drawerRoot = document.getElementById('taskDetailsDrawerRoot');
        const drawerPanel = document.getElementById('taskDetailsDrawerPanel');
        const drawerBackdrop = document.getElementById('taskDetailsDrawerBackdrop');
        const closeBtn = document.getElementById('taskDetailsDrawerClose');
        const cancelBtn = document.getElementById('taskDetailsCancel');
        const saveBtn = document.getElementById('taskDetailsSave');
        const deleteBtn = document.getElementById('taskDetailsDelete');

        const titleInput = document.getElementById('taskDetailsTitle');
        const descriptionInput = document.getElementById('taskDetailsDescription');
        const priorityInput = document.getElementById('taskDetailsPriority');
        const statusInput = document.getElementById('taskDetailsStatus');
        const dueDateInput = document.getElementById('taskDetailsDueDate');
        const dueTimeInput = document.getElementById('taskDetailsDueTime');
        const tagsInput = document.getElementById('taskDetailsTags');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        if (!drawerRoot || !drawerPanel) {
            return;
        }

        const parseTags = (value) => {
            if (!value) {
                return [];
            }

            try {
                const parsed = JSON.parse(value);
                return Array.isArray(parsed) ? parsed.filter((tag) => typeof tag === 'string') : [];
            } catch (error) {
                return [];
            }
        };

        const openDrawer = (taskCard) => {
            const taskId = taskCard.dataset.taskId;
            if (!taskId) {
                return;
            }

            drawerRoot.dataset.taskId = taskId;
            titleInput.value = taskCard.dataset.taskTitle || '';
            descriptionInput.value = taskCard.dataset.taskDescription || '';
            priorityInput.value = taskCard.dataset.taskPriority || 'LOW';
            statusInput.value = taskCard.dataset.taskStatus || 'pending';
            dueDateInput.value = taskCard.dataset.taskDueDate || '';
            dueTimeInput.value = taskCard.dataset.taskDueTime || '';
            tagsInput.value = parseTags(taskCard.dataset.taskTags).join(', ');

            drawerRoot.classList.remove('hidden');
            drawerRoot.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');

            requestAnimationFrame(() => {
                drawerPanel.classList.remove('translate-x-full');
            });
        };

        const closeDrawer = () => {
            drawerPanel.classList.add('translate-x-full');
            drawerRoot.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            setTimeout(() => {
                drawerRoot.classList.add('hidden');
            }, 180);
        };

        document.querySelectorAll('[data-task-card="true"]').forEach((taskCard) => {
            taskCard.addEventListener('click', (event) => {
                if (event.target.closest('[data-complete-task="true"]')) {
                    return;
                }
                openDrawer(taskCard);
            });
        });

        [drawerBackdrop, closeBtn, cancelBtn].forEach((element) => {
            if (!element) {
                return;
            }
            element.addEventListener('click', closeDrawer);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !drawerRoot.classList.contains('hidden')) {
                closeDrawer();
            }
        });

        saveBtn?.addEventListener('click', async () => {
            const taskId = drawerRoot.dataset.taskId;
            if (!taskId || !titleInput.value.trim()) {
                return;
            }

            const tags = tagsInput.value
                .split(',')
                .map((tag) => tag.trim())
                .filter((tag) => tag.length > 0);

            try {
                const response = await fetch(`/task/${taskId}`, {
                    method: 'PATCH',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        title: titleInput.value.trim(),
                        description: descriptionInput.value.trim(),
                        priority: priorityInput.value,
                        status: statusInput.value,
                        due_date: dueDateInput.value || null,
                        due_time: dueTimeInput.value || null,
                        tags,
                    }),
                });

                if (!response.ok) {
                    alert('Unable to save task changes.');
                    return;
                }

                window.location.reload();
            } catch (error) {
                alert('Network error while saving task.');
            }
        });

        deleteBtn?.addEventListener('click', async () => {
            const taskId = drawerRoot.dataset.taskId;
            if (!taskId) {
                return;
            }

            if (!window.confirm('Delete this task? This action cannot be undone.')) {
                return;
            }

            try {
                const response = await fetch(`/task/${taskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (!response.ok) {
                    alert('Unable to delete task.');
                    return;
                }

                window.location.reload();
            } catch (error) {
                alert('Network error while deleting task.');
            }
        });
    });
</script>
