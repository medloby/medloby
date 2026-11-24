<footer class="public-footer">
    <div class="medloby-container grid gap-7 py-9">
        <div class="grid gap-7 md:grid-cols-[minmax(11rem,0.75fr)_2fr]">
            <div class="grid content-start gap-3">
                <x-medloby-brand />
                <a href="{{ route('package-offers') }}#gorusmeler" class="medloby-link w-fit">Yardım ve destek</a>
            </div>
            <nav id="politikalar" aria-labelledby="policies-title">
                <h2 id="policies-title" class="mb-3 font-semibold">Politikalar</h2>
                <ul class="grid gap-x-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach (config('medloby.policy_pages') as $policy => $title)
                        <li><a class="medloby-link inline-flex min-h-9 items-center" href="{{ route('policies.show', $policy) }}">{{ $title }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
        @include('privacy.footer-links')
    </div>
</footer>
