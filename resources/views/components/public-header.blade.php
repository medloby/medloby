@props(['home' => false])

@php
    $links = [
        ['Klinik ara', route('home').'#klinik-ara'],
        ['Tedavi alanları', route('home').'#tedavi-alanlari'],
        ['Tedavi paketleri', route('package-offers').'#katalog'],
        ['Klinikler için', route('home').'#klinikler-icin'],
    ];
    $account = route('package-offers').'#gorusmeler';
@endphp

<header class="public-header">
    <div class="medloby-container public-header-inner">
        <x-medloby-brand :aria-current="$home ? 'page' : null" />

        <nav class="public-nav" aria-label="Ana menü">
            @foreach ($links as [$label, $url])
                <a href="{{ $url }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="public-account">
            <a class="public-link" href="{{ $account }}">Hesabıma giriş</a>
        </div>

        <details class="public-menu" data-public-menu>
            <summary class="directory-button directory-button--secondary">
                <span class="public-menu-icon" aria-hidden="true"></span>
                Menü
            </summary>
            <nav aria-label="Mobil ana menü">
                @foreach ($links as [$label, $url])
                    <a href="{{ $url }}">{{ $label }}</a>
                @endforeach
                <x-directory.button :href="$account" variant="secondary">Hesabıma giriş</x-directory.button>
            </nav>
        </details>
    </div>
</header>
