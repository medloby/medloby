@props(['label' => 'Medloby'])

<a href="{{ route('home') }}" {{ $attributes->class(['medloby-brand']) }}>
    <svg width="34" height="34" viewBox="0 0 34 34" fill="none" aria-hidden="true" focusable="false">
        <rect width="34" height="34" rx="8" fill="currentColor"/>
        <path d="M8 23.5v-8a4.5 4.5 0 0 1 9 0v3a4.5 4.5 0 0 0 9 0v-8M8 18.5a4.5 4.5 0 0 0 9 0v-3a4.5 4.5 0 0 1 9 0v8" stroke="var(--medloby-brand-mark, white)" stroke-width="1.65" stroke-linecap="round"/>
    </svg>
    <span>{{ $label }}</span>
</a>
