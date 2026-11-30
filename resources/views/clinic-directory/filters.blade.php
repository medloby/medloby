<details class="clinic-filters" @if ($name !== '' || $treatment !== '' || $errors->hasAny(['klinik', 'konum', 'tedavi'])) open @endif>
    <summary>Arama filtreleri</summary>
    <form action="{{ route('home') }}#klinikler" method="get" role="search" aria-label="Klinik arama filtreleri" class="clinic-filter-form">
        @if ($query !== '')
            <input type="hidden" name="q" value="{{ $query }}">
        @endif
        <x-directory.input id="filter-clinic" name="klinik" type="search" label="Klinik veya şube adı" maxlength="100"
            :value="$name" :error="$errors->first('klinik')" />
        <x-directory.input id="filter-location" name="konum" type="search" label="İl veya ilçe" maxlength="100"
            :value="$location" :error="$errors->first('konum')" />
        <x-directory.input id="filter-treatment" name="tedavi" type="search" label="Tedavi veya branş adı" maxlength="100"
            :value="$treatment" :error="$errors->first('tedavi')" />
        <x-directory.button type="submit" variant="secondary">Filtreleri uygula</x-directory.button>
    </form>
</details>
