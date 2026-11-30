<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $clinic->name }} klinik ve şube bilgilerini, tedavileri ve randevu seçeneklerini Medloby’de inceleyin.">
        <link rel="canonical" href="{{ app(\App\Services\PublicWebsite::class)->url('clinics.show', ['clinic' => $clinic->slug]) }}">
        <title>{{ $clinic->name }} | Medloby</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="directory-ui">
        <a href="#icerik" class="medloby-skip">İçeriğe geç</a>
        <x-public-header />

        @php
            $bookingBranch = $branches->first(fn ($branch) => $bookable->contains($branch->id));
            $cities = $branches->pluck('city')->filter()->unique();
        @endphp
        <main id="icerik" tabindex="-1">
            <header class="clinic-profile-head">
                <div class="medloby-container public-section">
                    <nav aria-label="Sayfa konumu">
                        <ol class="profile-breadcrumbs">
                            <li><a class="public-link" href="{{ route('home', ['q' => '']) }}#klinikler">Klinik rehberi</a></li>
                            <li aria-hidden="true">/</li>
                            <li aria-current="page">{{ $clinic->name }}</li>
                        </ol>
                    </nav>
                    <div class="clinic-profile-heading">
                        <div>
                            <h1>{{ $clinic->name }}</h1>
                            <p>{{ $branches->count() }} şube @if ($cities->isNotEmpty()) · {{ $cities->join(', ') }} @endif</p>
                        </div>
                        <div class="profile-actions">
                            @if ($bookingBranch)
                                <x-directory.button :href="'#sube-'.$bookingBranch->id">Randevu seçeneklerini gör</x-directory.button>
                            @else
                                <x-directory.button href="#subeler">Şubeleri incele</x-directory.button>
                            @endif
                            @if ($hasPackages)
                                <x-directory.button :href="route('package-offers', ['clinic' => $clinic->slug]).'#katalog'" variant="secondary">Kliniğin paketlerini incele</x-directory.button>
                            @endif
                        </div>
                    </div>

                    @include('clinic-directory.contact-links', ['links' => $clinicContact, 'label' => 'Klinik iletişimi'])
                </div>
            </header>

            <div @class(['medloby-container public-section profile-layout', 'profile-layout--multiple' => $branches->count() > 1])>
                @if ($branches->count() > 1)
                    <nav class="profile-branch-nav" aria-labelledby="profile-branch-nav-title">
                        <h2 id="profile-branch-nav-title">Şubeye git</h2>
                        <ul>
                            @foreach ($branches as $branch)
                                <li>
                                    <a class="public-link" href="#sube-{{ $branch->id }}">{{ $branch->name }}</a>
                                    @if ($branch->district || $branch->city)
                                        <p>{{ implode(' / ', array_filter([$branch->district, $branch->city])) }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endif

                <section id="subeler" aria-labelledby="clinic-branches-title" tabindex="-1" class="profile-branches">
                    <h2 id="clinic-branches-title" class="public-heading">Şubeler ve randevular</h2>
                    @foreach ($branches as $branch)
                        @php($canBook = $bookable->contains($branch->id))
                        <article id="sube-{{ $branch->id }}" tabindex="-1" class="clinic-branch-card">
                            <header class="clinic-branch-heading">
                                <div>
                                    <h3>{{ $branch->name }}</h3>
                                    @if ($branch->district || $branch->city)
                                        <p>{{ implode(' / ', array_filter([$branch->district, $branch->city])) }}</p>
                                    @endif
                                    @if ($branch->address)
                                        <p>{{ $branch->address }}</p>
                                    @endif
                                </div>
                                <div class="clinic-branch-booking">
                                    <p @class(['clinic-availability', 'clinic-availability--open' => $canBook])>
                                        {{ $canBook ? 'Çevrimiçi randevu açık' : 'Çevrimiçi randevu kapalı.' }}
                                    </p>
                                    @if ($canBook)
                                        <x-directory.button :href="route('package-offers').'#randevu-al/'.$branch->id" aria-label="{{ $branch->name }} için randevu al">Randevu al</x-directory.button>
                                    @endif
                                </div>
                            </header>

                            @include('clinic-directory.contact-links', ['links' => $branchContacts[$branch->id], 'label' => $branch->name.' iletişimi'])

                            @if ($branch->treatments->isNotEmpty())
                                <div class="clinic-branch-section">
                                    <h4>Tedaviler</h4>
                                    <ul class="clinic-treatment-list">
                                        @foreach ($branch->treatments as $treatment)
                                            <li><x-directory.badge>{{ $treatment->name }}</x-directory.badge></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($roster[$branch->id]->isNotEmpty())
                                <div class="clinic-branch-section">
                                    <h4>Hekimler</h4>
                                    <ul class="clinic-doctors">
                                        @foreach ($roster[$branch->id] as $doctor)
                                            <li>
                                                <div>
                                                    <p class="clinic-doctor-name">{{ $doctor['name'] }}</p>
                                                    @if ($doctor['specialty'])
                                                        <p>{{ $doctor['specialty'] }}</p>
                                                    @endif
                                                    @if ($doctor['treatments'] !== '')
                                                        <p>{{ $doctor['treatments'] }}</p>
                                                    @endif
                                                </div>
                                                @if ($doctor['bookable'])
                                                    <x-directory.button :href="route('package-offers').'#randevu-al/'.$branch->id.'/'.$doctor['id']"
                                                        variant="secondary" aria-label="Bu hekimden randevu al. {{ $branch->name }} · {{ $doctor['name'] }}">Bu hekimden randevu al</x-directory.button>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($socialLinks[$branch->id]->isNotEmpty())
                                <div class="clinic-branch-section">
                                    <h4>Sosyal medya</h4>
                                    <ul class="flex flex-wrap gap-x-4 gap-y-2">
                                        @foreach ($socialLinks[$branch->id] as $account)
                                            <li class="min-w-0 break-words">
                                                <a href="{{ $account->profile_url }}" target="_blank" rel="ugc noopener noreferrer"
                                                   class="public-link">{{ $account->page_name ?: ucfirst($account->platform) }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </section>
            </div>
        </main>

        @include('clinic-directory.footer')
    </body>
</html>
