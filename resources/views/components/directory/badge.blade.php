@props(['variant' => 'neutral'])

<span {{ $attributes->class(['directory-badge', 'directory-badge--emphasis' => $variant === 'emphasis']) }}>
    {{ $slot }}
</span>
