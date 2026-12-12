@props(['label', 'name', 'hint' => null])

<div {{ $attributes->merge(['class' => '']) }}>
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <p class="mt-1 text-xs text-muted">{{ $hint }}</p>
    @endif
    @error($name) <p class="error-text">{{ $message }}</p> @enderror
</div>
