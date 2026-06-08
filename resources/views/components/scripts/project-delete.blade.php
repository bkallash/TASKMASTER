<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const confirmingButtons = new Set();

        document.querySelectorAll('.project-delete-btn-main').forEach((btn) => {
            btn.addEventListener('click', async (event) => {
                event.stopPropagation();
                event.preventDefault();

                const projectId = btn.dataset.projectId;
                if (!projectId) {
                    return;
                }

                if (!confirmingButtons.has(projectId)) {
                    confirmingButtons.add(projectId);
                    btn.classList.add('scale-125', 'text-status-red');
                    btn.classList.remove('text-text-secondary');

                    setTimeout(() => {
                        if (!confirmingButtons.has(projectId)) {
                            return;
                        }
                        confirmingButtons.delete(projectId);
                        btn.classList.remove('scale-125', 'text-status-red');
                        btn.classList.add('text-text-secondary');
                    }, 3000);
                    return;
                }

                confirmingButtons.delete(projectId);
                btn.classList.remove('scale-125', 'text-status-red');
                btn.classList.add('text-text-secondary');

                try {
                    const response = await fetch(`/projects/${projectId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });

                    if (!response.ok) {
                        alert('Unable to delete project.');
                        return;
                    }

                    window.location.reload();
                } catch (error) {
                    alert('Network error while deleting project.');
                }
            });
        });

        document.addEventListener('click', () => {
            confirmingButtons.forEach((projectId) => {
                const btn = document.querySelector(
                    `.project-delete-btn-main[data-project-id="${projectId}"]`
                );
                if (!btn) {
                    return;
                }
                confirmingButtons.delete(projectId);
                btn.classList.remove('scale-125', 'text-status-red');
                btn.classList.add('text-text-secondary');
            });
            confirmingButtons.clear();
        });
    });
</script>
