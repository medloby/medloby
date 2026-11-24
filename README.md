<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Medloby proje yol haritası

Uygulama mimarisi, tamamlanan işler, eksikler ve geliştirme sırası proje yol haritasında tutulur. [Proje yol haritası](PROJE-YOL-HARITASI.md)

Güncel modül kabulü, kod bulguları, test kanıtları ve yayını bekleten kararlar ana envanterde yer alır. [Tamamlama ve yayın raporu](MEDLOBY-TAMAMLAMA-ENVANTERI.md)

Önceki ve yeni arayüzün tarayıcı, erişilebilirlik ve performans sonuçları frontend kabul kaydında yer alır. [Frontend kabulü](MEDLOBY-FRONTEND-UX-ACCEPTANCE.md)

`main` dalındaki yazılım teslimi ve GitHub Actions kabulü, aynı commit’in CI çalışması üzerinden izlenir. Canlı yayın koşulları aşağıdaki listede tutulur. [Teslim kaydı](MEDLOBY-TAMAMLAMA-ENVANTERI.md#12-github-teslimi-ve-actions-kabulü) · [Medloby CI](https://github.com/medloby/medloby/actions/workflows/ci.yml?query=branch%3Amain)

## Kurulum gereksinimleri

Medloby ve kilitli PHP paketleri için en düşük sürüm PHP 8.4.1’dir. GitHub Actions, PHP 8.4 serisinin güncel sürümü ve Node.js 24 ile derleme ve test yapar.

Platform yöneticileri `/yonetim` üzerinden ayrı giriş yapar. **Sistem durumu** ekranında kurulu sürümü göstermek için dağıtımda `MEDLOBY_RELEASE_VERSION` ayarına Git commit kimliği veya sürüm etiketi girilebilir. [Yönetim envanteri](ADMIN-TAMAMLAMA.md)

Yerel geliştirmede `MEDLOBY_POLICY_PREVIEW=true` ile Politika ve KVKK sayfalarını kurgu işletmeci ve iletişim bilgileriyle inceleyebilirsin. Demo modu `APP_ENV=local` ortamında çalışır. Sayfalar demo etiketi taşır ve gerçek yayın kontrolünde ayrı değerlendirilir.

## Medloby yayına çıkmadan önce

Güvenlik, performans, SEO ve yayın kabulü denetimleri tek envanterde izlenir. [Güvenlik ve yayın envanteri](GUVENLIK-YAYIN-ENVANTERI.md)

Yerel hazırlık sonuçları ve canlı ortamda tamamlanacak işler toplu kabul kaydında yer alır. [Toplu yayın hazırlığı](MEDLOBY-TAMAMLAMA-ENVANTERI.md#13-toplu-yayın-hazırlığı-ve-kabul)

- [ ] **Yayın ortamını hazırla.** Alan adını, HTTPS’i, uygulama sunucusunu ve veritabanını belirle. Web sunucusunun kökünü `public` dizinine yönelt. Üretim bağımlılıklarını `composer install --no-dev` ile kur ve arayüzü derle. Yayın ayarlarını ve gizli anahtarları sunucudan yönet. Şema güncellemelerini önce deneme veritabanında uygula ve `medloby:release-check` çıktısını doğrula. [Teknik kontrol](#yayın-öncesi-teknik-kontrol)
- [ ] **İşletmeci ve iletişim bilgilerini doğrula.** Resmî unvanı ve yazılı KVKK başvurularının gönderileceği posta adresini `MEDLOBY_OPERATOR_LEGAL_NAME` ve `MEDLOBY_OPERATOR_POSTAL_ADDRESS` ayarlarına gir. Elektronik başvuru için kullanılacak e-posta ve KEP adreslerini `MEDLOBY_PRIVACY_EMAIL` ve `MEDLOBY_PRIVACY_KEP` ayarlarına gir. Destek ve içerik editörü adreslerini `MEDLOBY_SUPPORT_EMAIL` ve `MEDLOBY_EDITOR_EMAIL` ayarlarına gir. Yayın kontrolü girilen elektronik adreslerin biçimini doğrular.
- [ ] **Veri saklama ve işleme kurallarını onayla.** Kayıt gruplarının kesin saklama sürelerini ve sağlık verilerinin hangi şartlarla işleneceğini belirle. [Veri işleme ve saklama planı](resources/contracts/medloby-veri-isleme-ve-saklama-taslagi.md)
- [ ] **Onaylı KVKK metinlerini ve klinik üyelik sözleşmesini yayımla.** Veri işleme ve saklama planı doğrulanıp metinler onaylandığında `MEDLOBY_PRIVACY_PUBLISHED` ayarı hasta ve klinik aydınlatma sayfalarını açar. Klinik üyelik sözleşmesi yönetim ekranından kendi sürümü ve yürürlük tarihiyle yayımlanır. [Klinik üyelik taslağı](resources/contracts/medloby-klinik-uyelik-taslak.txt)
- [ ] **Ana sayfadaki politika metinlerini gözden geçir.** Ana sayfanın **Politikalar** bölümündeki sayfalar önizlemede taslak olarak görünür. Onaylı metinler, yayımlanmış KVKK aydınlatmaları ve doğrulanmış iletişim ayarlarıyla birlikte `MEDLOBY_POLICIES_PUBLISHED=true` ayarı kullanılır. Çerez metnini canlı sitedeki çerez ve tarayıcı depolamasıyla karşılaştır. [Politika metinleri](resources/views/policies/pages)
- [ ] **İlk klinikleri ve kamuya açık içeriği doğrula.** İlk başvurular için işletmeci ve ruhsat doğrulama yöntemini belirle. Yayımlanacak klinik, hekim, tedavi ve paket bilgilerini içerik kurallarına göre incele. [İçerik ve yayın onayı](PROJE-YOL-HARITASI.md#4-kamuya-açık-site-ve-yayın-içeriği)
- [ ] **Üretim yedeklemesini kur ve geri yüklemeyi doğrula.** Seçilen veritabanı ve dosya depolaması için şifreli yedek konumunu, çalışma sıklığını, erişim yetkilerini ve saklama süresini belirle. Geri yükleme, şema değişikliği ve geri dönüşü üretimden ayrı bir kopyada prova et. [SQLite provası](#yerel-sqlite-yedekleme-ve-geri-yükleme) · [PostgreSQL provası](#postgresql-ve-özel-dosya-yedekleme-provası)
- [ ] **İlk platform yöneticisini oluştur.** Şema kurulduktan ve yedekleme provası doğrulandıktan sonra yetkili işletmeci hesabını terminalden oluştur ve yönetim ekranına girişini dene. [İlk yönetici kurulumu](#ilk-platform-yöneticisi)
- [ ] **Canlı e-posta gönderimini aç.** Site geliştirmesi tamamlandığında yetkili gönderici adresini ve destek adresini belirle. Canlı ortamda SMTP sunucusunu ve portunu yapılandır, gerekiyorsa erişim bilgilerini gizli ayarlara ekle. `APP_URL` değerini Medloby’nin HTTPS adresine ayarla. Geçici SMTP hatalarında yeniden deneme için kuyruk işçisinin deneme sayısını ve bekleme süresini ayarla. Başarısız işleri `php artisan queue:failed` ile kontrol et. Klinik başvurusunun onay ve ret e-postalarını, hasta doğrulamasını, şifre yenilemeyi ve yeni randevu e-postalarını gerçek bir test gelen kutusunda doğrula. [Klinik başvuru testleri](tests/Feature/ClinicAccountOnboardingTest.php) · [Hasta kaydı testleri](tests/Feature/PatientRegistrationTest.php) · [Randevu e-postası provası](tests/Feature/AppointmentNotificationTest.php) · [Şifre yenileme testleri](tests/Feature/AccountPasswordResetTest.php)
- [ ] **Yayın koşullarında ilk klinik ve hasta akışını prova et.** HTTPS, seçilen veritabanı, dosya depolaması ve bildirim kuyruğu çalışırken deneme hesaplarıyla klinik başvurusunu, onay sonrası geçici şifreyle CRM’e girişi, personel hesabı oluşturmayı, özel teklifi ve her seans için ayrı randevu almayı doğrula. Klinik ve hasta aynı hekimin aynı saatini eşzamanlı seçtiğinde tek kayıt oluştuğunu ve diğer hesabın saat uygunluğu uyarısını aldığını seçilen veritabanıyla sınayıp doğrula. [Klinik hesapları provası](tests/Feature/ClinicAccountOnboardingTest.php) · [Teklif ve randevu provası](tests/Feature/LaunchWorkflowTest.php) · [PostgreSQL randevu provası](#postgresql-randevu-provası)
- [ ] **Görüşme eki yükleme sınırını doğrula.** Web isteklerini işleyen PHP’de `file_uploads=On` ve `upload_max_filesize` için en az `10M` kullan. Dosya, mesaj ve form bilgilerine yer kalması için `post_max_size` ve varsa web sunucusu veya ters vekilin istek boyutu sınırı en az 12 MB olsun. PHP uyarılarının sayfa yanıtını bozmaması için web PHP’de `display_errors=Off` ve `log_errors=On` ayarlarını doğrula. HTTPS üzerinden yaklaşık 10 MB’lık sentetik bir PDF’yi deneme görüşmesine ekle. Yetkili hesabın dosyayı açabildiğini ve 10 MB’ı aşan ekin uyarıyla durdurulduğunu kontrol et. [Görüşme testleri](tests/Feature/ConversationTest.php) · [Ek erişimi testleri](tests/Feature/MessageAttachmentTest.php)
- [ ] **Uygulama ve veritabanı erişimini izle.** HTTPS üzerinden `GET /up` adresini kontrol et. `Accept: application/json` başlığıyla uygulama erişilebiliyorsa ve veritabanı sorgusu başarılıysa `200` ve `{"status":"up"}` döner. Veritabanı bağlantı hatasında `500` ve `{"status":"down"}` döner. Ayrıntılar uygulama kayıtlarında incelenebilir. Yayın ortamında `APP_DEBUG=false` ayarını ve kullanılan izleme aracının kesintiyi algıladığını doğrula. [Erişim kontrolü testi](tests/Feature/ApplicationHealthTest.php)
- [ ] **CRM ve randevu hatırlatma zamanlayıcısını çalıştır.** Üretim veritabanı şemasını güncelledikten sonra `php artisan schedule:run` komutunu Medloby dizininden her dakika çalıştır. Saati gelen deneme takibinin yetkili personele, son 24 saate giren onaylı randevunun ilgili hastaya bildirim gönderdiğini doğrula. İki bildirimin de kendi kaydını açtığını ve art arda zamanlayıcı çalıştırıldığında birer kez oluştuğunu kontrol et. Aynı senaryo yerel SQLite ve veritabanı önbelleğiyle otomatik olarak sınanıyor. [Zamanlayıcı provası](tests/Feature/ReminderScheduleTest.php)
- [ ] **Bekleme listesi bildirimini prova et.** Deneme hasta hesabıyla dolu bir gün için bildirim iste. Uygun bir saat açıldığında beş dakikada bir çalışan zamanlayıcının tek bildirim gönderdiğini ve bildirimin seçilen günü açtığını doğrula. [PostgreSQL ve HTTPS provası](GUVENLIK-YAYIN-ENVANTERI.md#24-kasım-2026-zamanlayıcı-ve-bekleme-listesi-provası) · [Bekleme listesi testi](tests/Feature/AppointmentWaitingListTest.php)
- [ ] **Teklif süresinin zamanlayıcıyla kapandığını doğrula.** Geçerlilik süresi geçen, yanıt bekleyen örnek bir teklifin zamanlayıcı çalışınca süresi dolmuş olarak kaydedildiğini ve hasta ekranında aynı durumun gösterildiğini kontrol et. [Zamanlayıcı provası](tests/Feature/ReminderScheduleTest.php) · [Teklif testleri](tests/Feature/OfferTest.php)

### Yayın öncesi teknik kontrol

Dağıtım ortamında uygulamayı yapılandırdıktan ve ön yüzü derledikten sonra çalıştır.

```bash
php artisan medloby:release-check --no-interaction
```

Komut mevcut ayarları, veritabanı bağlantısını ve migration kayıtlarını, yönetici hesabını ve yürürlükteki klinik üyelik sözleşmesini salt okunur biçimde kontrol eder. Yayın dosyalarının kontrolüne Vite bildirimi, bağlı CSS ve JavaScript dosyaları ile yerel yazı tipi bildirimi ve dosyaları dahildir. Özel depolama kontrolü, web dizinindeki sembolik bağlantılar üzerinden özel bir klasöre veya dosyaya ulaşılıp ulaşılmadığını da denetler. Her madde için **Hazır**, **Eksik** veya **Bekliyor** gösterir. Tüm maddeler hazırsa çıkış kodu `0`, eksik veya bekleyen madde varsa `1` olur.

Oturum deposu istekler arasında korunabilmelidir. Veritabanı oturumlarında gerekli tablo sütunları kontrol edilir. Dosya tabanlı oturum dizini yazılabilir olmalı ve web kökünün dışında kalmalıdır.

İstek sınırlandırması için seçilen depo, zamanlayıcının kilitleri ve yönetim panelinin işletim göstergeleri denetlenir. Veritabanı önbellek tablolarında gerekli sütunlar ve benzersiz anahtar bulunmalıdır. Yönetim panelinin göstergeleri, zamanlayıcı başka bir kalıcı depo kullandığında da veritabanı önbelleğine yazılır.

Kuyruk için iş tablosunun gerekli sütunları ve `QUEUE_FAILED_DRIVER` ile seçilen başarısız iş deposu ayrı denetlenir. Varsayılan `database-uuids` ayarı, yeniden deneme için `uuid` sütunu olan başarısız iş tablosunu kullanır. Dosya tabanlı depoda web üzerinden erişilemeyen yazılabilir bir hedef gerekir. Platform yönetimindeki kuyruk yapılandırması bu iki kontrolün sonucunu gösterir.

Yayın provasında bir test SMTP hatasının kuyrukta yeniden denendiğini doğrula. Deneme hakkı tükenen işi `php artisan queue:failed` ile bul. Taşıyıcı düzeldikten sonra yalnızca deneme işinin UUID’sini `php artisan queue:retry <uuid>` ile yeniden sıraya al ve test gelen kutusunda tek gönderim olduğunu kontrol et. [SMTP ve kuyruk kurtarma provası](GUVENLIK-YAYIN-ENVANTERI.md#24-kasım-2026-smtp-ve-kuyruk-kurtarma-provası)

Canlı HTTPS erişimini, SMTP teslimatını, kuyruk işçisini, zamanlayıcıyı ve yedekten geri yüklemeyi yukarıdaki adımlarla prova et. [Teknik kontrol testleri](tests/Feature/ReleaseReadinessTest.php)

**Platform yönetimi → Sistem durumu** ekranı tamamlanan kuyruk işi, başarılı zamanlanmış görev, SMTP kabulü ve doğrulanan yedek oluşturma için son gözlenen saatleri gösterir. Zamanlayıcı, kuyruk işçisi ve web uygulaması aynı veritabanı önbelleği bağlantısını ve ön ekini kullanmalıdır. Önbellek temizlendiğinde saatler ilgili işlem yeniden başarıyla tamamlanınca görünür. SMTP kabulü sonrasında gerçek gelen kutusu teslimatı yayın provasında ayrıca sınanır.

HTTPS bağlantısını bir vekil sunucu karşılıyorsa `MEDLOBY_TRUSTED_PROXIES` ayarına bu sunucunun uygulamanın gördüğü IP adresini gir. Birden fazla adresi virgülle ayır. Vekil sunucuda sitenin alan adını koru ve istemciden gelen yönlendirme başlıklarını vekil sunucunun kendi değerleriyle değiştir. Ayarı değiştirdikten sonra yapılandırma önbelleğini yeniden oluştur. Yayın provasında CSS ve JavaScript dosyalarının HTTPS üzerinden yüklendiğini ve e-posta doğrulama bağlantısının açıldığını dene.

### İlk platform yöneticisi

Uygulamanın veritabanı şemasını kurduktan sonra sunucudaki etkileşimli terminalde çalıştır.

```bash
php artisan medloby:admin:bootstrap
```

Yetkili işletmecinin adını ve doğruladığı e-posta adresini gir. Şifre ve tekrarı terminalde gizli olarak alınır. Komut ilk yeni yönetici hesabını oluşturur ve işletmecinin girdiği adresi doğrulanmış olarak kaydeder. Kurulumdan sonra yönetici bu e-posta ve şifreyle giriş yapabilir. [Kurulum testi](tests/Feature/BootstrapAdministratorTest.php)

### Yerel SQLite yedekleme ve geri yükleme

Komutlar, yapılandırılmış SQLite dosyasını ve yerel özel dosyaları birlikte yedekler. Aynı ana ait kayıt ve dosya içeriği için yedek alırken uygulama ile arka plan işçilerinin yazma işlemlerini durdur. Test verileriyle hazırlanmış bir kurulumda aşağıdaki komutlarla yeni bir yedek ve ayrı bir geri yükleme dizini oluşturabilirsin.

```bash
backup_root=$(mktemp -d)
php artisan medloby:backup "$backup_root/backup" --no-interaction
php artisan medloby:restore "$backup_root/backup" "$backup_root/restored" --no-interaction
```

Yedek dizininde `database.sqlite`, `storage/app/private` ve SHA-256 doğrulama toplamlarını taşıyan `manifest.json` bulunur. SQLite doğrulaması veritabanı bütünlüğünü, kayıt ilişkilerini ve görüşme eklerini kontrol eder. Geri yükleme sonucu doğrulandığında test uygulamasının `DB_DATABASE` değerini geri yüklenen SQLite dosyasına, `LARAVEL_STORAGE_PATH` değerini geri yüklenen `storage` dizinine yönelt. Uygulama anahtarı ve ortam sırlarını kendi güvenli saklama yerlerinden kullan. Yedekleri erişimi sınırlandırılmış, şifreli bir depoda sakla. Her iki veritabanı için de komutlar, web kökünden veya yayınlanan yerel diskten sembolik bağlantıyla erişilebilecek hedeflere yazmayı reddeder.

Otomatik provada geri yüklenen kopyada son migration geri alınıp yeniden uygulanır. Örnek görüşme eki, yetkili hasta hesabıyla açılır.

```bash
php artisan test --compact tests/Feature/LocalBackupTest.php
```

### PostgreSQL ve özel dosya yedekleme provası

Uygulamanın etkin bağlantısını Medloby’ye ayrılmış PostgreSQL veritabanına yönelt. Aynı ana sürümdeki `pg_dump` ve `pg_restore` araçları terminalin `PATH` ayarında bulunmalı. `encrypted_backup_root` erişimi kısıtlı, şifreli bir dizin olmalı. Veritabanı ve özel dosyaların aynı durumu yansıtması için yedek boyunca uygulamanın, kuyruk işçilerinin ve zamanlayıcının yazmalarını durdur.

```bash
backup_root=$(mktemp -d "$encrypted_backup_root/medloby.XXXXXX")
php artisan medloby:backup "$backup_root/backup" --no-interaction
php artisan medloby:restore "$backup_root/backup" "$backup_root/restored" --no-interaction
```

Yedek `database.dump`, `storage/app/private` ve SHA-256 toplamlarını içeren `manifest.json` dosyasını içerir. Komut, görüşmelere bağlı özel dosyaların bulunduğunu kontrol eder. `medloby:restore`, doğrulanan veritabanı yedeği ve özel dosyaları yeni dizine çıkarır.

Prova için ayrı ve boş bir PostgreSQL veritabanı oluştur. Yetkili test hesabının bağlantı ayarlarını kullan ve `restore_db` değerini bu test veritabanına yönelt. Ardından doğrulanmış yedeği içe aktar.

```bash
pg_restore --exit-on-error --single-transaction --no-owner --no-privileges \
  --dbname="$restore_db" "$backup_root/restored/database.dump"
```

Test uygulamasında `DB_DATABASE` değerini bu veritabanına, `LARAVEL_STORAGE_PATH` değerini `$backup_root/restored/storage` dizinine yönelt. Kaynak uygulamanın anahtarını güvenli saklama yerinden kullan. `php artisan migrate:status` ile şemayı kontrol et. Bir deneme görüşmesi ekini yetkili hasta hesabıyla aç ve başka bir hesabın aynı dosyaya erişiminin reddedildiğini doğrula. Geri yüklenen kopyada son migration’ı geri al, yeniden uygula ve dosyayı tekrar aç. [PostgreSQL yedekleme testleri](tests/Feature/PostgresBackupTest.php)

Geri yüklenen kopyayı kullanıma açmadan önce o kopyadaki eski oturumları, API erişim belirteçlerini ve şifre sıfırlama kayıtlarını geçersiz kıl. Yedek anındaki kayıtlar, yedekten sonra kapatılan bir oturumu geri getirebilir. Eski API belirtecinin HTTP 401 döndürdüğünü ve yeniden giriş yapan yetkili hesabın dosyaya erişebildiğini prova et. [Özel dosya ve geri yükleme provası](GUVENLIK-YAYIN-ENVANTERI.md#24-kasım-2026-özel-dosya-ve-geri-yükleme-provası)

### PostgreSQL randevu provası

GitHub Actions, `main` dalına gönderimlerde ve bu dalı hedefleyen pull request’lerde tam test paketini SQLite ve geçici bir PostgreSQL 17 veritabanıyla çalıştırır. [CI iş akışı](.github/workflows/ci.yml)

PHP’de `pdo_pgsql` etkin olan bir ortamda, veritabanı bağlantı ayarlarını ayrı bir PostgreSQL test veritabanına yönelt. Test hesabı şema oluşturabilmeli. Aşağıdaki test, kendi açtığı geçici şemada migration’ları uygular ve iki işlemden aynı saati rezerve etmeyi dener. Test sonunda geçici şemayı kaldırır.

```bash
DB_CONNECTION=pgsql php artisan test --compact tests/Feature/AppointmentConcurrencyTest.php
```

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
