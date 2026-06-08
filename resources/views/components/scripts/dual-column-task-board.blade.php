@props([
    'openListId',
    'doneListId',
    'openCountId',
    'doneCountId',
    'openEmptyId' => null,
    'doneEmptyId' => null,
    'summaryOpenId' => null,
    'summaryDoneId' => null,
    'summaryTotalId' => null,
    'completedOpacity' => '0.5',
])

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const openList = document.getElementById(@json($openListId));
        const doneList = document.getElementById(@json($doneListId));
        const openCount = document.getElementById(@json($openCountId));
        const doneCount = document.getElementById(@json($doneCountId));
        const openEmpty = @json($openEmptyId) ? document.getElementById(@json($openEmptyId)) : null;
        const doneEmpty = @json($doneEmptyId) ? document.getElementById(@json($doneEmptyId)) : null;
        const summaryOpen = @json($summaryOpenId) ? document.getElementById(@json($summaryOpenId)) : null;
        const summaryDone = @json($summaryDoneId) ? document.getElementById(@json($summaryDoneId)) : null;
        const summaryTotal = @json($summaryTotalId) ? document.getElementById(@json($summaryTotalId)) : null;
        const completedOpacity = @json($completedOpacity);

        const updateCount = (element, nextValue) => {
            if (!element) {
                return;
            }
            element.textContent = `${nextValue} Tasks`;
        };

        const parseCount = (element) => {
            if (!element) {
                return 0;
            }
            const value = parseInt(element.textContent || '0', 10);
            return Number.isNaN(value) ? 0 : value;
        };

        const syncSummaryCounts = () => {
            const openValue = parseCount(openCount);
            const doneValue = parseCount(doneCount);

            if (summaryOpen) {
                summaryOpen.textContent = `${openValue}`;
            }
            if (summaryDone) {
                summaryDone.textContent = `${doneValue}`;
            }
            if (summaryTotal) {
                summaryTotal.textContent = `${openValue + doneValue}`;
            }
        };

        const ensureEmptyState = (emptyElement, count) => {
            if (!emptyElement) {
                return;
            }
            emptyElement.classList.toggle('hidden', count > 0);
        };

        const toggleTaskStyles = (card, isCompleted) => {
            if (!card) {
                return;
            }

            card.classList.toggle('status-done', isCompleted);
            card.dataset.taskStatus = isCompleted ? 'completed' : 'pending';
            card.style.opacity = isCompleted ? completedOpacity : '1';

            const checkbox = card.querySelector('[data-complete-task="true"]');
            if (checkbox) {
                checkbox.dataset.completed = isCompleted ? 'true' : 'false';
                checkbox.classList.toggle('border-status-green', isCompleted);
                checkbox.classList.toggle('border-border-subtle', !isCompleted);
                const icon = checkbox.querySelector('span');
                if (icon) {
                    icon.classList.toggle('opacity-100', isCompleted);
                    icon.classList.toggle('opacity-0', !isCompleted);
                }
            }

            const priorityChip = card.querySelector('[data-priority-chip="true"]');
            if (priorityChip) {
                const defaultClass = priorityChip.dataset.priorityClass || '';
                const completedClass = priorityChip.dataset.priorityCompletedClass || '';
                defaultClass.split(' ').filter(Boolean).forEach((cls) => priorityChip.classList.remove(cls));
                completedClass.split(' ').filter(Boolean).forEach((cls) => priorityChip.classList.remove(cls));
                (isCompleted ? completedClass : defaultClass)
                    .split(' ')
                    .filter(Boolean)
                    .forEach((cls) => priorityChip.classList.add(cls));
            }

            const timeElement = card.querySelector('[data-task-time="true"]');
            if (timeElement) {
                const defaultClass = timeElement.dataset.timeClass || '';
                const completedClass = timeElement.dataset.timeCompletedClass || '';
                defaultClass.split(' ').filter(Boolean).forEach((cls) => timeElement.classList.remove(cls));
                completedClass.split(' ').filter(Boolean).forEach((cls) => timeElement.classList.remove(cls));
                (isCompleted ? completedClass : defaultClass)
                    .split(' ')
                    .filter(Boolean)
                    .forEach((cls) => timeElement.classList.add(cls));
            }
        };

        document.querySelectorAll('[data-complete-task="true"]').forEach((btn) => {
            btn.addEventListener('click', async (event) => {
                event.stopPropagation();

                const isCompleted = btn.dataset.completed === 'true';
                const taskId = btn.dataset.taskId;
                if (!taskId) {
                    return;
                }

                try {
                    const response = await fetch(`/task/${taskId}`, {
                        method: 'PATCH',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                        },
                        body: JSON.stringify({
                            status: isCompleted ? 'pending' : 'completed',
                        }),
                    });

                    if (!response.ok) {
                        return;
                    }

                    const card = btn.closest('[data-task-card="true"]');
                    if (!card) {
                        return;
                    }

                    if (isCompleted) {
                        toggleTaskStyles(card, false);
                        const existing = openList?.querySelector(
                            `[data-task-card="true"][data-task-id="${taskId}"]`
                        );
                        if (!existing && openList) {
                            openList.prepend(card);
                            const nextOpen = parseCount(openCount) + 1;
                            const nextDone = Math.max(0, parseCount(doneCount) - 1);
                            updateCount(openCount, nextOpen);
                            updateCount(doneCount, nextDone);
                            syncSummaryCounts();
                            ensureEmptyState(openEmpty, nextOpen);
                            ensureEmptyState(doneEmpty, nextDone);
                        }
                    } else {
                        toggleTaskStyles(card, true);
                        const existing = doneList?.querySelector(
                            `[data-task-card="true"][data-task-id="${taskId}"]`
                        );
                        if (!existing && doneList) {
                            doneList.prepend(card);
                            const nextOpen = Math.max(0, parseCount(openCount) - 1);
                            const nextDone = parseCount(doneCount) + 1;
                            updateCount(openCount, nextOpen);
                            updateCount(doneCount, nextDone);
                            syncSummaryCounts();
                            ensureEmptyState(openEmpty, nextOpen);
                            ensureEmptyState(doneEmpty, nextDone);
                        }
                    }
                } catch (error) {
                    return;
                }
            });
        });

        syncSummaryCounts();
    });
</script>
