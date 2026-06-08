@props([
    'storeUrl',
])

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const quickTaskInput = document.getElementById('quickTaskInput');
        const quickTaskAdd = document.getElementById('quickTaskAdd');
        const storeUrl = @json($storeUrl);

        const submitQuickTask = async () => {
            if (!quickTaskInput) {
                return;
            }

            const title = quickTaskInput.value.trim();
            if (!title) {
                return;
            }

            const now = new Date();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const today = `${now.getFullYear()}-${month}-${day}`;

            const formData = new FormData();
            formData.append('title', title);
            formData.append('priority', 'MED');
            formData.append('due_date', today);
            formData.append('due_time', '00:00');

            try {
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    return;
                }

                quickTaskInput.value = '';
                window.location.reload();
            } catch (error) {
                return;
            }
        };

        quickTaskAdd?.addEventListener('click', submitQuickTask);
        quickTaskInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                submitQuickTask();
            }
        });
    });
</script>
