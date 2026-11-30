@props(['label', 'name', 'id' => null, 'type' => 'text', 'hint' => null, 'error' => null])

@php
    $id ??= $name;
    $describedBy = implode(' ', array_filter([
        $attributes->get('aria-describedby'),
        filled($hint) ? $id.'-hint' : null,
        filled($error) ? $id.'-error' : null,
    ]));
    $inputAttributes = $attributes->except('aria-describedby')->class(['directory-input']);

    if (filled($error)) {
        $inputAttributes = $inputAttributes->except('aria-invalid')->merge(['aria-invalid' => 'true']);
    }
@endphp

<div class="directory-field">
    <label for="{{ $id }}" class="directory-field__label">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
           @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
           {{ $inputAttributes }}>
    @if (filled($hint))
        <p id="{{ $id }}-hint" class="directory-field__hint">{{ $hint }}</p>
    @endif
    @if (filled($error))
        <p id="{{ $id }}-error" class="directory-field__error">{{ $error }}</p>
    @endif
</div>
