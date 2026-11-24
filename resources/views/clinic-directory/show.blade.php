<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $clinic->name }} klinik ve şube bilgilerini, tedavileri ve randevu seçeneklerini Medloby’de inceleyin.">
        <link rel="canonical" href="{{ app(\App\Services\PublicWebsite::class)->url('clinics.show', ['clinic' => $clinic->slug]) }}">
        <title>{{ $clinic->name }} | Medloby</title>
        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="medloby-public">
        <a href="#icerik" class="medloby-skip">İçeriğe geç</a>
        <x-public-header />
        <main id="icerik" tabindex="-1">
            <header class="clinic-profile-head">
                <div class="medloby-container public-section grid gap-5">
                    <nav aria-label="Sayfa konumu">
                        <ol class="flex flex-wrap items-center gap-2 text-sm">
                            <li><a class="medloby-link" href="{{ route('home', ['q' => '']) }}#klinikler">Klinik rehberi</a></li>
                            <li aria-hidden="true">/</li>
                            <li aria-current="page" class="medloby-muted break-words">{{ $clinic->name }}</li>
                        </ol>
                    </nav>
                    <h1 class="clinic-profile-title">{{ $clinic->name }}</h1>
                    <p class="medloby-muted">{{ $branches->count() }} şube
                        @if ($branches->pluck('city')->filter()->isNotEmpty())
                            · {{ $branches->pluck('city')->filter()->unique()->join(', ') }}
                        @endif
                    </p>
                    @include('clinic-directory.contact-links', ['links' => $clinicContact, 'label' => 'Klinik iletişimi'])
                    <div class="flex flex-wrap gap-2">
                        <a href="#subeler" class="offer-button">{{ $bookable->isNotEmpty() ? 'Randevu seçeneklerini gör' : 'Şubeleri incele' }}</a>
                        @if ($hasPackages)
                            <a href="{{ route('package-offers', ['clinic' => $clinic->slug]) }}#katalog" class="offer-button offer-button-secondary">Kliniğin paketlerini incele</a>
                        @endif
                    </div>
                </div>
            </header>
            <section id="subeler" class="medloby-container public-section grid gap-5" aria-labelledby="clinic-branches-title" tabindex="-1">
                <h2 id="clinic-branches-title" class="public-heading">Şubeler</h2>
                <div class="grid items-start gap-4 md:grid-cols-2">
                    @foreach ($branches as $branch)
                        <article id="sube-{{ $branch->id }}" tabindex="-1" class="medloby-surface clinic-branch-card">
                            <div class="grid gap-1 break-words">
                                <h3 class="text-xl font-semibold tracking-tight">{{ $branch->name }}</h3>
                                <span class="medloby-chip mt-1">{{ $bookable->contains($branch->id) ? 'Çevrimiçi randevu açık' : 'Çevrimiçi randevu kapalı.' }}</span>
                                @if ($branch->district || $branch->city)
                                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ implode(' / ', array_filter([$branch->district, $branch->city])) }}</p>
                                @endif
                                @if ($branch->address)
                                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ $branch->address }}</p>
                                @endif
                            </div>
                            @include('clinic-directory.contact-links', ['links' => $branchContacts[$branch->id], 'label' => $branch->name.' iletişimi'])
                            @if ($branch->treatments->isNotEmpty())
                                <div class="grid gap-1 break-words">
                                    <h4 class="text-sm font-semibold">Tedaviler</h4>
                                    <ul class="flex flex-wrap gap-1.5">
                                        @foreach ($branch->treatments as $treatment)
                                            <li class="medloby-chip">{{ $treatment->name }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if ($roster[$branch->id]->isNotEmpty())
                                <div class="grid gap-2">
                                    <h4 class="text-sm font-semibold">Hekimler</h4>
                                    <ul class="grid divide-y divide-slate-200 rounded-xl border border-slate-200 px-3 dark:divide-slate-700 dark:border-slate-700">
                                        @foreach ($roster[$branch->id] as $doctor)
                                            <li class="grid min-w-0 gap-2 py-3">
                                                <div class="grid gap-1 break-words text-sm">
                                                    <p class="font-semibold">{{ $doctor['name'] }}</p>
                                                    @if ($doctor['specialty'])
                                                        <p class="text-slate-600 dark:text-slate-300">{{ $doctor['specialty'] }}</p>
                                                    @endif
                                                    @if ($doctor['treatments'] !== '')
                                                        <p class="text-slate-600 dark:text-slate-300">{{ $doctor['treatments'] }}</p>
                                                    @endif
                                                </div>
                                                @if ($doctor['bookable'])
                                                    <a href="{{ route('package-offers') }}#randevu-al/{{ $branch->id }}/{{ $doctor['id'] }}" aria-label="Bu hekimden randevu al. {{ $branch->name }} · {{ $doctor['name'] }}" class="offer-button offer-button-secondary justify-self-start">Bu hekimden randevu al</a>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if ($socialLinks[$branch->id]->isNotEmpty())
                                <div class="grid gap-2">
                                    <h4 class="text-sm font-semibold">Sosyal medya</h4>
                                    <ul class="flex min-w-0 flex-wrap gap-x-4 gap-y-2 text-sm">
                                        @foreach ($socialLinks[$branch->id] as $account)
                                            <li class="min-w-0 break-words">
                                                <a href="{{ $account->profile_url }}" target="_blank" rel="ugc noopener noreferrer" class="font-semibold text-teal-800 underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 dark:text-teal-300">{{ $account->page_name ?: ucfirst($account->platform) }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if ($bookable->contains($branch->id))
                                <a href="{{ route('package-offers') }}#randevu-al/{{ $branch->id }}" aria-label="{{ $branch->name }} için randevu al" class="offer-button justify-self-start">Randevu al</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        </main>
        @include('clinic-directory.footer')
    </body>
</html>
