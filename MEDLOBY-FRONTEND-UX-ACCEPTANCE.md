# Medloby frontend tasarımı ve kabul kaydı

**24 Kasım 2026 · Yerel arayüz kabulü**

| Git kontrolü | Sonuç |
| --- | --- |
| Depo ve dal | `medloby/medloby` · Yerel `work` |
| Başlangıç, GitHub `main` ve ortak ata | `541056cc2d99e9f57590a3ab5c92fde7ba4d917c` |
| Başlangıç farkı ve çalışma ağacı | 0 ileri, 0 geri. Çalışma ağacı temizdi. |
| Teslim kapsamı | Yerel Git teslimi. GitHub gönderimi ve bu sürümün hosted CI kabulü bekliyor. |

## Kaynak incelemesi ve tasarım

Blade ekranları, CSS ve Vite giriş dosyaları, JavaScript modülleri, web ve API rotaları ile mevcut testler incelendi. Uygulama `kaynak → modül → seçici → yetkili API` eşleşmesiyle ele alındı. Klinik araması ve CRM özetindeki ek alanlar mevcut HTTP sözleşmelerine eklendi. Auth, iş verisi, finans ve randevu işlemleri mevcut servisler üzerinden çalışıyor.

Tasarımda kırık beyaz zemin, koyu yeşil işlem rengi, Instrument Sans, ince sınırlar ve ölçülü yuvarlatma kullanıldı. Kamuya açık site klinik keşfine, çalışma alanı randevu ve klinik işlemlerine, platform paneli yönetim ve denetime göre düzenlendi. `offer-button`, `offer-control` ve `offer-dialog` sınıfları eski seçicileriyle çalışıyor. Ortak marka işareti ve wordmark bir tasarım adayıdır. Resmî marka onayı bekliyor. [Tasarım sistemi](resources/css/app.css) · [Marka bileşeni](resources/views/components/medloby-brand.blade.php)

**Referans araştırmasının sınırı.** Doctolib, DoktorTakvimi, Zocdoc, Bookimed ve FlyMedi ana sayfalarına erişim bu ortamda 403 ile reddedildi. Bu platformların güncel mobil ve oturumlu akışları karşılaştırılamadı. Tasarım kararları Medloby’nin gerçek akışları, mevcut görünümün tarayıcı incelemesi ve erişilebilen erişilebilirlik ve performans kaynakları üzerinden verildi. [WCAG 2.2](https://www.w3.org/TR/WCAG22/) · [WCAG kaynak deposu](https://github.com/w3c/wcag) · [Web Vitals](https://github.com/GoogleChrome/web-vitals)

## Ekran envanteri ve uygulama

| Alan | Önceki durum ve yerel teslim |
| --- | --- |
| Ana sayfa | Hero paket aramasına gidiyordu. Birincil arama artık klinik veya tedaviyi il/ilçe ile birlikte klinik dizininde arıyor. Diş ve saç ekimi bağlantıları gerçek tedavi veya branş filtresine bağlı. İşleyiş, klinik başvurusu, SSS ve Politikalar doğrudan erişilebilir. |
| Klinik arama | Sonuç sayısı, etkin filtreler, filtre temizleme, boş durum, şube tedavileri ve uygun şubede randevu bağlantısı eklendi. Türkçe klavye eşlemesi, aynı aktif şubede filtreleme ve sayfalama korundu. |
| Klinik profili | Sayfa konumu, şube ve şehir özeti, çevrimiçi randevu durumu, tedavi listesi ve hekim bağlantıları açık bir sıraya alındı. İletişim alanları yayın izniyle geliyor. Hekim ve şube randevu bağlantıları mevcut rezervasyon akışını açıyor. |
| Tedavi kataloğu | Arama, kapsam ve kartlar ortak yüzey diline alındı. Katalogdan hesaba geçiş ve kliniğe göre filtreleme mevcut veriler üzerinden çalışıyor. Teklif fiyatı, yetkili görüşmede gösteriliyor. |
| Giriş ve kayıt | Hasta ve klinik girişleri, şifre yenileme, kayıt diyalogları ve e-posta doğrulama aynı tasarım dilini kullanıyor. Klinik başvurusu geçerli sözleşme altında gönderildiğinde onay bekliyor. |
| Hasta çalışma alanı | Klinik araması, katalog, görüşmeler ve teklifler, randevular, tedavi süreci, bildirimler ve destek bir menüden erişiliyor. Randevu kaydı klinik veya hekim seçiminden başlıyor. `Randevularım` mevcut kayıtları gösteriyor. |
| Görüşmeler ve teklifler | Görüşme listesi ile konuşma, mesaj ve teklif ayrıntısı görsel olarak ayrıştırıldı. Mevcut iletişim, özel dosya ve teklif işlemleri kullanılıyor. |
| Klinik CRM | Genel bakış, takvim, hasta adayları ve takipler, şubeler, klinik ayarları, hekim/personel/tedavi, finans, stok ve raporlar yetkiye göre gezinme alanına alındı. Genel bakış seçili şubedeki İstanbul takvim gününe denk gelen randevu sayısını, görevleri, takipleri ve adayları gösteriyor. |
| Klinik takvimi ve aday takibi | Gün seçimi, randevu listesi ve randevu kartı panel üzerinden açılıyor. Yönetim özetindeki kayıt veya CRM görüşmesinden dönüş doğru şube bağlamını ve paneli seçiyor. PDF randevu kartı gerçek tarayıcıda indirildi. |
| Finans, stok ve raporlar | Gelir, gider, tahsilat, bakiye, stok, dönem ve hekim raporları mevcut yetki ve hesaplamalarla çalışıyor. Yatay kaydırılan tablolar klavye odağı ve erişilebilir bölge adı aldı. Para birimleri hesapta ayrı tutuluyor. |
| Platform yönetimi | `/yonetim` aynı giriş ve rollerle çalışıyor. Klinikler, içerik, analitik, işlem geçmişi ve sistem durumu kolay taranan bir sol menüde. Mobil menü ve aktif sayfa durumu eklendi. Tarayıcı geri düğmesi raporlardan genel bakışa dönüyor. |
| Destek ve bildirimler | Hasta ve klinik diyalogları ortak kontrol ve odak stilini kullanıyor. Platform destek görevlisi kendi atama alanını görüyor. Yönetici araçları rol sınırı içinde. |
| Kamuya açık metinler | Kliniklerin sunduğu sağlık hizmeti ile Medloby’nin yazılım rolü açıklandı. Katalog ve profil, mevcut yayın denetimlerinden geçen alanları gösteriyor. Politika sayfalarının taslak ve resmî yayın kuralları korunuyor. |

### Doğrulanmış sorunlar

- **UX_DEFECT / FUNCTIONAL_DEFECT.** Açılış araması paket kataloğuna gidiyordu. Birleşik klinik/tedavi araması, mevcut klinik dizininin doğrulama ve sorgu yoluna bağlandı. [Klinik dizini](app/Http/Controllers/ClinicDirectoryController.php) · [Arama testi](tests/Feature/ClinicDirectoryTest.php)
- **VISUAL_INCONSISTENCY.** Klinik ekranlarında modüller uzun açılır bölümler hâlinde sıralanıyordu. Menü seçili bölümü ön plana alıyor. Mevcut alt formlar ve modül olayları korunuyor. [CRM](resources/views/clinic-crm.blade.php) · [Panel davranışı](resources/js/clinic-crm.js)
- **RESPONSIVE_DEFECT.** Başlangıç sürümünde stok ekranı 390 px görünümde 440 px genişliğe taşıyordu. Panel alt sınırları ve çalışma alanı yerleşimi düzeltildi. Son kontrolde 390 px stok ve diğer ölçülen durumlarda sayfa taşması görülmedi.
- **ACCESSIBILITY_DEFECT.** Hekim randevu işlemi ve aday ayrıntı düğmesinin erişilebilir adında görünür metnin tamamı bulunmuyordu. Görünür metin erişilebilir ada alındı. İçeriğe geçiş, klavye odağı, modal kapanışı, dokunma hedefleri ve hareket azaltma desteği düzenlendi. [Klinik profili](resources/views/clinic-directory/show.blade.php) · [Aday işlemleri](resources/js/crm-leads.js)
- **PERFORMANCE_ISSUE.** Tek JavaScript dosyası hasta/klinik ve platform yönetimi için tüm modülleri yüklüyordu. Giriş tanıyıcısı ilgili çalışma alanının parçasını yüklüyor. Ana sayfa iki yerel WebP boyutu arasından ekran genişliğine uygun olanını seçiyor. [Vite giriş noktası](resources/js/app.js)
- **LEGAL_APPROVAL_REQUIRED.** 12 Kasım 2025 Resmî Gazete sayısının dizininde sağlık tanıtımı yönetmeliği doğrulandı. Yönetmelik metnine erişim denemeleri süre aşımına uğradı. İlk klinik, hekim, katalog ve hukuk metinlerinin yayın onayı bekliyor. [Resmî Gazete dizini](https://www.resmigazete.gov.tr/eskiler/2025/11/20251112.htm) · [Yayın politikası taslağı](resources/views/policies/pages/yayin-politikasi.blade.php)

## Tarayıcı, erişilebilirlik ve performans

Chromium ile 320, 375, 390, 768, 1024 ve 1440 px genişliklerde **106 sayfa durumu** ölçüldü. Anonim ziyaretçi, hasta, klinik sahibi, finans yetkili ve yetkisiz şube personeli, platform yöneticisi ve destek görevlisi deneme hesapları kullanıldı. 390 ve 1440 px’de her sürümden 23’er ekran durumu kaydedildi. Yeni sürümde açık ve koyu renk tercihlerinde ayrı ayrı 46 durum axe-core 4.14.1 ile tarandı. Taranan WCAG 2.2 AA kurallarında ihlal bildirilmedi. Klavye ile içeriğe geçiş, mobil menü açma/kapatma, Esc ile diyalog kapatma, kapanış sonrası odağa dönüş ve yönetim ekranında geçmiş gezinmesi denendi.

Ayrı bir deneme veritabanında mobil hasta kaydı e-posta doğrulama ekranına ulaştı. Klinik başvurusu CRM’i açmadan kaydedildi. Hasta randevusu kaydedilip randevu listesinde görüldü, görüşmeye mesaj yazıldı ve klinik takviminden PDF alındı. Ekran kayıtlarında yalnızca deneme verileri var. Karşılaştırmalar `/workspace/medloby-preview/frontend/{before,after}/{390,1440}` altında. Koyu renk görüntüleri `after-dark`, ölçümler `metrics` dizininde. Ekran okuyucu ve farklı tarayıcı motorlarıyla fiziksel cihaz kabulü bekliyor.

Aynı bulut bilgisayarındaki önceki ve sonraki sürümlerde, varsayılan mobil ve masaüstü Lighthouse 13.6 emülasyonu kullanıldı. INP, aynı konum girişine dokuz etkileşim uygulanan üç Chromium denemesinin medyanıdır. Bunlar laboratuvar sonuçlarıdır. Canlı RUM ve 75. yüzdelik alan metrikleri mevcut değil.

| Ana sayfa | Mobil önce → sonra | Masaüstü önce → sonra |
| --- | --- | --- |
| Lighthouse performans | 97 → 99 | 100 → 100 |
| Lighthouse erişilebilirlik | 100 → 100 | 100 → 100 |
| LCP | 2,55 → 2,25 sn | 0,56 → 0,48 sn |
| CLS | 0 → 0 | 0 → 0 |
| INP | 32 → 32 ms | 16 → 16 ms |
| Toplam engelleme süresi | 5 → 0 ms | 0 → 0 ms |

| Derleme boyutu | Önce | Sonra |
| --- | ---: | ---: |
| Ortak uygulama CSS, ham / gzip | 42,3 / 8,4 KB | 69,4 / 13,1 KB |
| Tüm arayüzün JS girişi, ham / gzip | 192,8 / 56,9 KB | 2,6 / 1,2 KB |
| Hasta/klinik JS parçası, ham / gzip | Tek giriş dosyasında | 144,7 / 43,2 KB |
| Platform yönetimi JS parçası, ham / gzip | Tek giriş dosyasında | 35,1 / 11,3 KB |
| Ortak çalışma alanı JS parçası, ham / gzip | Tek giriş dosyasında | 15,0 / 5,5 KB |
| Açılış görseli | 131,6 KB | 640 px mobil yaklaşık 33 KB, 1120 px yaklaşık 88 KB |

Instrument Sans, projede zaten bulunan SIL OFL 1.1 lisanslı yazı tipidir. Tailwind CSS MIT lisans bildirimi depoda mevcut. Açılıştaki görsel Medloby için üretilmiş temsili bir diş hekimliği eğitim modelini gösterir. İki WebP dosyası ve özgün SVG işareti yerelden sunuluyor. Uygulamanın Composer ve npm kilit dosyaları aynı. Lighthouse, axe ve ölçüm aracı geçici test dizininde kuruldu. [Instrument Sans lisansı](public/fonts/instrument-sans/OFL.txt) · [Tailwind CSS lisansı](public/licenses/Tailwind-CSS.txt)

## Regresyon ve güvenlik

| Denetim | Yerel kanıt |
| --- | --- |
| SQLite | 1.157 başarılı test ve 7.264 doğrulama. PostgreSQL’e özgü üç test PostgreSQL koşusunda çalıştı. |
| PostgreSQL 17.12 | 1.160 başarılı test ve 7.287 doğrulama. |
| Hedefli regresyon | Klinik arama ve CRM özetinde 21 test, 146 doğrulama geçti. Güvenlik, yetki ve eşzamanlılık odak koşusunda 41 test, 381 doğrulama geçti. |
| Arayüz derlemesi | Vite üretim derlemesi, Blade önbelleği, PHP ve JS sözdizimi denetimi geçti. Node oturum testlerinin dördü başarılı. |
| Güvenlik | Tam regresyon, CSP, özel dosya indirme, şube ve platform rolü ile eşzamanlılık senaryolarını içerdi. Tarayıcı koşularında JavaScript ve CSP hatası görülmedi. Gitleaks kaynak ve derlemede bulgu vermedi. |
| Bağımlılıklar | npm denetimi sıfır bulgu verdi. Composer’ın Packagist denetim POST isteği ortamda engellendi. GitHub Advisory Database, kilitli 133 PHP paket sürümünde eşleşen bildirimi sıfır döndürdü. |

## Değişiklik haritası

- Kamuya açık site ve tasarım. `resources/views/welcome.blade.php`, `resources/views/clinic-directory/`, `resources/views/components/`, `resources/css/{app,public,workspace}.css`, `public/images/medloby-clinic-guide*.webp`.
- Hasta ve katalog. `resources/views/package-offers.blade.php`, `resources/views/package-discovery.blade.php`, `resources/views/patient-{appointments,booking,journey}.blade.php`, `resources/views/password-reset.blade.php`, `resources/js/{app,package-offers,workspace-navigation}.js`.
- CRM ve iş ekranları. `resources/views/clinic-{crm,finance-reports,management}.blade.php`, `resources/js/{clinic-crm,crm-leads}.js`, `app/Http/Controllers/{ClinicDirectoryController,CrmDashboardController}.php`.
- Yönetim ve destek. `resources/views/platform-{admin,admin-workspace,support-workspace}.blade.php`, `resources/js/platform-admin.js`.
- Regresyon. `tests/Feature/{ExampleTest,ClinicDirectoryTest,CrmDashboardControllerTest}.php`.

## Yayın kararı

Yerel arayüz ve test kabulü tamamlandı. Çalıştırılan akışlarda açık kalan ürün hatası saptanmadı. Canlı yayın için resmî marka işareti, gerçek klinik ve hekim kayıtları, katalog içeriği ve hukuk/KVKK onayı bekliyor. Yayın altyapısı ve gerçek SMTP teslimatı ana kabul envanterinde izleniyor. **Hostinger ve Clinic AI Premium ertelendi.** [Üretim kabulü](MEDLOBY-TAMAMLAMA-ENVANTERI.md)

## 30 Kasım 2026 yerel klinik rehberi kabulü

**GitHub `main`** `541056cc2d99e9f57590a3ab5c92fde7ba4d917c` ve CI #100 başarılı. **Yerel arayüz teslimi** `88da23b`, `4adba3c` ve `b5295d1` kod ve kabul kayıtlarını içeriyor. Bu sürümün GitHub gönderimi ve aynı commit için Actions kabulü bekliyor. [GitHub Actions #100](https://github.com/medloby/medloby/actions/runs/45351841206)

- Ana sayfada diş ve saç ekimi bağlantıları, arama ve filtreler aynı bölümde görünür. Kategori görselleri yerel WebP dosyaları olarak sunulur.
- Klinik araması ve profili mevcut şube, hekim ve randevu verilerine bağlı. Geçersiz sonuç sayfaları filtreleri koruyarak son geçerli sayfayı açar. Sayfalama düğmeleri ve ekran okuyucu etiketleri Türkçe.
- Mobil menü bağlantı seçilince, `Esc` ile veya klavye odağı menünün dışına çıkınca kapanır. Dokunma alanları ve %200 metin boyutunda sütun yerleşimi doğrulandı.

| Denetim | Sonuç |
| --- | --- |
| SQLite | 1.157 başarılı test, 7.273 doğrulama. Üç PostgreSQL yedekleme testi SQLite koşusunda atlandı. |
| PostgreSQL 17.12 | 1.160 başarılı test, 7.296 doğrulama. Üç yedekleme senaryosu çalıştı. |
| Derleme ve tarayıcı | Vite, dört Node testi, 15 otomatik erişilebilirlik taraması, klavye ve Türkçe sayfalama regresyonları geçti. |
| Paket ve gizli anahtar denetimi | npm ve Gitleaks taranan kaynakta bulgu vermedi. Packagist denetim isteği yerel ağda 403 döndürdü. Alternatif GitHub Advisory Database taramasında kilitli 133 Composer sürümü için eşleşme bulunmadı. |

Sunucuda çalışma, gerçek cihaz ve ekran okuyucu denemesi, ilk canlı klinik ve hasta provası ile yayın onayları bekliyor. [Yayın kabulü](MEDLOBY-TAMAMLAMA-ENVANTERI.md#13-toplu-yayın-hazırlığı-ve-kabul)
