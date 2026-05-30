@php
    $navigationItems = [
        [
            'label' => 'TODAY',
            'href' => route('today'),
            'icon' => 'today',
            'active' => ['today'],
        ],
        [
            'label' => 'UPCOMING',
            'href' => route('upcoming'),
            'icon' => 'calendar_month',
            'active' => ['upcoming'],
        ],
        [
            'label' => 'PROJECTS',
            'href' => route('projects.index'),
            'icon' => 'folder_open',
            'active' => ['projects.*'],
        ],
        [
            'label' => 'LOGS',
            'href' => route('logs'),
            'icon' => 'terminal',
            'active' => ['logs'],
        ],
    ];

    $utilityItems = [
        [
            'label' => 'SETTINGS',
            'href' => route('settings'),
            'icon' => 'settings',
            'active' => ['settings'],
        ],
    ];
@endphp

<aside
    {{ $attributes->merge(['class' => 'w-sidebar-width flex flex-col bg-surface border-r border-border-subtle z-40']) }}>
    <div class="p-5 border-b border-border-subtle">
        <div class="flex items-center gap-3">
            <div
                class="w-9 h-9 bg-surface-container-highest border border-border-subtle flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-xl">terminal</span>
            </div>
            <div>
                <h3 class="font-headline-sm text-headline-sm leading-tight">ROOT_USER</h3>
                <p class="font-label-mono text-label-mono text-text-secondary">LVL_4_ACCESS</p>
            </div>
        </div>
    </div>
    <nav class="flex-1 py-3 overflow-y-auto custom-scrollbar">
        <div class="px-2 space-y-0.5">
            @foreach ($navigationItems as $item)
                @php
                    $isActive = request()->routeIs(...$item['active']);
                    $linkClasses = $isActive
                        ? 'bg-primary text-background font-bold'
                        : 'text-text-secondary hover:text-primary hover:bg-surface-container-high transition-all duration-75';
                @endphp
                <a class="{{ $linkClasses }} px-4 py-2 flex items-center gap-3 font-label-mono text-label-mono"
                    href="{{ $item['href'] }}" @if ($isActive) aria-current="page" @endif>
                    <span class="material-symbols-outlined text-xl"
                        @if ($isActive) style="font-variation-settings: 'FILL' 1;" @endif>{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
    <button
        class="mx-4 my-4 border border-status-green text-status-green font-label-mono text-label-mono py-2 flex items-center justify-center gap-2 hover:bg-status-green hover:text-background transition-all"
        data-task-create-url="{{ route('task.create') }}" id="openTaskCreateModal" type="button">
        <span class="material-symbols-outlined text-sm">add</span> NEW_TASK
    </button>
    <div class="p-4 border-t border-border-subtle bg-surface-container-low">
        <div class="flex flex-col gap-2">
            @foreach ($utilityItems as $item)
                @php
                    $isActive = request()->routeIs(...$item['active']);
                    $linkClasses = $isActive ? 'text-primary' : 'text-text-secondary hover:text-primary';
                @endphp
                <a class="{{ $linkClasses }} flex items-center gap-3 font-label-mono text-label-mono"
                    href="{{ $item['href'] }}" @if ($isActive) aria-current="page" @endif>
                    <span class="material-symbols-outlined text-lg"
                        @if ($isActive) style="font-variation-settings: 'FILL' 1;" @endif>{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a class="text-text-secondary flex items-center gap-3 font-label-mono text-label-mono hover:text-status-red"
                href="#">
                <span class="material-symbols-outlined text-lg" data-icon="logout">logout</span> LOGOUT [▲]
            </a>
        </div>
    </div>
</aside>

<div class="fixed inset-0 z-50 hidden" id="taskCreateModal" aria-hidden="true">
    <div class="absolute inset-0 bg-black/70" id="taskCreateModalBackdrop"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4 md:p-8">
        <div class="relative w-full max-w-4xl h-[85vh] bg-background border border-border-subtle">
            <button
                class="absolute top-3 right-3 z-10 border border-border-subtle px-2 py-1 text-text-secondary hover:text-primary hover:border-primary transition-colors"
                id="closeTaskCreateModal" type="button" aria-label="Close new task modal">
                <span class="material-symbols-outlined text-base">close</span>
            </button>
            <iframe class="w-full h-full" id="taskCreateFrame" title="Create task form"></iframe>
        </div>
    </div>
</div>

<script>
    (() => {
        const openButton = document.getElementById('openTaskCreateModal');
        const modal = document.getElementById('taskCreateModal');
        const frame = document.getElementById('taskCreateFrame');
        const closeButton = document.getElementById('closeTaskCreateModal');
        const backdrop = document.getElementById('taskCreateModalBackdrop');
        const createUrl = openButton?.dataset.taskCreateUrl;

        if (!openButton || !modal || !frame || !closeButton || !backdrop || !createUrl) {
            return;
        }

        const openModal = () => {
            frame.src = createUrl;
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            frame.src = 'about:blank';
            document.body.classList.remove('overflow-hidden');
        };

        openButton.addEventListener('click', openModal);
        closeButton.addEventListener('click', closeModal);
        backdrop.addEventListener('click', closeModal);

        window.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        window.addEventListener('message', (event) => {
            if (event.origin !== window.location.origin) {
                return;
            }

            const messageType = event.data?.type;
            if (messageType === 'close-new-task-modal') {
                closeModal();
                return;
            }

            if (messageType === 'task-created') {
                closeModal();
                window.location.reload();
            }
        });
    })();
</script>
