@props(['home' => false])

@php
    $links = [
        'klinik-ara' => 'Klinik ara',
        'tedavi-alanlari' => 'Tedavi alanları',
        'nasil-calisir' => 'Nasıl çalışır?',
        'klinikler-icin' => 'Klinikler için',
    ];
@endphp

<header class="public-header">
    <div class="medloby-container public-header-inner">
        <x-medloby-brand :aria-current="$home ? 'page' : null" />
        <nav class="public-nav" aria-label="Ana menü">
            @foreach ($links as $target => $label)
                <a href="{{ $home ? '' : route('home') }}#{{ $target }}">{{ $label }}</a>
            @endforeach
        </nav>
        <a class="offer-button offer-button-secondary public-account" href="{{ route('package-offers') }}#gorusmeler">Hesabıma giriş</a>
        <details class="public-menu">
            <summary class="offer-button offer-button-secondary">Menü</summary>
            <nav aria-label="Mobil ana menü">
                @foreach ($links as $target => $label)
                    <a href="{{ $home ? '' : route('home') }}#{{ $target }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('package-offers') }}#gorusmeler">Hesabıma giriş</a>
            </nav>
        </details>
    </div>
</header>
