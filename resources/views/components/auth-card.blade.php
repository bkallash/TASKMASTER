<div class="bg-surface border border-border-subtle">
    <div class="p-container-padding border-b border-border-subtle">
        <h1 class="font-headline-md text-headline-md text-primary tracking-tighter mb-1">
            {{ $title }}
        </h1>
        <p class="font-label-mono text-label-mono text-text-secondary">
            {{ $subtitle }}
        </p>
    </div>

    <div class="p-container-padding">
        {{ $slot }}
    </div>
</div>
