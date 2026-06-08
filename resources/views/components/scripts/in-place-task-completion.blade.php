@props([
    'completedOpacity' => '0.6',
])

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const completedOpacity = @json($completedOpacity);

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

            const title = card.querySelector('.task-title');
            if (title) {
                title.classList.toggle('text-primary', !isCompleted);
                title.classList.toggle('text-text-secondary', isCompleted);
                title.classList.toggle('line-through', isCompleted);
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

            card.querySelectorAll('.border-border-subtle, .text-text-secondary').forEach((element) => {
                if (element.matches('[data-priority-chip="true"]')) {
                    return;
                }
                element.classList.toggle('opacity-50', isCompleted);
            });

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

                const taskId = btn.dataset.taskId;
                const isCompleted = btn.dataset.completed === 'true';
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
                    toggleTaskStyles(card, !isCompleted);
                } catch (error) {
                    return;
                }
            });
        });
    });
</script>
