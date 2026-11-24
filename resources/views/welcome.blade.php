<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Medloby’de klinik, konum ve tedavi arayın. Kliniklerin şubelerini, hekimlerini ve randevu seçeneklerini inceleyin.">
        <title>Medloby | Klinik rehberi ve randevu</title>
        <link rel="canonical" href="{{ app(\App\Services\PublicWebsite::class)->url('home') }}">
        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="medloby-public">
        <a href="#icerik" class="medloby-skip">İçeriğe geç</a>
        <x-public-header :home="true" />

        <main id="icerik" tabindex="-1">
            <section id="klinik-ara" class="medloby-container public-hero" aria-labelledby="welcome-title" tabindex="-1">
                <div class="min-w-0">
                    <h1 id="welcome-title" class="public-title">İhtiyacınıza uygun<br class="hidden lg:block"> <em>kliniği bulun.</em></h1>
                    <p class="public-intro mt-5">Diş tedavileri ve saç ekimi için klinikleri araştırın. Şubeleri, hekimleri ve randevu seçeneklerini inceleyin.</p>
                    <form action="{{ route('home') }}#klinikler" method="get" role="search" aria-label="Klinik ve tedavi arama" class="hero-search mt-7">
                        <label class="offer-field">
                            Klinik veya tedavi
                            <input name="q" type="search" class="offer-control" maxlength="100" value="{{ $query }}" placeholder="Örn. diş temizliği" @error('q') aria-invalid="true" aria-describedby="clinic-search-error" @enderror>
                        </label>
                        <label class="offer-field">
                            İl veya ilçe
                            <input name="konum" type="search" class="offer-control" maxlength="100" value="{{ $location }}" placeholder="Örn. Kadıköy" @error('konum') aria-invalid="true" aria-describedby="clinic-search-error" @enderror>
                        </label>
                        <button type="submit" class="offer-button">Klinik ara <span aria-hidden="true">→</span></button>
                    </form>
                    <ul class="hero-links mt-5 flex flex-wrap items-center gap-x-5 gap-y-1 text-sm">
                        <li><a href="{{ route('home', ['q' => '']) }}#klinikler" class="medloby-link">Tüm klinikleri gör</a></li>
                        <li><a href="{{ route('package-offers') }}#katalog" class="medloby-link">Tedavi paketleri</a></li>
                    </ul>
                </div>
                <img src="{{ asset('images/medloby-clinic-guide.webp') }}"
                     srcset="{{ asset('images/medloby-clinic-guide-small.webp') }} 640w, {{ asset('images/medloby-clinic-guide.webp') }} 1120w"
                     sizes="(max-width: 767px) 92vw, (max-width: 1280px) 45vw, 550px"
                     alt="Diş hekimliğini anlatan temsili bir eğitim modeli ve muayene aynası" width="1120" height="840" fetchpriority="high"
                     class="hero-image">
            </section>

            @include('clinic-directory.search')

            <section id="tedavi-alanlari" class="public-band" aria-labelledby="treatment-areas-title">
                <div class="medloby-container public-section">
                    <div class="public-section-heading">
                        <h2 id="treatment-areas-title">Tedavi alanları</h2>
                        <a class="medloby-link" href="{{ route('package-offers') }}#katalog">Paket kataloğu <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <a href="{{ route('home', ['tedavi' => 'Diş']) }}#klinikler" class="treatment-area">
                            <span><strong>Diş tedavileri</strong><span>Diş sağlığı alanında klinik ara</span></span>
                            <span class="treatment-arrow" aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('home', ['tedavi' => 'Saç ekimi']) }}#klinikler" class="treatment-area">
                            <span><strong>Saç ekimi</strong><span>Saç ekimi alanında klinik ara</span></span>
                            <span class="treatment-arrow" aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </section>

            <section id="nasil-calisir" class="medloby-container public-section" aria-labelledby="how-title">
                <h2 id="how-title" class="public-heading">Medloby nasıl çalışır?</h2>
                <ol class="how-steps mt-7 grid gap-5 sm:grid-cols-3">
                    <li><h3>Klinik veya tedavi ara</h3><p>Konuma ve tedaviye göre arayın. Kliniklerin şubelerini ve hekimlerini inceleyin.</p></li>
                    <li><h3>Seçenekleri değerlendir</h3><p>Randevuya açık bir şube seçin veya ilgili tedavi paketi için klinikle görüşme başlatın.</p></li>
                    <li><h3>Sürecini takip et</h3><p>Görüşmelerinizi, tekliflerinizi ve randevu durumunuzu hesabınızda görün.</p></li>
                </ol>
                <p class="public-note mt-7">Medloby, hastalar ile klinikleri buluşturan bir yazılım platformudur. Sağlık hizmeti ve tıbbi kararlar ilgili sağlık kuruluşunun sorumluluğundadır.</p>
            </section>

            <section id="klinikler-icin" class="public-clinics" aria-labelledby="clinics-for-title">
                <div class="medloby-container public-section grid gap-7 md:grid-cols-[1fr_1.1fr] md:gap-14">
                    <div>
                        <h2 id="clinics-for-title" class="public-heading">Klinikler için Medloby</h2>
                        <p class="mt-3 max-w-md">Şubelerinizin günlük işlerini kliniğinizin çalışma alanında yürütün. Başvurunuz onaylandığında giriş bilgileri e-postayla iletilir.</p>
                        <a class="offer-button offer-button-secondary mt-5" href="{{ route('package-offers') }}#clinic-registration">Klinik başvurusu yap <span aria-hidden="true">→</span></a>
                    </div>
                    <ul class="public-clinic-list">
                        <li>Randevular ve klinik takvimi</li>
                        <li>Hasta adayları, görüşmeler ve teklifler</li>
                        <li>Çok şubeli yönetim ve personel yetkileri</li>
                        <li>Finansal kayıtlar ve raporlar</li>
                    </ul>
                </div>
            </section>

            <section class="medloby-container public-section grid gap-5 md:grid-cols-[0.75fr_1.25fr] md:gap-12" aria-labelledby="faq-title">
                <h2 id="faq-title" class="public-heading">Sık sorulan sorular</h2>
                <div class="public-faq">
                    @foreach ([
                        'Klinikle nasıl iletişime geçerim?' => 'Klinik profilinde yayınlanan iletişim bilgilerini kullanabilir veya açık bir tedavi paketi üzerinden hesabınızla görüşme başlatabilirsiniz.',
                        'Nasıl randevu alırım?' => 'Klinik profilinden çevrimiçi randevuya açık bir şube seçin. Hasta hesabınızla giriş yaparak tedaviyi, hekimi ve uygun saati belirleyin.',
                        'Randevumu nereden takip ederim?' => 'Hasta hesabınıza giriş yapın ve Randevularım bölümünü açın. Yaklaşan randevularınızı ve geçmiş kayıtlarınızı burada görebilirsiniz.',
                        'Kliniğim için nasıl başvururum?' => 'Klinik başvurusunu doldurun. Başvurunun ardından inceleme sonucunu e-posta üzerinden takip edin.',
                        'Medloby üzerinden ödeme yapılıyor mu?' => 'Çevrimiçi ödeme alınmıyor. Ödeme koşullarını sağlık hizmetini sunan klinikle görüşebilirsiniz.',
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
