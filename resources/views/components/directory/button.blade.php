@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php($classes = ['directory-button', 'directory-button--secondary' => $variant === 'secondary'])

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
