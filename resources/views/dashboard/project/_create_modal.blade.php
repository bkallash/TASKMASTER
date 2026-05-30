<!-- Create Project Modal Partial -->
<div id="create-modal" aria-hidden="true" class="fixed inset-0 z-50 hidden items-center justify-center">
    <div id="create-modal-backdrop" class="absolute inset-0 bg-black/60"></div>
    <div class="relative z-10 w-full max-w-2xl bg-surface border border-border-subtle shadow-2xl">
        <div class="border-b border-border-subtle p-6 flex justify-between items-center">
            <div>
                <h1 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">NEW_PROJECT_INIT
                </h1>
                <p class="font-label-mono text-label-mono text-text-secondary mt-1">
                    SYSTEM://RESOURCES/INITIALIZE_SEQUENCE</p>
            </div>
            <button id="close-create-modal" class="text-text-secondary hover:text-primary">
                <span class="material-symbols-outlined" data-icon="close">close</span>
            </button>
        </div>
        <form class="p-8 space-y-8" method="POST" action="{{ route('projects.store') }}">
            @csrf
            <div class="space-y-2">
                <label class="block font-label-mono text-label-mono text-text-secondary">PROJECT_NAME_STRING</label>
                <input name="name"
                    class="w-full bg-surface-container-lowest border border-border-subtle p-4 font-body-lg text-body-lg text-primary placeholder:text-text-secondary placeholder:opacity-30 focus:border-primary transition-colors"
                    placeholder="e.g. CORE_ENGINE_V2" type="text" required>
            </div>
            <div class="space-y-2">
                <label class="block font-label-mono text-label-mono text-text-secondary">SEQUENCE_DESCRIPTION</label>
                <p class="font-label-mono text-[12px] text-text-secondary mt-1">Writing <span
                        class="font-label-mono text-primary">#tag</span> in the description will add it to project tags.
                </p>
                <textarea name="description"
                    class="w-full bg-surface-container-lowest border border-border-subtle p-3 font-body-sm text-body-sm text-primary placeholder:text-text-secondary placeholder:opacity-30 focus:border-primary transition-colors resize-none"
                    placeholder="Enter high-level operational parameters... (use #tag to add tags)" rows="3"></textarea>
            </div>
            <div class="space-y-3">
            </div>
            <div class="space-y-3">
                <label class="block font-label-mono text-label-mono text-text-secondary">SYSTEM_COLOR_ACCENT</label>
                <div class="flex gap-4">
                    <label class="relative cursor-pointer group">
                        <input checked class="sr-only" name="accent" value="red" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-status-red border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="orange" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-status-orange border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="yellow" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-[#FFD60A] border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="green" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-status-green border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="cyan" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-[#22D3EE] border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="blue" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-status-blue border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="indigo" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-[#6366F1] border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="sr-only" name="accent" value="purple" type="radio">
                        <div
                            class="accent-swatch w-8 h-8 bg-status-purple border-2 border-border-subtle transition-all ring-offset-2 ring-offset-background">
                        </div>
                    </label>
                </div>
            </div>
            <div class="pt-8 border-t border-border-subtle flex flex-col md:flex-row md:justify-end gap-4">
                <button id="cancel-create-modal"
                    class="order-2 md:order-1 px-8 py-3 border border-border-subtle text-text-secondary font-label-mono text-label-mono hover:text-primary hover:border-primary transition-all"
                    type="button">
                    CANCEL
                </button>
                <button
                    class="order-1 md:order-2 px-8 py-3 bg-primary text-background font-bold font-label-mono text-label-mono hover:opacity-90 transition-all flex items-center justify-center gap-2"
                    type="submit">
                    INITIALIZE_PROJECT <span class="opacity-50">_</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Modal open/close handling
    (function() {
        const modal = document.getElementById('create-modal');
        const backdrop = document.getElementById('create-modal-backdrop');
        const openBtn = document.getElementById('open-create-modal');
        const openCta = document.getElementById('open-create-modal-cta');
        const createFirstBtn = document.getElementById('create-first-project-btn');
        const closeBtn = document.getElementById('close-create-modal');
        const cancelBtn = document.getElementById('cancel-create-modal');

        // Accent selection highlight handling
        const accents = modal ? modal.querySelectorAll('input[name="accent"]') : [];

        function initAccentHighlight() {
            if (!accents.length) return;
            accents.forEach(a => {
                a.addEventListener('change', (e) => {
                    accents.forEach(x => x.nextElementSibling.classList.remove('border-white'));
                    if (e.target.checked) e.target.nextElementSibling.classList.add('border-white');
                });
            });
            const checked = modal.querySelector('input[name="accent"]:checked');
            if (checked) checked.nextElementSibling.classList.add('border-white');
        }

        initAccentHighlight();

        function openModal() {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');
            const first = modal.querySelector('input, textarea, button');
            if (first) first.focus();
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');
        }

        if (openBtn) openBtn.addEventListener('click', openModal);
        if (openCta) openCta.addEventListener('click', openModal);
        if (createFirstBtn) createFirstBtn.addEventListener('click', openModal);
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        if (backdrop) backdrop.addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });
    })();
</script>
