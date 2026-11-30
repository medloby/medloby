# Medloby · GitHub ve GitLab kaynak incelemesi

**27 Kasım 2026, Türkiye saati · Salt okunur araştırma ve teknik denetim**

## Karar

Zorunlu listedeki **11 GitHub ve 7 GitLab projesi** ile **7 ek kaynak** commit sabitlenerek incelendi. Açık kaynak projeleri arasında, Medloby’nin **ana sayfa → klinik araması → klinik profili → randevu** akışını karşılayan ve lisans ile üretim kökeni kapılarını birlikte geçen bir hazır şablon belirlenmedi.

Kamuya açık klinik rehberinde en uygun yaklaşım Medloby’nin gerçek arama ve profil sözleşmeleriyle özgün Blade tasarımı. HyperUI bu ekranlar için bileşen referansı. Klinik CRM’de TailAdmin HTML’nin bilgi düzeni, platform yönetiminde Filament’in yetki duyarlı tablo yaklaşımı, ortak tasarımda Pajamas ve Flowbite’ın ücretsiz çekirdeği incelenebilir. Bu beş kaynak **REFERENCE_ONLY**.

Doğrudan paket kurmanın maliyeti görünümden ibaret değil. TailAdmin Laravel’in kaynak paketi Laravel 12, Alpine ve ayrı bir grafik lisansına sahip. GitLab’daki Blade Components paketinin Laravel 13 alt sınırı, Medloby’nin kilitli sürümünden yüksek. Bazı sağlık örnekleri ise kendi oturum, veri ve randevu sistemini taşıyor.

## A · Medloby başlangıç durumu

| Denetim | Kanıt |
| --- | --- |
| Depo | `medloby/medloby`, bulut çalışma kopyası `/workspace/medloby` |
| Yerel dal ve HEAD | `work`, `4adba3cf7769bc8b1d4e76c5340362b03a064c65` |
| Canlı sorgulanan GitHub main ve ortak ata | `541056cc2d99e9f57590a3ab5c92fde7ba4d917c` |
| Git farkı | 2 ileri, 0 geri |
| Başlangıç çalışma ağacı | `resources/css/app.css` değişik, `resources/css/directory.css` ve `resources/views/components/directory/` izlenmiyordu. Önceki bileşen çalışması dosya özetiyle kayda alındı. |
| PHP paketi | PHP gereksinimi ^8.4.1. Kilitli Laravel 13.40.0, Sanctum 4.3.3, Pint 1.32.1, Pest 5.2.1. |
| Arayüz derlemesi | Blade, Tailwind 4.3.3, Vite 8.3.3, Laravel Vite plugin 3.2.0. CSS ve JS iki giriş noktası. Instrument Sans yerel WOFF2. |
| Kaynak envanteri | Git’te 73 Blade, 46 JavaScript, 3 CSS dosyası. Yukarıdaki bileşen taslağı çalışma kopyasında ek 4 Blade ve 1 CSS. |
| Uygulama rotaları | Artisan salt okunur rota çıktısında 298 kayıt ve 286 `api/` kaydı. |
| Test ve CI | GitHub Actions SQLite, PostgreSQL, Node oturum testleri, Vite, PHP sözdizimi, bağımlılık denetimi ve Gitleaks içeriyor. 24 Kasım yerel görsel kabulü ayrı kayıt. |

[Web rotaları](routes/web.php) · [API rotaları](routes/api.php) · [PHP kilidi](composer.lock) · [JS kilidi](package-lock.json) · [Vite yapılandırması](vite.config.js) · [CI](.github/workflows/ci.yml) · [Önceki frontend kabulü](MEDLOBY-FRONTEND-UX-ACCEPTANCE.md)

### Ekran, DOM ve servis sözleşmeleri

Aşağıdaki envanter ekranları giriş noktası ve veri sahibi üzerinden izler. Aynı JS modülünde birden fazla form, diyalog ve durum bulunabilir.

| Aktif ekran | Blade ve JS | Korunacak bağlantı |
| --- | --- | --- |
| Ana sayfa, navigasyon, tedavi alanları, arama, sonuç ve dipnot | `welcome`, `components/public-header`, `clinic-directory/search`, `clinic-directory/footer` ve `privacy/footer-links` | GET `/` ile `q`, `klinik`, `konum`, `tedavi`, `klinik_sayfa`, `#klinikler`. `ClinicDirectoryController` aktif ve onaylı kliniği, eşleşen aktif şubeyi ve gerçek randevu uygunluğunu belirler. Sayfa sunucuda oluşturulur. |
| Klinik profili, şube, tedavi, hekim ve iletişim | `clinic-directory/show`, `clinic-directory/contact-links` | `/klinikler/{clinic}`, şube yer imi `#sube-{id}`, `ClinicContactPublication`. Randevu bağlantısında şube ve varsa hekim kimliği taşınır. Yayıma izin verilen iletişim ve hekim alanları kullanılır. |
| Katalog keşfi ve paket isteği | `package-discovery`, `package-offers` ve `package-discovery.js` | `#katalog`, `data-discovery-*`, yayımlanmış paket listesi ve hesapta devam akışı. Özel teklif tutarı katalogdan ayrı. |
| Hasta girişi, kayıt, e-posta doğrulama ve ilk şifre | `package-offers`, `workspace-registration`, `package-offers.js`, `workspace-registration.js` | `#offer-workspace`, `#sign-in-form`, `#first-password`, `#email-verification`, kayıt diyalogu, `/api/login`, `/api/me`, `/api/register/patient` ve doğrulama. Form başlatma, gönderme, hata ve odak davranışları. |
| Klinik başvurusu ve personel çalışma alanı | `clinic-applications`, `workspace-registration`, `clinic-applications.js` | `#clinic-registration`, `#staff-crm`, yürürlükteki sözleşme ve başvuru, onay sonrası işletme erişimi, yetkili şube çalışma alanları. |
| Hasta randevu seçimi, bekleme listesi ve randevu işlemleri | `patient-booking`, `patient-appointments`, `package-offers`, aynı adlı JS modülleri | `#randevu-al/{branch}[/{doctor}]`, `#randevular[/{id}]`, `data-booking-*`, takvim slotu ve mevcut randevu işlem diyalogu. `/api/patient/appointments/booking-branches/…` tedavi, slot, bekleme ve kayıt işlemlerini taşır. |
| Tedavi süreci | `patient-journey`, `patient-journey.js` | `#tedavi-surecim`, `data-journey-*`, yetkili hastanın süreç olayları ve randevu/görüşme hedefleri. |
| Görüşmeler, teklifler, paket seansları ve seyahat planı | `package-offers`, `package-conversation`, `offer-travel-plan` ve aynı adlı JS modülleri | `#gorusmeler`, `#conversation-list`, `#offer-list`, teklif, ret ve planlama diyalogları, mesaj ve özel ek indirme. Adaya dön bağlantısı CRM bağlamını taşır. |
| Katalog yönetimi ve ek hizmetler | `package-catalog-dialog`, `package-service-dialog`, `package-catalog.js`, `package-service-administration.js` | Klinik ve platform kapsamında yönetim, form validasyonu, kayıt durumu ve ilgili katalog yetkisi. |
| Bildirim ve destek | `workspace-notifications`, `support-tickets-dialog`, `workspace-notifications.js`, `support-tickets.js` | Bildirim ve destek diyalogları, güvenli derin bağlantılar, özel dosyalar, destek ataması ve rol kapsamı. |
| Klinik CRM kabuğu ve günlük özet | `clinic-crm`, `clinic-crm.js`, `clinic-records.js` | `#klinik-crm/{business}`, `data-crm-view`, `data-crm-view-link`, şube seçimi ve görünürlük. `/api/businesses/…/crm` ve şube bazlı özet. |
| Takvim, saat/izin ayarı, kayıt ve PDF kartı | `clinic-calendar`, `clinic-calendar-booking`, `clinic-calendar-settings`, `clinic-appointment-card` ve karşılık gelen JS ile `appointment-card-pdf.js` | Şube, gün, hekim, uygunluk ve randevu yetkileri. `/api/branches/{branch}/clinic-calendar/…`. Randevu kartı ve indirme rol kontrolünden geçer. |
| Hasta adayları, görev, takip, süreç ve dönüşüm | `crm-leads`, `crm-lead-work`, `crm-lead-care`, `crm-lead-appointments` ile bunların JS modülleri ve `crm-lead-status.js` | Aday ve görev seçicileri, takip/işlem diyalogları, yetkili şube bağlamı, randevu veya görüşmeye geçiş. |
| Klinik ayarı, şubeler, hekim ve personel | `clinic-branch-management`, `clinic-profile`, `clinic-social-links`, `clinic-operations` ve aynı adlı JS modülleri | İşletme/şube yönetimi, çalışma saatleri, personel yetkisi, hekim ve tedavi eşleştirmeleri, kamuya görünür iletişim seçenekleri. |
| Tedavi fiyatları, finans, hareketler, bakiye ve stok | `clinic-treatment-prices`, `clinic-ledger`, `clinic-balances`, `clinic-inventory`, `clinic-finance-reports`, aynı adlı JS ve `clinic-finance-charts.js` | Şube kapsamı ve ayrı finans/stok yetkileri, `/api/branches/{branch}/crm/ledger/…`, tutar/para birimi ayrımı, vade, geçersiz kılma ve stok hareketleri. |
| Yönetim özeti ve rapor | `clinic-management`, `clinic-management.js`, `clinic-expansion-pagination` | İşletmeye göre yetkili şubeler, dönem raporu, linklerin doğru şubeyi açması, yetkiye bağlı mali bilgiler ve stok. |
| Platform giriş, ana görünüm, analitik, geçmiş ve sistem durumu | `platform-admin`, `platform-admin-workspace`, `platform-admin-{analytics,audit,operations}`, `platform-admin.js` | `/yonetim`, `data-platform-admin`, `data-admin-action`, `data-admin-page`, `#admin-overview` ve rapor bağlantıları, `/api/admin/workspace` ile yetkili Blade parçası. |
| Platform klinik başvuruları, klinikler, üyeler, hastalar, tedavi, sözleşme | `clinic-review-dialog`, `clinic-administration-{dialog,list}`, `platform-admin-patients-dialog`, `treatment-administration-dialog`, `clinic-contracts-dialog` ve ilgili JS modülleri | `#basvuru/{id}`, filtre ve modal akışları, yetki değişiklikleri, işlem geçmişi, yönetici kapsamı ve geri odağı. |
| Platform destek görevlisi | `platform-support-workspace`, `support-tickets.js`, `platform-admin.js` | `#destek/{id}`; backend yetkisine göre ayrı şablon döner. Atanmış talepler, yanıt ve durum görünümü. |
| Şifre yenileme, politika, KVKK ve e-posta şablonları | `password-reset`, `policies/show` ve sayfaları, `privacy/notice` ve kısmi görünümleri, `emails/appointments/*` | Adlandırılmış Laravel web rotaları ve Blade post formları, CSRF, imzalı süreli bağlantılar, yayın durumu. E-posta görünümleri ayrı kanal. |

`app.js` ilgili DOM köküne göre hasta/klinik veya platform kodunu dinamik yükler. `workspace-navigation.js` açılır menü, odak ve kapanışı yönetir. `workspace-api.js` kendisine verilen mevcut oturum anahtarını Bearer olarak taşır, `no-store` istek kurar ve oturum değişince eski yanıtı/indirilen dosyayı bırakır. Yönetim alanındaki HTML ataması mevcut sunucunun yetkili Blade parçasına bağlıdır. Backend’de Sanctum + doğrulama, şube üyeliği ve aktif/onaylı işletme kontrolü, platform admin/destek ayrımı ve özel dosya yetkileri uygulanır. Ekrandaki gizlilik durumunu ayrı sunucu kontrolleri tamamlar.

`ApplyResponseSecurity` üretim betiklerini aynı kaynak ve nonce ile sınırlar. `connect-src`, görsel/font kaynakları ve hassas yanıtlardaki `no-store` kuralları tasarım entegrasyonunun parçası. `clinic-consent-templates` kaynakları mevcut, aktif CRM kabuğunun modül zincirinde bağlantı bulunmadı. Bu araştırmada yeni bir kullanıcı alanı olarak değerlendirilmedi. [Oturum ve istek sözleşmesi](resources/js/workspace-api.js) · [Platform alanı sunucusu](app/Http/Controllers/AdminDashboardController.php) · [Şube erişimi](app/Http/Middleware/EnsureClinicCrmAccess.php) · [Admin ve destek yetkisi](app/Http/Middleware/AdminMiddleware.php) · [CSP](app/Http/Middleware/ApplyResponseSecurity.php)

## B–F · Kaynak taraması, lisans ve köken

Yayımlanmış GitHub ve GitLab depo bilgileri, varsayılan dalın commit SHA’sı, son commit örnekleri, etiket ve varsa sürüm kaydı alındı. Arşivler ayrı geçici dizinde açıldı. Manifest/kilit, lisans, Blade/HTML/JS/PHP/TS, route, provider, tasarım dosyaları, doküman ve örnek görsellerden ilgili dosyalar okundu. Dış proje kurulumları ve önizleme betikleri çalıştırılmadı.

GitHub’da 13, GitLab’da 9 ek arama yapıldı. Arama başlıkları arasında Blade/Tailwind yönetim, sağlık pazar yeri, klinik rehberi, randevu, hasta portalı, tablo, takvim ve gösterge panosu yer aldı. Yedi ek kaynak derin incelemeye alındı.

**Tasarım kökeni.** `HUMAN_DESIGN_EVIDENCE_FOUND` etiketinde tasarım dosyası, tasarım katkı süreci, erişilebilirlik için incelenmiş değişiklik veya eşdeğer kayıt bulunuyor. Bu kanıt kapsamı insan tasarım katkısıdır. Tasarımın tamamı için AI kullanılmadığına dair kapsamlı üretici beyanı bulunamadı. `AI_PROVENANCE_UNVERIFIED` etiketiyle doğrudan entegrasyon kararı verilemez. Ürünün içinde AI özelliği, AI aracı için talimat veya AI ile sonradan özelleştirme bağlantısı bulunması üretim kökeninden ayrı incelendi.

**Ticari kullanım.** Kaynakta tam MIT metni olanlarda ticari kullanım, değiştirme ve dağıtım izinleri vardır. Telif ve lisans bildirimi korunur. MIT kapsamı ayrı font, stok fotoğrafı, marka işareti veya ücretli eklentiye otomatik geçmez. MIT, Apache 2.0 benzeri ayrı bir marka veya açık patent izni metni içermez. Belirli varlıkların hakları kullanım öncesi ayrıca doğrulanır. GPL-3.0 ticari kullanıma izin verir ve dağıtımda kaynak/lisans yükümlülükleri getirir. MPL-2.0’da dağıtım sırasında kapsanan dosyalar için dosya düzeyinde yükümlülükler vardır. İncelenen kaynaklarda doğrulanmış bir AGPL kabul adayı bulunmadı. [MIT](https://spdx.org/licenses/MIT.html) · [GPL-3.0-only](https://spdx.org/licenses/GPL-3.0-only.html) · [MPL-2.0](https://spdx.org/licenses/MPL-2.0.html)

### 11 GitHub projesi

#### GH01 · TailAdmin Laravel

**REFERENCE_ONLY** · MIT · `HUMAN_DESIGN_EVIDENCE_FOUND`

Laravel 12 ve PHP 8.4, Tailwind 4, Vite 7, Alpine ve ApexCharts. Blade bölümleri anlaşılır. Yan menü, pencere düzeni ve üst özet gözden geçirilebilir. Normal Alpine değerlendirmesi mevcut CSP ile ek inceleme ister. CSS harici Google Fonts çağırıyor. Pazarlama ve AI Dashboard ekranları örnek arayüz. Görsel çalışma kanıtı mobil/düzen ve RTL değişiklikleri. Lisans doğrulaması ApexCharts ve görseller için ayrı. [LICENSE](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/LICENSE) · [composer.json](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/composer.json) · [package.json](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/package.json) · [sidebar.blade.php](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/resources/views/layouts/sidebar.blade.php) · [app.css](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/resources/css/app.css) · [tailadmin-laravel.png](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/tailadmin-laravel.png)

#### GH02 · HyperUI

**REFERENCE_ONLY** · MIT · `HUMAN_DESIGN_EVIDENCE_FOUND`

Astro ve Tailwind 4.3 dokümantasyon üretimi için. Sade HTML örnekleri Blade için düşük maliyetli görsel referans. Header, filtre, giriş, kart, tablo ve responsive yerleşim uygun. Örnek görsel URL’leri ve etkileşim seçicileri ayrı değerlendirilmeli. Mark Mead’in #849 ve #850 değişiklikleri odak ve gezinme düzeninin incelendiğini gösteriyor. [LICENSE](https://github.com/markmead/hyperui/blob/c5db9e610259ffda64e3c4b2576175bdb5fe2719/LICENSE) · [package.json](https://github.com/markmead/hyperui/blob/c5db9e610259ffda64e3c4b2576175bdb5fe2719/package.json) · [1.html](https://github.com/markmead/hyperui/blob/c5db9e610259ffda64e3c4b2576175bdb5fe2719/public/examples/marketing/headers/1.html) · [2.html](https://github.com/markmead/hyperui/blob/c5db9e610259ffda64e3c4b2576175bdb5fe2719/public/examples/marketing/product-cards/2.html) · [5.html](https://github.com/markmead/hyperui/blob/c5db9e610259ffda64e3c4b2576175bdb5fe2719/public/examples/application/tabs/5.html) · [PR #850](https://github.com/markmead/hyperui/pull/850) · [PR #849](https://github.com/markmead/hyperui/pull/849)

#### GH03 · BladewindUI

**REFERENCE_ONLY** · MIT · `HUMAN_DESIGN_EVIDENCE_FOUND`

Illuminate 10–13, Tailwind 4 ve Vite 6 araç zinciri. Monorepo bileşenleri ayrı paketlenmiş. Preflight’sız stil girişinin bulunması çakışma riskini azaltıyor. Paket tablosu, modal ve ikon API’si Medloby’nin mevcut id, data-* ve native dialog sözleşmeleriyle karşılaştırılmalı. #610 takvim mobil/drawer düzeni ve bileşen testleri somut tasarım bakımı. [LICENSE](https://github.com/bladewindui/ui/blob/29adfefb751278327edd229effba25c11438e4cd/LICENSE) · [composer.json](https://github.com/bladewindui/ui/blob/29adfefb751278327edd229effba25c11438e4cd/composer.json) · [tailwind-no-preflight.css](https://github.com/bladewindui/ui/blob/29adfefb751278327edd229effba25c11438e4cd/tailwind-no-preflight.css) · [table.blade.php](https://github.com/bladewindui/ui/blob/29adfefb751278327edd229effba25c11438e4cd/packages/table/resources/views/components/table.blade.php) · [modal.blade.php](https://github.com/bladewindui/ui/blob/29adfefb751278327edd229effba25c11438e4cd/packages/modal/resources/views/components/modal.blade.php) · [TableTest.php](https://github.com/bladewindui/ui/blob/29adfefb751278327edd229effba25c11438e4cd/tests/Components/TableTest.php) · [PR #610](https://github.com/bladewindui/ui/pull/610) · [PR #557](https://github.com/bladewindui/ui/pull/557)

#### GH04 · Bladewell

**REFERENCE_ONLY** · MIT · `AI_PROVENANCE_UNVERIFIED`

PHP 8.3 ve Illuminate 12/13, Blade/Tailwind 4, kopyalanabilir vanilla widget. Datepicker metin çıktısında textContent kullanıyor, tablo mevcut sayfa parçalarını yeniliyor. Bu yenileme oturum, dinleyici ve şube kapsamıyla sınanmalı. Kurucu komut ve MCP dosya yazabilir. CAPTCHA seçeneği sağlayıcı doğrulaması yapar. Yeni depo ve AI/MCP araçlarının varlığı üretim yöntemini tek başına belirlemiyor. [LICENSE](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/LICENSE) · [composer.json](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/composer.json) · [index.js](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/resources/js/datepicker/index.js) · [index.js](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/resources/js/table/index.js) · [Installer.php](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/src/Installer.php) · [Server.php](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/src/Mcp/Server.php) · [Captcha.php](https://github.com/rkwebforge/bladewell/blob/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2/src/Rules/Captcha.php)

#### GH05 · TailAdmin HTML

**REFERENCE_ONLY** · MIT · `HUMAN_DESIGN_EVIDENCE_FOUND`

Tailwind 4.3 HTML, Webpack, Alpine, ApexCharts ve FullCalendar. Blade’den bağımsız statik kabuk kullanışlı. Sidebar grupları, tablo boşlukları, sekmeler ve tek birincil gösterge düzeni referans. Hazır paketlerin tümünden CSS/JS taşınırsa DOM, CSP ve lisans maliyeti artar. Açık Figma topluluk dosyası ve sürümde RTL/düzen değişiklikleri var. AI Chat ve token/gelir panosu işlev örnekleri ayrı tutulur. [LICENSE](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/LICENSE) · [README.md](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/README.md) · [package.json](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/package.json) · [sidebar-nav-group-main.html](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/src/partials/layout/app-layout/sidebar/sidebar-nav-group-main.html) · [index.js](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/src/js/index.js) · [banner.png](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/banner.png) · [Figma topluluk dosyası](https://www.figma.com/community/file/1463141366275764364)

#### GH06 · Cruip Mosaic Lite Laravel

**HOLD_LICENSE** · Özel koşullar, README beyanı · `HUMAN_DESIGN_EVIDENCE_FOUND`

Laravel 11, Jetstream, Livewire 3, Alpine ve Tailwind 4. Yönetim ve analitik düzeni kaynakta mevcut. Repo düzeyinde tam LICENSE dosyası yok. Laravel iskeletindeki MIT alanı ile şablon sahibinin README şartı farklı kapsamda. Cruip ticari proje kullanımını beyan ediyor ve şablonun tekrar dağıtımı için kısıt koyuyor. Figma topluluk dosyası README’de bağlantılı. Dağıtım koşulu ve varlık hakları teyit bekliyor. [README.md](https://github.com/cruip/laravel-tailwindcss-admin-dashboard-template/blob/c14c670710e54db922ec2ae3b2b5356c202d9130/README.md) · [composer.json](https://github.com/cruip/laravel-tailwindcss-admin-dashboard-template/blob/c14c670710e54db922ec2ae3b2b5356c202d9130/composer.json) · [package.json](https://github.com/cruip/laravel-tailwindcss-admin-dashboard-template/blob/c14c670710e54db922ec2ae3b2b5356c202d9130/package.json) · [sidebar.blade.php](https://github.com/cruip/laravel-tailwindcss-admin-dashboard-template/blob/c14c670710e54db922ec2ae3b2b5356c202d9130/resources/views/components/app/sidebar.blade.php)

#### GH07 · Flowbite

**REFERENCE_ONLY** · MIT çekirdek · `HUMAN_DESIGN_EVIDENCE_FOUND`

Tailwind 4.1 markalı vanilla TS/JS çekirdeği. Modal ve dropdown bileşenleri, HTML ve tablo sunumu okunabilir. Veri özniteliğiyle otomatik başlatma ve overlay odak davranışı mevcut showModal akışına eşlenmeli. Web sitesinin kilidi büyük, ürünün yayımlanan çekirdeği ile doküman/build bağımlılıkları ayrı ölçülmeli. Figma tasarım sistemi ve #1104 modal davranışı kanıtı var. Pro blok, ücretli Figma ve demo varlığı çekirdek MIT kararı dışında. [LICENSE.md](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/LICENSE.md) · [README.md](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/README.md) · [package.json](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/package.json) · [index.ts](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/src/components/modal/index.ts) · [index.ts](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/src/components/dropdown/index.ts) · [tables.jpg](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/static/images/github/tables.jpg) · [PR #1104](https://github.com/themesberg/flowbite/pull/1104) · [PR #970](https://github.com/themesberg/flowbite/pull/970)

#### GH08 · Filament

**REFERENCE_ONLY** · MIT · `NOT_APPLICABLE_REFERENCE_ONLY`

Kaynak HEAD 4.x, Illuminate 13 destek aralığında ve Livewire 3.8.12 tabanlı. Son yayımlanmış v5.12.0 manifestinde Livewire 4.4.9 var. Resource sorgu kapsamı, filtreleme ve işlem yetkisi tasarımında değerli. Resource kaynak kodu çok kullanıcılı sorguyu yetkiyle kapsamlandırma gereğini açıkça belirtir. Plugin, panel router ve yetki akışı Medloby’nin mevcut adminini değiştireceğinden mimari referans. [LICENSE.md](https://github.com/filamentphp/filament/blob/9addd3ed980c8e26dd5e486d38b80a0406dbc8db/LICENSE.md) · [SECURITY.md](https://github.com/filamentphp/filament/blob/9addd3ed980c8e26dd5e486d38b80a0406dbc8db/SECURITY.md) · [composer.json](https://github.com/filamentphp/filament/blob/9addd3ed980c8e26dd5e486d38b80a0406dbc8db/packages/support/composer.json) · [Resource.php](https://github.com/filamentphp/filament/blob/9addd3ed980c8e26dd5e486d38b80a0406dbc8db/packages/panels/src/Resources/Resource.php) · [PR #21164](https://github.com/filamentphp/filament/pull/21164) · [PR #21159](https://github.com/filamentphp/filament/pull/21159) · [v5.12.0 Livewire manifesti](https://github.com/filamentphp/filament/blob/v5.12.0/packages/support/composer.json)

#### GH09 · Doctor Appointments

**REJECT_INTEGRATION** · Proje lisansı doğrulanamadı · `AI_PROVENANCE_UNVERIFIED`

Laravel 12 modüler uygulama, Tailwind 4/Vite 6, Blade randevu listesi ve OTP iş akışı. İşlem motoru testi bulunuyor. Kurulum kendi doğrulanmış e-posta, API ve uygunluk sözleşmesini getiriyor. Kök lisans ve yayınlanan sürüm bulunmadı. İskelet composer MIT alanı uygulama haklarını kanıtlamıyor. Bağımsız klinik tasarımı ve uzun bakım süreci kanıtı sınırlı. [composer.json](https://github.com/W3bDeveloper7/doctor-appointments/blob/0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d/composer.json) · [web.php](https://github.com/W3bDeveloper7/doctor-appointments/blob/0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d/routes/web.php) · [index.blade.php](https://github.com/W3bDeveloper7/doctor-appointments/blob/0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d/resources/views/appointments/index.blade.php) · [AppointmentEngineTest.php](https://github.com/W3bDeveloper7/doctor-appointments/blob/0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d/tests/Feature/AppointmentEngineTest.php) · [README.md](https://github.com/W3bDeveloper7/doctor-appointments/blob/0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d/README.md)

#### GH10 · ICTHospital

**REJECT_IMPORT** · GPL-3.0-only · `NOT_APPLICABLE_REFERENCE_ONLY`

Hastane OPD, randevu, eczane, tahsilat ve rol yapısı var. Laravel 12, Passport, eski Bootstrap/LESS ve jQuery ekosistemi. Medloby’nin Sanctum, daha dar klinik kapsamı ve Laravel 13 modelinden uzak. Bazı durum değiştiren yönetim rotaları GET kullanıyor. Ticari GPL mümkün, dağıtım yükümlülükleri nedeniyle bu projede kaynak aktarımı kapsam dışı. Font Awesome/font ve ürün markası ayrı varlıklar. [LICENSE](https://github.com/ictinnovations/ICTHospital/blob/98dc4954c2a9bea24884b829f7b7dea1faabf259/LICENSE) · [composer.json](https://github.com/ictinnovations/ICTHospital/blob/98dc4954c2a9bea24884b829f7b7dea1faabf259/composer.json) · [web.php](https://github.com/ictinnovations/ICTHospital/blob/98dc4954c2a9bea24884b829f7b7dea1faabf259/routes/web.php) · [AppointmentTest.php](https://github.com/ictinnovations/ICTHospital/blob/98dc4954c2a9bea24884b829f7b7dea1faabf259/tests/Feature/AppointmentTest.php) · [USER-GUIDE.md](https://github.com/ictinnovations/ICTHospital/blob/98dc4954c2a9bea24884b829f7b7dea1faabf259/docs/USER-GUIDE.md)

#### GH11 · MediDesk

**REJECT_INTEGRATION** · Proje lisansı doğrulanamadı · `AI_PROVENANCE_UNVERIFIED`

Laravel 12, Inertia 2, Vue 3 ve Tailwind 3. Randevu liste/ekleme ekranları var. Rota grubunda auth var, örnek controller listeleme ve kayıt işlemlerinde Medloby’nin işletme/şube yetki modeli görülmedi. Kök lisans yok. Manifestte Laravel iskelet MIT beyanı uygulama ve görsel haklarını doğrulamıyor. [composer.json](https://github.com/Akshay1705/medidesk/blob/26dbc9bc2a546898c0956aad028041d151b9a169/composer.json) · [package.json](https://github.com/Akshay1705/medidesk/blob/26dbc9bc2a546898c0956aad028041d151b9a169/package.json) · [web.php](https://github.com/Akshay1705/medidesk/blob/26dbc9bc2a546898c0956aad028041d151b9a169/routes/web.php) · [AppointmentController.php](https://github.com/Akshay1705/medidesk/blob/26dbc9bc2a546898c0956aad028041d151b9a169/app/Http/Controllers/AppointmentController.php) · [AppointmentList.vue](https://github.com/Akshay1705/medidesk/blob/26dbc9bc2a546898c0956aad028041d151b9a169/resources/js/Pages/AppointmentList.vue)


### 7 GitLab projesi

#### GL01 · Pajamas Design System

**REFERENCE_ONLY** · MIT kaynak, marka varlıkları ayrı · `HUMAN_DESIGN_EVIDENCE_FOUND`

Figma görsel örnekleri, UI kit katkı akışı, ikon onayı, tablo ve modal kılavuzları açık. GitLab UI bu monorepo içinde sürümleniyor. Vue ve Tailwind 3 peer sözleşmesi var. Medloby’de sidebar hiyerarşisi, tablonun boş/yükleniyor/hata durumları ve modal odak ilkeleri için kaynak. GitLab logosu ve marka tokenları aktarım kapsamı dışında. [LICENSE](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/LICENSE) · [README.md](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/README.md) · [table.md](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/contents/components/table.md) · [modal.md](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/contents/components/modal.md) · [focus-management.md](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/contents/accessibility/focus-management.md) · [navigation-sidebar.md](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/contents/patterns/navigation-sidebar.md) · [package.json](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/blob/c05e238fb71dd39212508e6187275d1b75590ee6/packages/gitlab-ui/package.json) · [Pajamas Figma katkı dosyası](https://www.figma.com/design/2XRq1MnIG69iti76Mh9HpJ/Pajamas-visual-examples)

#### GL02 · Adminix

**REFERENCE_ONLY** · MIT · `AI_PROVENANCE_UNVERIFIED`

PHP 8.2+, Laravel 12/13 ve Symfony 6.3/7/8. Yapı modüler panel ve tablo, sunucu filtreleri, import ve preset görünüm üretiyor. Kendi panel route’ları, auth middleware ve resolver’ı var. Rota/rol kapsamı Medloby için ikame edilemez. Demo değişkenlerinin üretim verisi ve izinlerle yeniden tasarlanması gerekir. v2.79.1 etiketine rağmen GitLab Releases en son v1.0.1 gösteriyor. [LICENSE](https://gitlab.com/alexkudrya91/adminix/-/blob/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb/LICENSE) · [composer.json](https://gitlab.com/alexkudrya91/adminix/-/blob/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb/composer.json) · [web.php](https://gitlab.com/alexkudrya91/adminix/-/blob/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb/src/routes/web.php) · [AuthMiddleware.php](https://gitlab.com/alexkudrya91/adminix/-/blob/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb/src/Http/Middleware/AuthMiddleware.php) · [AdminixPanelResolver.php](https://gitlab.com/alexkudrya91/adminix/-/blob/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb/src/Services/AdminixPanelResolver.php) · [CHANGELOG.md](https://gitlab.com/alexkudrya91/adminix/-/blob/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb/CHANGELOG.md)

#### GL03 · Laravel Blade Components

**HOLD_VERSION** · MIT · `AI_PROVENANCE_UNVERIFIED`

Grup altında doğru proje doğrulandı. PHP 8.4 ve Laravel ^12.0 veya ^13.43. Medloby 13.40 kilidinde kurulum sürüm değişimi gerektirir. Native dialog, aria-sort, Laravel paginator ile iyi referans. Yeni tarayıcı commandfor davranışı ve eski tarayıcı için zk-scripts seçeneği CSP ve odak açısından incelenir. Service provider alias ve publish işlemleri ek entegrasyon yüzeyi. [LICENSE](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/blob/4124a8ff63877b01e18e713dfa27c17559279f0f/LICENSE) · [composer.json](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/blob/4124a8ff63877b01e18e713dfa27c17559279f0f/composer.json) · [LaravelBladeComponentsServiceProvider.php](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/blob/4124a8ff63877b01e18e713dfa27c17559279f0f/src/LaravelBladeComponentsServiceProvider.php) · [table.blade.php](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/blob/4124a8ff63877b01e18e713dfa27c17559279f0f/resources/views/data/table.blade.php) · [modal.md](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/blob/4124a8ff63877b01e18e713dfa27c17559279f0f/docs/overlay/modal.md)

#### GL04 · Laravel Dev Tools

**REJECT_PLUGIN** · MIT · `NOT_APPLICABLE_REFERENCE_ONLY`

PHP 8.4, Composer plugin ve kalite araçları. Pint, PHPStan, Rector, PHP Insights ve GitLab CI kapsamını birleştiriyor. Install/update sonrası setup betiği, dosya yayımlama ve Git hook işlemleri var. Mevcut Actions ve Pint’le kısmen örtüşüyor. Statik analiz ileride tek araç bazında değerlendirilebilir. [LICENSE](https://gitlab.com/zairakai/php-packages/laravel-dev-tools/-/blob/49b72823ebcb1090db429903c767a7ba27ea0568/LICENSE) · [composer.json](https://gitlab.com/zairakai/php-packages/laravel-dev-tools/-/blob/49b72823ebcb1090db429903c767a7ba27ea0568/composer.json) · [README.md](https://gitlab.com/zairakai/php-packages/laravel-dev-tools/-/blob/49b72823ebcb1090db429903c767a7ba27ea0568/README.md) · [pint.json](https://gitlab.com/zairakai/php-packages/laravel-dev-tools/-/blob/49b72823ebcb1090db429903c767a7ba27ea0568/config/pint.json)

#### GL05 · Lacitex

**REJECT_SCOPE** · Proje lisansı doğrulanamadı · `AI_PROVENANCE_UNVERIFIED`

Eski URL erişim olmadı. GitLab proje araması aynı proje adını ve sahibi yeni dobodev/lacitex yolunda doğruladı. Kaynak Laravel 13; konu avukat ve vatandaş görüşme: MeetingPolicy ve kendi oturum/süreçleri var. Cashier, Horizon, Reverb ve Socialite Medloby ana sayfası gereksinimlerinden farklı. Kök lisans metni bulunmadı, composer iskelet MIT alanı yeterli görülmedi. [composer.json](https://gitlab.com/dobodev/lacitex/-/blob/120c9c729c26bf3b8e340e3b03705cdd4dfce81d/composer.json) · [README.md](https://gitlab.com/dobodev/lacitex/-/blob/120c9c729c26bf3b8e340e3b03705cdd4dfce81d/README.md) · [MeetingPolicy.php](https://gitlab.com/dobodev/lacitex/-/blob/120c9c729c26bf3b8e340e3b03705cdd4dfce81d/app/Policies/MeetingPolicy.php) · [Eski aday adresi](https://gitlab.com/doychinborisov/lacitex)

#### GL06 · Dental Clinic Website Template

**REJECT_INTEGRATION** · MIT kod, Unsplash görseller ayrı · `AI_PROVENANCE_UNVERIFIED`

Astro 7 tek klinik sitesi. Mobil ekran görüntüsü, tedavi kartı, saat, acil hat ve NHS/özel hasta bilgisi okunur düzenlenmiş. Çok klinikli pazar yeri araması ve Laravel Blade sözleşmesi bulunmuyor. Yapım yöntemi belgesiz. AI özelleştirme seçeneği yayınlanıyor. CREDITS fotoğraf kaynaklarını dosya dosya veriyor. NHS, puan ve ücret metinleri Medloby’de yayımlanacak tanıtım metni olarak değerlendirilemez. [LICENSE](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/blob/19c0da91f914bfac25071c5fd899373edbabdf22/LICENSE) · [README.md](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/blob/19c0da91f914bfac25071c5fd899373edbabdf22/README.md) · [CREDITS.md](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/blob/19c0da91f914bfac25071c5fd899373edbabdf22/docs/CREDITS.md) · [TreatmentCard.astro](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/blob/19c0da91f914bfac25071c5fd899373edbabdf22/src/components/TreatmentCard.astro) · [home-phone-light.png](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/blob/19c0da91f914bfac25071c5fd899373edbabdf22/docs/screenshots/home-phone-light.png)

#### GL07 · Clinic Booking App Template

**REJECT_INTEGRATION** · MIT kod, Unsplash görseller ayrı · `AI_PROVENANCE_UNVERIFIED`

Örnek randevu ekranında tarih, personel ve slot seçimi gerçek UI akışı olarak görülebiliyor. Next 16/React 19/Drizzle/Better Auth, isteğe bağlı Stripe ve Resend ile ayrı uygulama. Dev/start komutları migration çalıştırıyor. Depoda AI özelleştirme linki ve yazarın mobil ekran kaydı var. Üretim kökeni yine teyit bekliyor. Randevu geçişi ve veri yetkileri Medloby’de mevcut model üzerinden kalmalı. [LICENSE](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/LICENSE) · [package.json](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/package.json) · [README.md](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/README.md) · [auth.ts](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/src/lib/auth.ts) · [deposits.ts](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/src/lib/deposits.ts) · [CREDITS.md](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/docs/CREDITS.md) · [book-phone-light.png](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/docs/screenshots/book-phone-light.png)


### Ek keşifte derin incelenen 7 proje

#### EX01 · Tabler

**REFERENCE_ONLY** · MIT çekirdek · `HUMAN_DESIGN_EVIDENCE_FOUND`

Bootstrap panel ve Astro önizleme yapısı. Kompakt tablo, filtre ve form hiyerarşisi için iyi karşılaştırma. Bootstrap CSS ve JS Medloby Tailwind davranışıyla çakışabilir. Erişilebilirlik bildirimi PR #3637 ve tasarım ikon aracı açık. Ücretli Tabler öğeleri ve ikon atıfları ayrı incelenir. [LICENSE](https://github.com/tabler/tabler/blob/63770c4956a8d0867b9c59b1bc94d50c3dc3140e/LICENSE) · [package.json](https://github.com/tabler/tabler/blob/63770c4956a8d0867b9c59b1bc94d50c3dc3140e/core/package.json) · [dashboard-crm.astro](https://github.com/tabler/tabler/blob/63770c4956a8d0867b9c59b1bc94d50c3dc3140e/preview/pages/dashboard-crm.astro) · [tables.astro](https://github.com/tabler/tabler/blob/63770c4956a8d0867b9c59b1bc94d50c3dc3140e/preview/pages/tables.astro) · [SECURITY.md](https://github.com/tabler/tabler/blob/63770c4956a8d0867b9c59b1bc94d50c3dc3140e/SECURITY.md) · [PR #3643](https://github.com/tabler/tabler/pull/3643) · [PR #3637](https://github.com/tabler/tabler/pull/3637)

#### EX02 · FullCalendar

**REFERENCE_ONLY** · MIT standart paketler, premium ayrı · `NOT_APPLICABLE_REFERENCE_ONLY`

Vanilla, Preact ve birden çok framework adaptörü olan takvim kütüphanesi. Tek ekran takvim düzeni ve erişilebilir seçim örnekleri değerli. Monorepo kilidinde adaptör/test bağımlılıkları da var. Premium scheduler ücret/lisans ayrı. Doktor vardiyası, saat dilimi, slot ve mutasyon yetkisi Medloby servisinden gelmeli. [LICENSE.md](https://github.com/fullcalendar/fullcalendar/blob/4c1aa07702f76cea681aa4d3849f0c45c20ea124/LICENSE.md) · [package.json](https://github.com/fullcalendar/fullcalendar/blob/4c1aa07702f76cea681aa4d3849f0c45c20ea124/package.json) · [selectable.html](https://github.com/fullcalendar/fullcalendar/blob/4c1aa07702f76cea681aa4d3849f0c45c20ea124/packages/vanilla/examples/selectable.html)

#### EX03 · Chart.js

**REFERENCE_ONLY** · MIT · `NOT_APPLICABLE_REFERENCE_ONLY`

Canvas çizim kütüphanesi. Hesaplama, yetki, gelir-gider veya para birimi kayıtlarından bağımsız görselleştirme. Canvas yanında aynı veriyi içeren tablo ve erişilebilir metin sunulmalı. Geliştirme kilidi ve uygulamaya alınacak dağıtımın ağacı farklı. Mevcut grafiklerin çalışması için bağımlılık gerekmiyor. [LICENSE.md](https://github.com/chartjs/Chart.js/blob/31a75bff38f1bcda9f7e51a95be1fc18d1d26c06/LICENSE.md) · [package.json](https://github.com/chartjs/Chart.js/blob/31a75bff38f1bcda9f7e51a95be1fc18d1d26c06/package.json) · [core.controller.js](https://github.com/chartjs/Chart.js/blob/31a75bff38f1bcda9f7e51a95be1fc18d1d26c06/src/core/core.controller.js) · [bar.md](https://github.com/chartjs/Chart.js/blob/31a75bff38f1bcda9f7e51a95be1fc18d1d26c06/docs/charts/bar.md) · [PR #12555](https://github.com/chartjs/Chart.js/pull/12555) · [PR #12527](https://github.com/chartjs/Chart.js/pull/12527)

#### EX04 · GitLab UI eski depo

**REJECT_LEGACY** · MIT, marka varlıkları ayrı · `NOT_APPLICABLE_REFERENCE_ONLY`

Kaynak Vue 2.7/Tailwind 3 peer ve eski sürüm ağacı. README/depo açıklaması geliştirmeyi Pajamas monorepoya taşımış. Tasarım ekranları için güncel GL01 daha iyi kaynak. Eski kilit ve Vue bağımlılıkları doğrudan kullanım için uygun değil. [LICENSE](https://gitlab.com/gitlab-org/gitlab-ui/-/blob/8660f9fec8cb516908ea705c6a91d21c74895564/LICENSE) · [README.md](https://gitlab.com/gitlab-org/gitlab-ui/-/blob/8660f9fec8cb516908ea705c6a91d21c74895564/README.md) · [package.json](https://gitlab.com/gitlab-org/gitlab-ui/-/blob/8660f9fec8cb516908ea705c6a91d21c74895564/package.json) · [src](https://gitlab.com/gitlab-org/gitlab-ui/-/tree/8660f9fec8cb516908ea705c6a91d21c74895564/src)

#### EX05 · Bahmni Patient Portal

**REJECT_IMPORT** · MPL-2.0 · `NOT_APPLICABLE_REFERENCE_ONLY`

React 16, Carbon, FHIR belge görünümü ve OTP akışı. Hasta ziyareti/evrak terminolojisi referans olabilir. Sağlık verisi, OpenMRS/FHIR sözleşmesi, eski kilit ve dosya düzeyi MPL yükümlülüğü Medloby’nin mevcut hasta alanına farklı bir katman getiriyor. [LICENSE](https://github.com/Bahmni/patient-portal-frontend/blob/cab65cb4a1bc8c9ee346294acd19f3ce77e0bfc9/LICENSE) · [package.json](https://github.com/Bahmni/patient-portal-frontend/blob/cab65cb4a1bc8c9ee346294acd19f3ce77e0bfc9/package.json) · [VisitSection.js](https://github.com/Bahmni/patient-portal-frontend/blob/cab65cb4a1bc8c9ee346294acd19f3ce77e0bfc9/src/components/Visit/VisitSection.js) · [DocumentDisplay.js](https://github.com/Bahmni/patient-portal-frontend/blob/cab65cb4a1bc8c9ee346294acd19f3ce77e0bfc9/src/components/FhirRecords/DocumentReference/DocumentDisplay.js)

#### EX06 · Clinic Directory Search

**REJECT_INTEGRATION** · Lisans metni yok · `AI_PROVENANCE_UNVERIFIED`

Tek commit, Python/SQLite FTS, statik HTML ve harici model hizmetine giden AI sohbeti. Arama filtresi fikri incelendi. Çıktı veya veriyi taşımaya yetecek lisans, sürdürülebilirlik ve tasarım kanıtı yok. Klinik veri kimlikleri ve dışa veri aktarımı Medloby sözleşmesiyle uyumsuz. [README.md](https://github.com/xdis/clinic-directory-search/blob/106d3cc489a566227f80db0ad4eb79e73f1b7aa9/README.md) · [index.html](https://github.com/xdis/clinic-directory-search/blob/106d3cc489a566227f80db0ad4eb79e73f1b7aa9/index.html) · [app.py](https://github.com/xdis/clinic-directory-search/blob/106d3cc489a566227f80db0ad4eb79e73f1b7aa9/app.py) · [llm_bridge.py](https://github.com/xdis/clinic-directory-search/blob/106d3cc489a566227f80db0ad4eb79e73f1b7aa9/llm_bridge.py)

#### EX07 · Fexend Blade

**REJECT_INTEGRATION** · Proje lisansı doğrulanamadı · `AI_PROVENANCE_UNVERIFIED`

Laravel 13 ve Tailwind 4 yakın. Horizon, Pulse, Telescope, Folio, Spatie, Alpine, jQuery, DataTables ve ApexCharts ile kapsam genişliyor. Composer iskelet MIT alanı şablon varlığı için tam lisans dosyası yerine geçmez. Medloby’nin tek yönetim alanı için fazla bağımlılık ve ayrı yetki/oturum sistemi. [composer.json](https://github.com/fexend/fexend-blade/blob/292567c68adb4bad340e01a2c8914a7e4ab365a4/composer.json) · [package.json](https://github.com/fexend/fexend-blade/blob/292567c68adb4bad340e01a2c8914a7e4ab365a4/package.json) · [bun.lock](https://github.com/fexend/fexend-blade/blob/292567c68adb4bad340e01a2c8914a7e4ab365a4/bun.lock) · [README.md](https://github.com/fexend/fexend-blade/blob/292567c68adb4bad340e01a2c8914a7e4ab365a4/README.md)

## G · Teknik değerlendirme

Puanlar bu sürüme ve Medloby iş akışlarına göredir. Görsel sütun, incelenen markup, bileşen ve varsa üretici ekran kaydı üzerinden puanlandı. Canlı UX testi yapılmadığı için puan tarayıcı kabulü anlamına gelmez. Bakım puanı yayın, değişiklik/test geçmişi ve sürdürülebilirlik içindir. Entegrasyon sütununda yüksek puan düşük maliyet ve düşük performans yükünü ifade eder. Tek işlevli kütüphane ve geliştirme aracı tam arayüz puanı almadı. Lisans ve AI kökeni birer ayrı kapıdır.

| Aday | Blade /20 | Tailwind 4 ve JS /15 | Görsel /15 | CRM ve sağlık /15 | Kod ve güvenlik /15 | Bakım /10 | Maliyet ve hız /10 | Toplam /100 |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| GH01 TailAdmin Laravel | 16 | 12 | 13 | 11 | 7 | 9 | 5 | 73 |
| GH02 HyperUI | 19 | 15 | 13 | 9 | 13 | 9 | 9 | 87 |
| GH03 BladewindUI | 20 | 12 | 11 | 8 | 11 | 8 | 7 | 77 |
| GH04 Bladewell | 19 | 14 | 11 | 8 | 10 | 7 | 8 | 77 |
| GH05 TailAdmin HTML | 17 | 12 | 13 | 10 | 8 | 9 | 7 | 76 |
| GH06 Cruip Mosaic Lite Laravel | 12 | 10 | 12 | 9 | 6 | 5 | 4 | 58 |
| GH07 Flowbite | 17 | 14 | 12 | 9 | 9 | 8 | 7 | 76 |
| GH08 Filament | 15 | 9 | 12 | 10 | 13 | 10 | 4 | 73 |
| GH09 Doctor Appointments | 14 | 10 | 8 | 12 | 8 | 3 | 4 | 59 |
| GH10 ICTHospital | 11 | 5 | 8 | 13 | 6 | 8 | 3 | 54 |
| GH11 MediDesk | 8 | 6 | 9 | 11 | 6 | 5 | 3 | 48 |
| GL01 Pajamas Design System | 8 | 8 | 13 | 9 | 12 | 10 | 8 | 68 |
| GL02 Adminix | 17 | 7 | 11 | 10 | 8 | 7 | 5 | 65 |
| GL03 Laravel Blade Components | 14 | 11 | 10 | 8 | 11 | 7 | 6 | 67 |
| GL04 Laravel Dev Tools | — | — | — | — | — | — | — | — |
| GL05 Lacitex | 13 | 10 | 7 | 2 | 7 | 5 | 5 | 49 |
| GL06 Dental Clinic Website Template | 6 | 7 | 12 | 10 | 8 | 5 | 4 | 52 |
| GL07 Clinic Booking App Template | 3 | 7 | 11 | 12 | 7 | 5 | 2 | 47 |
| EX01 Tabler | 13 | 6 | 13 | 10 | 9 | 9 | 5 | 65 |
| EX02 FullCalendar | — | — | — | — | — | — | — | — |
| EX03 Chart.js | — | — | — | — | — | — | — | — |
| EX04 GitLab UI eski depo | 8 | 5 | 10 | 8 | 7 | 3 | 4 | 45 |
| EX05 Bahmni Patient Portal | 4 | 6 | 8 | 11 | 5 | 3 | 2 | 39 |
| EX06 Clinic Directory Search | 3 | 3 | 7 | 9 | 4 | 2 | 2 | 30 |
| EX07 Fexend Blade | 17 | 12 | 10 | 8 | 7 | 6 | 5 | 65 |

## Kaynak sabitleme, sürüm ve demo kaydı

Kuruluş ve son commit tarihleri Türkiye saatine çevrildi. Commit, incelemede okunan arşiv pinidir. Sürüm sütunu yayımlanmış release, son etiket ve manifest sürümünü gerektiğinde ayırır. Üretici görselleri ile canlı demo ayrı kanıt olarak kullanıldı.

| Aday | İlk depo tarihi | Son commit tarihi | İncelenen SHA | Sürüm kaydı | Demo veya görsel kanıt |
| --- | --- | --- | --- | --- | --- |
| GH01 TailAdmin Laravel | 2025-11-18 | 2026-11-17 | [`1d8e0160e324c2d7457227d950971da2738d1138`](https://github.com/TailAdmin/tailadmin-laravel/commit/1d8e0160e324c2d7457227d950971da2738d1138) | 1.3.1 (manifest) | [Demo / proje sitesi](https://laravel-demo.tailadmin.com/) · ağ 403 · [Depodaki görsel](https://github.com/TailAdmin/tailadmin-laravel/blob/1d8e0160e324c2d7457227d950971da2738d1138/tailadmin-laravel.png) |
| GH02 HyperUI | 2021-11-12 | 2026-11-27 | [`c5db9e610259ffda64e3c4b2576175bdb5fe2719`](https://github.com/markmead/hyperui/commit/c5db9e610259ffda64e3c4b2576175bdb5fe2719) | [astro](https://github.com/markmead/hyperui/releases/tag/astro) | [Demo / proje sitesi](https://hyperui.dev) · ağ 403 |
| GH03 BladewindUI | 2022-04-11 | 2026-09-10 | [`29adfefb751278327edd229effba25c11438e4cd`](https://github.com/bladewindui/ui/commit/29adfefb751278327edd229effba25c11438e4cd) | [v5.1.0](https://github.com/bladewindui/ui/releases/tag/v5.1.0) | [Demo / proje sitesi](https://bladewindui.com/component/table) · ağ 403 |
| GH04 Bladewell | 2026-10-02 | 2026-11-24 | [`ba7042b7a313e8b6cf52a1bb77e7b500035d29f2`](https://github.com/rkwebforge/bladewell/commit/ba7042b7a313e8b6cf52a1bb77e7b500035d29f2) | [v1.5.6](https://github.com/rkwebforge/bladewell/releases/tag/v1.5.6) | [Demo / proje sitesi](https://www.bladewellui.com/) · ağ 403 |
| GH05 TailAdmin HTML | 2023-01-24 | 2026-11-17 | [`edc46adc78e44ff8ffa6d9d72c8554aff2eb9440`](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/commit/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440) | 2.5.1 (manifest) | [Demo / proje sitesi](https://demo.tailadmin.com/) · ağ 403 · [Depodaki görsel](https://github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template/blob/edc46adc78e44ff8ffa6d9d72c8554aff2eb9440/banner.png) |
| GH06 Cruip Mosaic Lite Laravel | 2022-07-20 | 2025-02-04 | [`c14c670710e54db922ec2ae3b2b5356c202d9130`](https://github.com/cruip/laravel-tailwindcss-admin-dashboard-template/commit/c14c670710e54db922ec2ae3b2b5356c202d9130) | [4.0.1](https://github.com/cruip/laravel-tailwindcss-admin-dashboard-template/releases/tag/4.0.1) | [Demo / proje sitesi](https://mosaic.cruip.com/?template=laravel) · ağ 403 |
| GH07 Flowbite | 2021-07-28 | 2026-06-27 | [`232ebdb33a9e37b31b293b9988d89b862ee121e5`](https://github.com/themesberg/flowbite/commit/232ebdb33a9e37b31b293b9988d89b862ee121e5) | [v4.0.2](https://github.com/themesberg/flowbite/releases/tag/v4.0.2) | [Demo / proje sitesi](https://flowbite.com/docs/components/dropdowns/) · ağ 403 · [Depodaki görsel](https://github.com/themesberg/flowbite/blob/232ebdb33a9e37b31b293b9988d89b862ee121e5/static/images/github/tables.jpg) |
| GH08 Filament | 2020-03-19 | 2026-11-27 | [`9addd3ed980c8e26dd5e486d38b80a0406dbc8db`](https://github.com/filamentphp/filament/commit/9addd3ed980c8e26dd5e486d38b80a0406dbc8db) | [v5.12.0](https://github.com/filamentphp/filament/releases/tag/v5.12.0) · kaynak 4.x | [Demo / proje sitesi](https://demo.filamentphp.com/) · ağ 403 |
| GH09 Doctor Appointments | 2026-09-21 | 2026-09-21 | [`0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d`](https://github.com/W3bDeveloper7/doctor-appointments/commit/0dbd3e7277e0f5e92bfa7083ea21d444ecf5be2d) | — | Canlı demo doğrulanamadı |
| GH10 ICTHospital | 2020-07-08 | 2026-11-27 | [`98dc4954c2a9bea24884b829f7b7dea1faabf259`](https://github.com/ictinnovations/ICTHospital/commit/98dc4954c2a9bea24884b829f7b7dea1faabf259) | [v1.0.0](https://github.com/ictinnovations/ICTHospital/releases/tag/v1.0.0) | [Demo / proje sitesi](https://www.icthospital.com/demo/) · ağ 403 |
| GH11 MediDesk | 2025-06-30 | 2026-07-04 | [`26dbc9bc2a546898c0956aad028041d151b9a169`](https://github.com/Akshay1705/medidesk/commit/26dbc9bc2a546898c0956aad028041d151b9a169) | — | Canlı demo doğrulanamadı |
| GL01 Pajamas Design System | 2017-10-23 | 2026-11-27 | [`c05e238fb71dd39212508e6187275d1b75590ee6`](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/commit/c05e238fb71dd39212508e6187275d1b75590ee6) | [@gitlab/ui@143.1.0](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/releases/@gitlab%2Fui@143.1.0) | [Demo / proje sitesi](https://design.gitlab.com/) · ağ 403 |
| GL02 Adminix | 2023-11-21 | 2026-07-30 | [`e0536b5e3dc26db11ec6ae5f3e00d52f11132deb`](https://gitlab.com/alexkudrya91/adminix/-/commit/e0536b5e3dc26db11ec6ae5f3e00d52f11132deb) | [v1.0.1](https://gitlab.com/alexkudrya91/adminix/-/releases/v1.0.1) · v2.79.1 (etiket) | Canlı demo doğrulanamadı |
| GL03 Laravel Blade Components | 2026-03-11 | 2026-11-18 | [`4124a8ff63877b01e18e713dfa27c17559279f0f`](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/commit/4124a8ff63877b01e18e713dfa27c17559279f0f) | [3.2.7](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/releases/3.2.7) | [Bileşen örnekleri ve doküman](https://gitlab.com/zairakai/php-packages/laravel-blade-components/-/tree/4124a8ff63877b01e18e713dfa27c17559279f0f/docs) · canlı demo doğrulanamadı |
| GL04 Laravel Dev Tools | 2026-03-11 | 2026-11-23 | [`49b72823ebcb1090db429903c767a7ba27ea0568`](https://gitlab.com/zairakai/php-packages/laravel-dev-tools/-/commit/49b72823ebcb1090db429903c767a7ba27ea0568) | [5.5.0](https://gitlab.com/zairakai/php-packages/laravel-dev-tools/-/releases/5.5.0) | Canlı demo doğrulanamadı |
| GL05 Lacitex | 2023-03-24 | 2026-09-07 | [`120c9c729c26bf3b8e340e3b03705cdd4dfce81d`](https://gitlab.com/dobodev/lacitex/-/commit/120c9c729c26bf3b8e340e3b03705cdd4dfce81d) | v1.0.2 (etiket) | Canlı demo doğrulanamadı |
| GL06 Dental Clinic Website Template | 2026-11-23 | 2026-11-18 | [`19c0da91f914bfac25071c5fd899373edbabdf22`](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/commit/19c0da91f914bfac25071c5fd899373edbabdf22) | v1.0.0 (etiket) · 1.0.0 (manifest) | [Demo / proje sitesi](https://www.light-cloud.com/templates/dental-clinic-website-template) · ağ 403 · [Depodaki görsel](https://gitlab.com/light-cloud-devs/dental-clinic-website-template/-/blob/19c0da91f914bfac25071c5fd899373edbabdf22/docs/screenshots/home-phone-light.png) |
| GL07 Clinic Booking App Template | 2026-11-23 | 2026-11-21 | [`42c239a87733cb8cb263f140a8ed8d5c69080e70`](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/commit/42c239a87733cb8cb263f140a8ed8d5c69080e70) | 0.1.0 (manifest) | [Demo / proje sitesi](https://www.light-cloud.com/templates/clinic-booking-app-template) · ağ 403 · [Depodaki görsel](https://gitlab.com/light-cloud-devs/clinic-booking-app-template/-/blob/42c239a87733cb8cb263f140a8ed8d5c69080e70/docs/screenshots/book-phone-light.png) |
| EX01 Tabler | 2018-02-01 | 2026-11-27 | [`63770c4956a8d0867b9c59b1bc94d50c3dc3140e`](https://github.com/tabler/tabler/commit/63770c4956a8d0867b9c59b1bc94d50c3dc3140e) | [@tabler/core@1.7.5](https://github.com/tabler/tabler/releases/tag/%40tabler/core%401.7.5) | [Demo / proje sitesi](https://preview.tabler.io/) · ağ 403 |
| EX02 FullCalendar | 2009-11-23 | 2026-11-12 | [`4c1aa07702f76cea681aa4d3849f0c45c20ea124`](https://github.com/fullcalendar/fullcalendar/commit/4c1aa07702f76cea681aa4d3849f0c45c20ea124) | [v7.1.5](https://github.com/fullcalendar/fullcalendar/releases/tag/v7.1.5) | [Demo / proje sitesi](https://fullcalendar.io/demos) · ağ 403 |
| EX03 Chart.js | 2013-03-18 | 2026-11-27 | [`31a75bff38f1bcda9f7e51a95be1fc18d1d26c06`](https://github.com/chartjs/Chart.js/commit/31a75bff38f1bcda9f7e51a95be1fc18d1d26c06) | [v4.6.2](https://github.com/chartjs/Chart.js/releases/tag/v4.6.2) | [Demo / proje sitesi](https://www.chartjs.org/docs/latest/samples/) · ağ 403 |
| EX04 GitLab UI eski depo | 2018-06-14 | 2025-05-28 | [`8660f9fec8cb516908ea705c6a91d21c74895564`](https://gitlab.com/gitlab-org/gitlab-ui/-/commit/8660f9fec8cb516908ea705c6a91d21c74895564) | [v114.1.0](https://gitlab.com/gitlab-org/gitlab-ui/-/releases/v114.1.0) | Canlı demo doğrulanamadı |
| EX05 Bahmni Patient Portal | 2023-07-11 | 2023-09-06 | [`cab65cb4a1bc8c9ee346294acd19f3ce77e0bfc9`](https://github.com/Bahmni/patient-portal-frontend/commit/cab65cb4a1bc8c9ee346294acd19f3ce77e0bfc9) | 0.0.8 (manifest) | Canlı demo doğrulanamadı |
| EX06 Clinic Directory Search | 2026-10-17 | 2026-10-17 | [`106d3cc489a566227f80db0ad4eb79e73f1b7aa9`](https://github.com/xdis/clinic-directory-search/commit/106d3cc489a566227f80db0ad4eb79e73f1b7aa9) | — | Canlı demo doğrulanamadı |
| EX07 Fexend Blade | 2025-03-02 | 2026-03-27 | [`292567c68adb4bad340e01a2c8914a7e4ab365a4`](https://github.com/fexend/fexend-blade/commit/292567c68adb4bad340e01a2c8914a7e4ab365a4) | [v1.0.2](https://github.com/fexend/fexend-blade/releases/tag/v1.0.2) | Canlı demo doğrulanamadı |

Kamuya açık depoların kaynak arşivleri erişilebildi. Eski Lacitex yolu API’de 404 döndü ve web girişe yöneldi. Güncel yol GitLab aramasında bulunup tam SHA ile okundu. İzinli ağda canlı demo adresleri açılmadı, bu yüzden mobil davranış için üreticinin depodaki sabit görüntüsü ve markup kanıtı kullanıldı. Görüntüsü bulunmayan adaylarda tasarım puanı kaynak düzenine dayanıyor.


## Güvenlik ve kilit dosyası sonuçları

npm’in resmi advisory bulk uç noktası ve GitHub Advisory Database salt okunur sürüm eşleştirmesinde kullanıldı. npm aralıkları semver ile, Composer aralıkları Composer Semver ile tekrar filtrelendi. Tablo, ayrıştırılan kilitli paket sürümü ve eşleşen **paket/sürüm/bildirim** sayısını birlikte verir. Bir bildirim birden fazla kilitli sürüme denk gelebilir. Frontend yayın paketinin üretim ağacı, bağımlılıklarıyla birlikte tüm demo/monorepo kilidi ve geliştirme kilidi farklı kapsamlar. Tablodaki bulgular bir çalışma zamanı istismarı kanıtı değildir.

| Kaynak | Composer sürüm / eşleşme | JS sürüm / eşleşme | JS kilidi |
| --- | ---: | ---: | --- |
| Medloby | 133 / 0 | 142 / 0 | package-lock.json |
| EX01 | — | 1033 / 4 | pnpm-lock.yaml |
| EX02 | — | 2115 / 371 | pnpm-lock.yaml |
| EX03 | — | 2437 / 241 | pnpm-lock.yaml |
| EX04 | — | 1962 / 233 | yarn.lock |
| EX05 | — | 1605 / 225 | yarn.lock |
| EX06 | — | — | — |
| EX07 | 149 / 33 | 164 / 60 | bun.lock |
| GH01 | 125 / 35 | 174 / 74 | package-lock.json |
| GH02 | — | 587 / 2 | pnpm-lock.yaml |
| GH03 | — | 115 / 6 | package-lock.json |
| GH04 | — | — | — |
| GH05 | — | 612 / 36 | package-lock.json |
| GH06 | 123 / 35 | 128 / 67 | pnpm-lock.yaml |
| GH07 | — | 959 / 151 | package-lock.json |
| GH08 | 204 / 0 · 1 sürüm dışı ref | 390 / 0 | package-lock.json |
| GH09 | 117 / 2 | 158 / 10 | package-lock.json |
| GH10 | 144 / 0 · 1 sürüm dışı ref | — | — |
| GH11 | 119 / 35 | 280 / 100 | package-lock.json |
| GL01 | — | 2845 / 172 | yarn.lock |
| GL02 | — | — | — |
| GL03 | 170 / 0 | — | — |
| GL04 | 178 / 0 | — | — |
| GL05 | 184 / 7 | 128 / 83 | package-lock.json |
| GL06 | — | 357 / 0 | package-lock.json |
| GL07 | — | 674 / 2 | package-lock.json |

- **Aday kilidini uygulamaya taşıma riski.** TailAdmin Laravel, Mosaic Lite ve Fexend’in eski kilit sürümlerinde doğrudan veya geçişli bildirimler var. Örnekler TailAdmin Laravel’de CommonMark 2.7.1 ve Axios 1.11.0. Flowbite’ın kök kilidi dokümantasyon/build ağacını da içeriyor. Çekirdek ürüne ilişkin karar ayrı dağıtım ağacına göre verilmeli. Benzer ayrım Chart.js, FullCalendar, Filament ve GitLab UI monorepolarına da uygulanır. [CommonMark duyurusu](https://github.com/advisories/GHSA-3q6v-r5mr-hxv8) · [Axios duyurusu](https://github.com/advisories/GHSA-q8qp-cvcw-x6jj) · [Babel duyurusu](https://github.com/advisories/GHSA-fv7c-fp4j-7gwp)
- **ApexCharts lisans şartı.** TailAdmin Laravel kilidindeki 7.1.0 ve HTML kilidindeki 7.3.0 paketlerinin LICENSE dosyaları okundu. Community lisansının yıllık 2 milyon ABD doları gelir eşiği ve ücretli ticari/OEM seçenekleri var. Fexend’in kilitli 5.10.4 ApexCharts paket metninde de gelir ve OEM koşulları yer alıyor. Medloby’nin lisans ücreti ve sağlayıcı bağımsızlığı tercihi açısından bu grafik bağımlılığını varsayılan kabul etmiyorum. Mevcut grafikler bağımlılık eklemeden korunabilir. [7.1.0 paket](https://registry.npmjs.org/apexcharts/-/apexcharts-7.1.0.tgz) · [7.3.0 paket](https://registry.npmjs.org/apexcharts/-/apexcharts-7.3.0.tgz) · [5.10.4 paket](https://registry.npmjs.org/apexcharts/-/apexcharts-5.10.4.tgz) · [Üretici lisansı](https://apexcharts.com/license)
- **DOM, CSP ve üçüncü taraf kaynakları.** TailAdmin’in normal Alpine ifadeleri ve font isteği, Flowbite/Bladewell’in yeni DOM başlatma ve parça yenilemesi, bazı örneklerde HTML üretim yolları değerlendirildi. Mevcut CSP’yi gevşetmek bu tasarım çalışmasının ön koşulu değil. Şablonun HTML’ine hasta verisi birleştirmek yerine kaçış uygulayan Blade çıktısı ve JS metin düğümleri kullanılmalı. Alpine gerekiyorsa ayrı CSP uyumlu yapısı ve Vite derlemesi ayrıca sınanır. Tüm bir depo için XSS geçiş sonucu verilmedi. [Alpine CSP kılavuzu](https://alpinejs.dev/advanced/csp) · [Medloby CSP](app/Http/Middleware/ApplyResponseSecurity.php)
- **Harici veri, telemetri ve anahtarlar.** Şablon demo betiği, harici font, ödeme, e-posta, CAPTCHA, chatbot ve analiz entegrasyonları ayrı veri akışlarıdır. EX06’nın model hizmetine sorgu ve seçenek gönderimi README’de açıklanmış. Light Cloud Next.js sürümü Stripe/Resend seçenekleri ve sunucu oturumu tanımlar. HyperUI başlık dosyasındaki dış servis ve Bladewell CAPTCHA isteği kaynakta görüldü. Medloby arayüzü seçili görsel bileşenlerle yerel Vite derlemesi üzerinden tasarlanabilir. Sağlık araması veya hasta hesabı üçüncü taraf demo/analiz betiğine bağlanmamalı.
- **Sır taraması ve açık issue kayıtları.** Gitleaks, arşiv içeriğini 2 MiB dosya sınırıyla redakte edilmiş olarak taradı. Doküman, örnek, demo ve iki kaynak dosyada 9 biçim eşleşmesi görüldü. Anahtar geçerliliği denenmedi ve değerler rapora alınmadı. Tam Git geçmişi ve çalışma ortamı bu taramanın kapsamında değildi. Tam `security` etiketli açık issue sorgusu 25 depoda çalıştı. Dört kayıt Pajamas’ta görüldü. Issue etiketi tek başına güvenlik açığı doğrulaması sayılmadı. [Pajamas security etiketli kayıtlar](https://gitlab.com/gitlab-org/gitlab-services/design.gitlab.com/-/issues?state=opened&label_name%5B%5D=security)
- **Medloby karşılaştırması.** Aynı sürüm sorgusunda Medloby’nin 133 Composer ve 142 ayrı JS paket/sürüm girdisinde eşleşme çıkmadı. Sonuç, sorgu tarihindeki kilit kapsamına ait. Yeni uygulama güvenliği kabulü veya dış projelerin kurulmuş hâlinin denetimi anlamına gelmez.

## H–I · Ekran eşleştirmesi ve özgün tasarım yönü

Ekranlar 24 Kasım’da Medloby’nin yerel sürümünden deneme verileriyle alınan mevcut görsel kanıttır. Bu araştırmada ekranlar yeniden üretilmedi. Dış proje mobil kanıtı üretici deposuna ait olduğunda sürüm tablosunda belirtilir.

| Alan ve mevcut kanıt | İyileştirme ve uygun referans | Korunacak Medloby sözleşmesi |
| --- | --- | --- |
| [Ana sayfa](/workspace/medloby-preview/frontend/after/1440/01-ana-sayfa.png) · [Mobil](/workspace/medloby-preview/frontend/after/390/01-ana-sayfa.png) · [Klinik arama](/workspace/medloby-preview/frontend/after/1440/02-klinik-arama.png) | HyperUI’den navigasyon, kart, filtre ve dar ekran ilkeleri. Medloby için tedavi ve şehir aramasını önde tutan kısa başlık, iki aktif tedavi grubu, okunur sonuç listesi, hizmet kapsamı ve şeffaf footer. Güven öğeleri gerçek yayın durumundan gelir. | Form GET adları, aynı aktif şube eşleşmesi, Türkçe arama, sayfalama, boş ve hata durumları, kayıt/KVKK bağlantıları ve randevuya gerçek geçiş. |
| [Klinik profili](/workspace/medloby-preview/frontend/after/1440/03-klinik-profili.png) · [Mobil](/workspace/medloby-preview/frontend/after/390/03-klinik-profili.png) | HyperUI kompakt kartları ve Pajamas başlık/etiket yaklaşımı. Klinik adı ve konum, ardından şube/hekimin gerçek tedavisi ve randevu durumu. Paket varsa ilgili işlem. Light Cloud’un tek klinikli tedavi kartı yapısı gözlendi. Medloby çok klinikli listeyi kendi kaydıyla kurmalı. | `ClinicContactPublication`, aktif şube, yayıma uygun hekim, uygun şube/hekim URL’si. Onaysız fiyat, puan, yorum, kurum rozeti veya sağlık garantisi eklenmez. |
| [Hasta alanı](/workspace/medloby-preview/frontend/after/1440/08-hasta-randevulari.png) · [Görüşme ve teklif](/workspace/medloby-preview/frontend/after/390/10-gorusmeler-ve-teklifler.png) | Flowbite çekirdek form ve durum düzeni, HyperUI responsive menü. “Randevu al” adımlarında tedavi, hekim ve uygun saati sırala. Mevcut kayıt ve giriş alanlarını kısa hata metinleri ve açık odağa sahip bileşenlerle düzenle. Görüşme listesini teklif durumundan görsel olarak ayır. | #randevular, #randevu-al, #gorusmeler, #tedavi-surecim ve bildirim linkleri. Sanctum, form adları, CSRF/oturum, hata eşleşmesi, özel dosya ve teklif görünürlüğü. |
| [Klinik CRM](/workspace/medloby-preview/frontend/after/1440/13-klinik-crm.png) · [Takvim](/workspace/medloby-preview/frontend/after/390/14-klinik-takvimi.png) · [Finans](/workspace/medloby-preview/frontend/after/1440/17-finans-raporlari.png) | TailAdmin HTML’nin sidebar ve tablo yoğunluğu. Genel bakışta gerçek şube göstergeleri, ardından takvim, aday/görev, hekim/personel, şube ve finans/stok sekmeleri. Randevu günü ve durum geçişleri belirgin. Raporlar ve stokta toolbar, tablo ve durum metinleri. | Mevcut `data-crm-view` ve dallanma, şubeye özel API, rol bazlı finans, İstanbul gün/saat mantığı, mevcut randevu işlemleri ve para birimi ayrımı. |
| [Platform yönetimi](/workspace/medloby-preview/frontend/after/1440/19-platform-yonetimi.png) · [Başvurular](/workspace/medloby-preview/frontend/after/390/20-yonetim-klinik-basvurulari.png) | Filament’teki kaynak/işlem/filtre hiyerarşisi ve Pajamas tablo, filtre ve modal odak kararları. Klinik başvuruları, klinik/hesap, analitik, destek, geçmiş ve sistem durumunu mevcut sol menüye işlevsel gruplarla yerleştir. Mobilde tablo sütun önceliği ve açık aksiyon adı. | `/yonetim`, sunucu rolüne göre çalışma alanı, support/admin kapsamı, `data-admin-*`, yönetim geçmişi ve yetki değiştirme işlemleri. |
| [Ortak bileşenler](/workspace/medloby-preview/klinik-rehberi/01-bilesenler-masaustu.png) · [Mobil](/workspace/medloby-preview/klinik-rehberi/01-bilesenler-mobil.png) | Çalışma kopyasındaki Medloby taslağı üzerinden yerel tipografi ve tasarım değerleri, HyperUI/Flowbite örneklerinden form ve etiket ilkeleri, Pajamas durumu/odak yöntemi. CSS sınıflarına katman ve kapsam sınırı koy. | `offer-button`, `offer-control`, `offer-dialog`, native dialog, form label ve hata bağlantıları. Bileşen önizlemesi etkin bir Medloby sayfası değil. |

Görsel karar kamuya açık alanda sakin renk, kısa metin, işlevsel kart ve gerçek klinik bilgisi. Yönetim tarafında yoğun bilgi, kompakt navigasyon ve doğrulanabilir veriye dayanan özet. Sağlık tanıtımı, klinik/hekim fotoğraf hakları, kullanıcı yorumu, sağlık hizmeti iddiaları, fiyat ve KVKK için yayın koşulları ayrıca değerlendirilir. Medloby’nin mevcut ilk iki tedavi alanı diş ve saç ekimi. [Mevcut ürün politikası](PROJE-YOL-HARITASI.md) · [Resmî Gazete dizini](https://www.resmigazete.gov.tr/eskiler/2025/11/20251112.htm)

## J · Nihai kısa liste

| Sıra | Kaynak ve karar | Kullanılabilecek fikir | Entegrasyon koşulu |
| --- | --- | --- | --- |
| 1 | **HyperUI · REFERENCE_ONLY** | Kamuya açık ana sayfa, klinik kartı ve ortak HTML/Blade form mimarisi | İlke düzeyinde düşük maliyet. Hazır kaynak kullanımı için ilgili dosya ve görsel lisansı ile üretim kökeni teyidi. |
| 2 | **TailAdmin HTML · REFERENCE_ONLY** | Klinik CRM sol menüsü, dashboard yoğunluğu, tablo ve rapor düzeni | UI ilkesi orta maliyet. Tam paket için Webpack/Alpine, Vite, CSP, font ve ApexCharts ayrı inceleme gerektirir. |
| 3 | **Filament · REFERENCE_ONLY** | Platform yönetiminde tablo, filtre, kayda bağlı işlem ve yetki kapsamı | İlkeleri mevcut Blade paneline uygulama orta maliyet. Filament paneliyle tam geçiş yüksek maliyetli ve bu araştırmanın dışında. |
| 4 | **Pajamas · REFERENCE_ONLY** | Erişilebilir tablo, durum, modal odak yönetimi ve tasarım katkı yöntemi | Görsel kılavuz düşük maliyetli. Vue tabanlı uygulama, GitLab markası ve sembolleri aktarım adayı değil. |
| 5 | **Flowbite çekirdek · REFERENCE_ONLY** | Ortak form, filtre, dropdown ve boş durum örnekleri | Görsel ilke düşük maliyet. JS otomatik başlatma ve Pro kapsamı için ayrı karar ve test. |

**Eliminasyon.** Doctor Appointments, MediDesk, Lacitex, Clinic Directory Search ve Fexend için proje lisansı veya uygunluk kanıtı yetersiz. Light Cloud iki şablonu AI üretim kökeni doğrulanamadığı ve uygulama mimarisi farklı olduğu için elendi. ICTHospital GPL ve ayrı yetki/işletim katmanı nedeniyle kod aktarımına alınmadı. Mosaic Lite özel lisansın dağıtım kapsamı teyit bekliyor. Zairakai Blade Components kilitli Laravel sürümünde engelli. Laravel Dev Tools, çalışma kopyasına kurulum ve hook değişikliği yapabilen yardımcı araç. GitLab UI eski repo taşınmış, Bahmni React/FHIR ve MPL kapsamıyla ayrı alan.

### Gelecekteki uygulama sırası ve gerekli kararlar

1. **Kamuya açık site.** Önce ana sayfa, gerçek arama sonucu ve klinik profili bir bütün olarak tasarlanır. Çalışan Blade rotaları ve arama verisi kullanılır. İlk görsel kabul mobil ve masaüstü ana sayfadan randevu girişine kadar üç ekranda yapılır. Orta entegrasyon maliyeti.
2. **Ortak görünüm ve hasta alanı.** Kabul edilen tipografi, buton, form, durum ve diyalog kararları hasta arayüzüne alınır. İlk şifre, doğrulama, bekleme listesi, teklif ve özel indirme akışları için mevcut test/rol seti korunur. Orta entegrasyon maliyeti.
3. **Klinik CRM.** Şube seçimi, takvim, aday, görev, hekim/personel ve finans/stok görünümü sırayla işlenir. Finans metriklerinden yeni hesap çıkarılmaz. Personel ve klinik sahibiyle izin sınırı ve eşzamanlılık testleri yapılır. Orta-yüksek entegrasyon maliyeti.
4. **Platform paneli.** Mevcut yönetim paneli içindeki tablo ve işlem düzeni iyileştirilir. Destek görevlisine göre ayrı sunucu şablonu ve rol yetkileri sınanır. Orta-yüksek entegrasyon maliyeti.
5. **Teslim kabulü.** Önce ve sonra ekran kayıtları, klavye ve mobil, CSP, Node oturum, SQLite/PostgreSQL regresyon ve Vite üretim derlemesi. Dış kaynak kullanılacaksa dosya bazlı lisans, telif bildirimi, varlık hakları, doğrulanabilir AI üretim kapsamı ve ücretli/harici sağlayıcı koşulu kaydedilir. Yeni paket, ücretli varlık, resmî logo, kamuya açık hekim içeriği ve sağlık yayını için gerekli proje sahibi kararları ayrı alınır.

**Nihai hüküm.** Tüm zorunlu depoların kaynak incelemesi tamamlandı. Tasarım kapısı, hazır şablonların doğrudan kurulumunu destekleyen doğrulanmış aday üretmedi. Kamuya açık Medloby için özgün, klinik odaklı Blade tasarımı ve yukarıdaki beş kaynakla referans incelemesi öneriliyor. Bu rapor tek yeni Medloby dosyasıdır. Git gönderimi ve production kurulumu yapılmadı.
