<section id="klinikler" class="public-band" aria-labelledby="clinic-search-title" tabindex="-1">
    <div class="medloby-container public-section">
        <details class="clinic-filters" @if ($clinics !== null || $errors->any()) open @endif>
            <summary>Arama filtreleri</summary>
            <form action="{{ route('home') }}#klinikler" method="get" role="search" aria-label="Klinik arama filtreleri" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto]">
                @if ($query !== '')
                    <input type="hidden" name="q" value="{{ $query }}">
                @endif
                <label class="offer-field">
                    Klinik veya şube adı
                    <input name="klinik" type="search" class="offer-control" maxlength="100" value="{{ $name }}" @error('klinik') aria-invalid="true" aria-describedby="clinic-search-error" @enderror>
                </label>
                <label class="offer-field">
                    İl veya ilçe
                    <input name="konum" type="search" class="offer-control" maxlength="100" value="{{ $location }}" @error('konum') aria-invalid="true" aria-describedby="clinic-search-error" @enderror>
                </label>
                <label class="offer-field">
                    Tedavi veya branş adı
                    <input name="tedavi" type="search" class="offer-control" maxlength="100" value="{{ $treatment }}" @error('tedavi') aria-invalid="true" aria-describedby="clinic-search-error" @enderror>
                </label>
                <button type="submit" class="offer-button">Klinikleri ara</button>
            </form>
        </details>
        @if ($errors->hasAny(['q', 'klinik', 'konum', 'tedavi']))
            <p id="clinic-search-error" role="alert" class="mt-3 text-sm text-rose-800 dark:text-rose-300">Her arama alanına en fazla 100 karakter girin.</p>
        @endif

        @if ($clinics !== null)
            <div class="public-section-heading mt-7">
                <h2 id="clinic-search-title">{{ $clinics->total() }} klinik bulundu</h2>
                @if ($query !== '' || $name !== '' || $location !== '' || $treatment !== '')
                    <a class="medloby-link" href="{{ route('home', ['q' => '']) }}#klinikler">Filtreleri temizle</a>
                @endif
            </div>
            @if ($query !== '' || $name !== '' || $location !== '' || $treatment !== '')
                <ul class="mb-4 flex flex-wrap gap-2" aria-label="Aktif arama filtreleri">
                    @foreach (['Arama' => $query, 'Klinik' => $name, 'Konum' => $location, 'Tedavi veya branş' => $treatment] as $label => $value)
                        @if ($value !== '')
                            <li class="medloby-chip">{{ $label }} · {{ $value }}</li>
                        @endif
                    @endforeach
                </ul>
            @endif
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($clinics as $clinic)
                    <article class="medloby-surface clinic-result">
                        <h3 class="break-words text-xl font-semibold tracking-tight">
                            <a href="{{ route('clinics.show', $clinic->slug) }}" class="medloby-link">{{ $clinic->name }}</a>
                        </h3>
                        <ul class="grid divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach ($clinic->branches as $branch)
                                <li class="grid gap-1.5 py-3 text-sm break-words">
                                    <a href="{{ route('clinics.show', $clinic->slug) }}#sube-{{ $branch->id }}" class="medloby-link w-fit">{{ $branch->name }}</a>
                                    @if ($branch->district || $branch->city)
                                        <p class="medloby-muted">{{ implode(' / ', array_filter([$branch->district, $branch->city])) }}</p>
                                    @endif
                                    @if ($branch->treatments->isNotEmpty())
                                        <p class="medloby-muted">{{ $branch->treatments->take(3)->pluck('name')->join(', ') }}@if ($branch->treatments->count() > 3) · +{{ $branch->treatments->count() - 3 }} tedavi @endif</p>
                                    @endif
                                    @if ($bookable->contains($branch->id))
                                        <a href="{{ route('package-offers') }}#randevu-al/{{ $branch->id }}" aria-label="{{ $branch->name }} için randevu al" class="offer-button offer-button-secondary mt-1 justify-self-start">Randevu al</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @empty
                    <div class="medloby-empty md:col-span-2 xl:col-span-3">
                        <p class="font-semibold">Aramanıza uygun klinik bulunamadı.</p>
                        <p class="mt-1 medloby-muted">Farklı bir tedavi, il veya ilçe ile aramayı deneyin.</p>
                    </div>
                @endforelse
            </div>
            @if ($clinics->hasPages())
                <div class="mt-6">{{ $clinics->links() }}</div>
            @endif
        @else
            <h2 id="clinic-search-title" class="sr-only">Klinik arama filtreleri</h2>
        @endif
    </div>
</section>
