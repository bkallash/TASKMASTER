<div class="space-y-2">
    <label class="block font-label-mono text-label-mono text-text-secondary uppercase" for="{{ $name }}">
        {{ $label }}
    </label>
    <div class="relative">
        @if ($icon ?? false)
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-text-secondary pointer-events-none">
                <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
            </span>
        @endif
        <input type="{{ $type ?? 'text' }}" id="{{ $name }}" name="{{ $name }}"
            class="w-full bg-[#0A0A0A] border border-border-subtle text-primary font-label-mono text-label-mono {{ $icon ? 'pl-10' : 'pl-3' }} pr-3 py-3 transition-colors focus:border-primary focus:outline-none placeholder:text-text-secondary/50 @error($name) border-status-red @enderror"
            placeholder="{{ $placeholder ?? '' }}" value="{{ old($name) }}" {{ $attributes }}>
    </div>
    @error($name)
        <span class="block font-label-mono text-label-mono text-status-red">{{ $message }}</span>
    @enderror
</div>
