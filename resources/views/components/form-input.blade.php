<div class="form-group">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input 
        type="{{ $type ?? 'text' }}" 
        id="{{ $name }}"
        name="{{ $name }}" 
        class="form-control @error($name) is-invalid @enderror"
        placeholder="{{ $placeholder ?? '' }}"
        value="{{ old($name) }}"
        @if(in_array($name, ['email', 'password', 'password_confirmation'])) required @endif
        {{ $attributes }}
    >
    @error($name)
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>