<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');

        if (!mobileMenuBtn || !sidebar) {
            return;
        }

        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            const icon = mobileMenuBtn.querySelector('.material-symbols-outlined');
            if (!icon) {
                return;
            }
            icon.textContent = sidebar.classList.contains('-translate-x-full') ? 'menu' : 'close';
        });
    });
</script>
