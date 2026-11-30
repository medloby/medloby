<section id="klinikler" class="public-search-section" aria-labelledby="clinic-search-title" tabindex="-1">
    <div class="medloby-container">
        <div class="public-section-heading">
            <h2 id="clinic-search-title">{{ $clinics->total() }} klinik bulundu</h2>
            <div class="flex flex-wrap gap-x-4">
                <a class="public-link" href="#klinik-ara">Aramayı düzenle</a>
                @if ($query !== '' || $name !== '' || $location !== '' || $treatment !== '')
                    <a class="public-link" href="{{ route('home', ['q' => '']) }}#klinikler">Filtreleri temizle</a>
                @endif
            </div>
        </div>
        @if ($query !== '' || $name !== '' || $location !== '' || $treatment !== '')
            <ul class="result-filters" aria-label="Aktif arama filtreleri">
                @foreach (['Arama' => $query, 'Klinik' => $name, 'Konum' => $location, 'Tedavi' => $treatment] as $label => $value)
                    @if ($value !== '')
                        <li>{{ $label }} · {{ $value }}</li>
                    @endif
                @endforeach
            </ul>
        @endif

        @include('clinic-directory.filters')

        <div class="clinic-results">
            @forelse ($clinics as $clinic)
                <article class="clinic-result">
                    <header class="clinic-result-heading">
                        <h3>
                            <a href="{{ route('clinics.show', $clinic->slug) }}">{{ $clinic->name }}</a>
                        </h3>
                        <p>{{ $clinic->branches->count() }} eşleşen şube</p>
                    </header>

                    <ul class="clinic-result-branches">
                        @foreach ($clinic->branches as $branch)
                            <li>
                                <div class="clinic-result-branch">
                                    <a class="public-link" href="{{ route('clinics.show', $clinic->slug) }}#sube-{{ $branch->id }}">{{ $branch->name }}</a>
                                    @if ($branch->district || $branch->city)
                                        <p>{{ implode(' / ', array_filter([$branch->district, $branch->city])) }}</p>
                                    @endif
                                    @if ($branch->treatments->isNotEmpty())
                                        <p>{{ $branch->treatments->take(3)->pluck('name')->join(', ') }}@if ($branch->treatments->count() > 3) · +{{ $branch->treatments->count() - 3 }} tedavi @endif</p>
                                    @endif
                                </div>
                                @if ($bookable->contains($branch->id))
                                    <x-directory.button :href="route('package-offers').'#randevu-al/'.$branch->id" variant="secondary" aria-label="{{ $branch->name }} için randevu al">Randevu al</x-directory.button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </article>
            @empty
                <div class="clinic-empty">
                    <h3>Aramanıza uygun klinik bulunamadı.</h3>
                    <p>Farklı bir tedavi ya da konumla arayın veya filtreleri temizleyin.</p>
                </div>
            @endforelse
        </div>
        @if ($clinics->hasPages())
            {{ $clinics->links('clinic-directory.pagination') }}
        @endif
    </div>
</section>
