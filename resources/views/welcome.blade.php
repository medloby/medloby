<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Medloby’de klinik, konum ve tedavi arayın. Kliniklerin şubelerini, hekimlerini ve randevu seçeneklerini inceleyin.">
        <title>{{ $clinics === null ? 'Medloby | Klinik rehberi ve randevu' : 'Klinik araması | Medloby' }}</title>
        <link rel="canonical" href="{{ app(\App\Services\PublicWebsite::class)->url('home') }}">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="directory-ui">
        <a href="#icerik" class="medloby-skip">İçeriğe geç</a>
        <x-public-header :home="true" />

        <main id="icerik" tabindex="-1">
            <section id="klinik-ara" @class(['public-hero', 'public-hero--results' => $clinics !== null]) aria-labelledby="welcome-title" tabindex="-1">
                <div class="medloby-container public-hero-inner">
                    <div class="public-hero-content">
                        @if ($clinics === null)
                            <h1 id="welcome-title" class="public-title">Tedaviniz için klinik bulun</h1>
                            <p class="public-intro">Diş tedavisi ve saç ekimi için klinikleri araştırın. Şubeleri, hekimleri ve randevu seçeneklerini inceleyin.</p>
                        @else
                            <h1 id="welcome-title" class="public-title">Klinik araması</h1>
                        @endif

                        <form action="{{ route('home') }}#klinikler" method="get" role="search" aria-label="Klinik ve tedavi arama" class="hero-search">
                            @if ($name !== '')
                                <input type="hidden" name="klinik" value="{{ $name }}">
                            @endif
                            @if ($treatment !== '')
                                <input type="hidden" name="tedavi" value="{{ $treatment }}">
                            @endif
                            <x-directory.input id="clinic-query" name="q" type="search" label="Klinik veya tedavi" maxlength="100"
                                :value="$query" placeholder="Örn. diş temizliği" :error="$errors->first('q')" />
                            <x-directory.input id="clinic-location" name="konum" type="search" label="İl veya ilçe" maxlength="100"
                                :value="$location" placeholder="Örn. Kadıköy" :error="$errors->first('konum')" />
                            <x-directory.button type="submit">
                                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    <circle cx="10.5" cy="10.5" r="6.5" />
                                    <path d="m16 16 4 4" />
                                </svg>
                                Klinik ara
                            </x-directory.button>
                        </form>

                        @if ($clinics === null)
                            <div id="klinikler" class="hero-search-options">
                                @include('clinic-directory.filters')
                                <a class="public-link" href="{{ route('home', ['q' => '']) }}#klinikler">Tüm klinikleri gör</a>
                            </div>
                        @endif
                    </div>

                    @if ($clinics === null)
                        @include('clinic-directory.treatment-areas', ['featured' => true])
                    @endif
                </div>
            </section>

            @if ($clinics !== null)
                @include('clinic-directory.search')
                @include('clinic-directory.treatment-areas', ['featured' => false])
            @endif

            <section id="nasil-calisir" class="public-band" aria-labelledby="how-title">
                <div class="medloby-container public-section">
                    <h2 id="how-title" class="public-heading">Medloby nasıl çalışır?</h2>
                    <ol class="how-steps">
                        <li><h3>Klinik veya tedavi ara</h3><p>Konuma ve tedaviye göre arayın. Kliniklerin şubelerini ve hekimlerini inceleyin.</p></li>
                        <li><h3>Seçenekleri değerlendir</h3><p>Randevuya açık bir şube seçin veya bir tedavi paketi için klinikle görüşün.</p></li>
                        <li><h3>Sürecini takip et</h3><p>Görüşmelerinizi, tekliflerinizi ve randevularınızı hesabınızda görün.</p></li>
                    </ol>
                    <p class="public-note">Medloby, hastalar ile klinikleri buluşturan bir yazılım platformudur. Sağlık hizmeti ve tıbbi kararlar ilgili sağlık kuruluşunun sorumluluğundadır.</p>
                </div>
            </section>

            <section id="klinikler-icin" class="medloby-container public-section" aria-labelledby="clinics-for-title" tabindex="-1">
                <div class="public-clinics">
                    <div>
                        <h2 id="clinics-for-title" class="public-heading">Klinikler için Medloby</h2>
                        <p>Şubelerinizi, randevularınızı, hasta görüşmelerinizi ve finansal kayıtlarınızı klinik hesabınızdan yönetin.</p>
                    </div>
                    <x-directory.button :href="route('package-offers').'#clinic-registration'">Klinik başvurusu yap</x-directory.button>
                </div>
            </section>

            <section class="medloby-container public-section public-faq-section" aria-labelledby="faq-title">
                <h2 id="faq-title" class="public-heading">Sık sorulan sorular</h2>
                <div class="public-faq">
                    @foreach ([
                        'Klinikle nasıl iletişime geçerim?' => 'Klinik profilindeki yayınlanan iletişim bilgilerini kullanabilir veya uygun bir tedavi paketi üzerinden görüşme başlatabilirsiniz.',
                        'Nasıl randevu alırım?' => 'Çevrimiçi randevuya açık bir şube seçin. Hasta hesabınızla giriş yaparak tedavi, hekim ve uygun saati belirleyin.',
                        'Randevumu nereden takip ederim?' => 'Hasta hesabınıza giriş yapın ve Randevularım bölümünü açın. Yaklaşan ve geçmiş randevular burada görünür.',
                        'Kliniğim için nasıl başvururum?' => 'Klinik başvurusunu doldurun. Başvurunuz incelemeye alınır ve sonucu e-postayla bildirilir.',
                        'Medloby üzerinden ödeme yapılıyor mu?' => 'Ödeme koşullarını sağlık hizmetini sunan klinikle görüşebilirsiniz. Medloby çevrimiçi ödeme almıyor.',
                    ] as $question => $answer)
                        <details>
                            <summary>{{ $question }}</summary>
                            <p>{{ $answer }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        </main>

        @include('clinic-directory.footer')
    </body>
</html>
