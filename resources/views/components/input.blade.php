@props(['name', 'value' => null, 'type' => 'text'])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $slot }}
    </label>

    @if ($type === 'textarea')
        <textarea class="form-control @error($name) is-invalid @enderror"
                  rows="7" name="{{ $name }}"
                  id="{{ $name }}">{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}"
               value="{{ old($name, $value) }}"
               id="{{ $name }}"
               class="form-control @error($name) is-invalid @enderror">
    @endif

    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
