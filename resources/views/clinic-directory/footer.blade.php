<footer class="public-footer">
    <div class="medloby-container">
        <div class="public-footer-grid">
            <div>
                <x-medloby-brand />
                <p>Klinikleri, tedavileri ve randevu seçeneklerini keşfedin.</p>
            </div>

            <nav aria-labelledby="footer-visit-title">
                <h2 id="footer-visit-title">Medloby</h2>
                <ul>
                    <li><a href="{{ route('home') }}#klinik-ara">Klinik ara</a></li>
                    <li><a href="{{ route('home') }}#tedavi-alanlari">Tedavi alanları</a></li>
                    <li><a href="{{ route('package-offers') }}#katalog">Tedavi paketleri</a></li>
                    <li><a href="{{ route('package-offers') }}#clinic-registration">Klinik başvurusu</a></li>
                    <li><a href="{{ route('package-offers') }}#gorusmeler">Yardım ve destek</a></li>
                </ul>
            </nav>

            <nav id="politikalar" aria-labelledby="policies-title">
                <h2 id="policies-title">Politikalar</h2>
                <ul class="public-policy-list">
                    @foreach (config('medloby.policy_pages') as $policy => $title)
                        <li><a href="{{ route('policies.show', $policy) }}">{{ $title }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
        @include('privacy.footer-links')
    </div>
</footer>
