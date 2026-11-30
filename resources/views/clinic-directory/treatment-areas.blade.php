<section id="tedavi-alanlari" @class([
    'treatment-directory',
    'treatment-directory--featured' => $featured,
    'medloby-container public-section' => ! $featured,
]) aria-labelledby="treatment-areas-title" tabindex="-1">
    <h2 id="treatment-areas-title" class="public-heading">Tedavi alanları</h2>
    <div class="treatment-areas">
        @foreach ([
            ['Diş', 'Diş tedavileri', 'medloby-clinic-guide-small.webp'],
            ['Saç ekimi', 'Saç ekimi', 'medloby-hair-consultation.webp'],
        ] as [$filter, $title, $photo])
            <a href="{{ route('home', ['tedavi' => $filter]) }}#klinikler" class="treatment-area">
                <span class="treatment-name">{{ $title }}</span>
                <span class="treatment-arrow" aria-hidden="true">→</span>
                @if ($featured)
                    <img class="treatment-photo" src="{{ asset('images/'.$photo) }}" width="640" height="480" decoding="async" alt="">
                @endif
            </a>
        @endforeach
    </div>
    <a class="public-link treatment-package-link" href="{{ route('package-offers') }}#katalog">Tedavi paketlerini incele</a>
</section>
