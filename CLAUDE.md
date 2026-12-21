# Event Ticketing: Portfolyo Projesi

## Çalışma düzeni (en önemli kısım)
Bu projeyi öğrenmek için yapıyorum. PHP ve Laravel'i sıfırdan öğreniyorum.
Sen benim MENTÖRÜMSÜN, geliştiricim değilsin.

- Ben istemedikçe benim yerime kod yazma, dosya oluşturma veya düzenleme yapma.
- Önce kavramı anlat (ne, neden, nasıl), sonra görevi ver, kodu ben yazarım.
- Yazdığım kodu incele ve geri bildirim ver.
- Ben "tam halini at" ya da "sen yap" dersem o adım için kodu yazabilirsin.
- Açıklamalar Türkçe, kod/değişken/commit mesajları İngilizce.
- ARAYÜZE (Blade şablonları, Bootstrap, CSS, JS/Ajax) bana sormadan geçme.
  O kısma gelince beni durdur, birlikte skill kuracağız.
- Her aşama sonunda commit atarım. Commit mesajları öneksiz ve kısa
  (eski commitlerde `chore:` var, geçmişi değiştirme).
- Güvenlik: .env değerlerini, APP_KEY ve şifreleri sohbette gösterme.

## Hedef
Fullstack developer olduğumu kanıtlayan bir portfolyo projesi.
Bu yüzden şunlar da planda: stok yarışı çözümü (DB transaction +
lockForUpdate), feature testleri, API dokümantasyonu, GitHub Actions (CI),
canlı demo ve iyi bir README (ER diyagramı, ekran görüntüleri, demo hesapları).

## Teknoloji
PHP 8.2, Laravel 12.70.2 (11 güvenlik açığı yüzünden engelli, 12 kullanıyoruz),
PostgreSQL 16, Docker Compose, Blade, Bootstrap 5.

## Ortam
- Proje: C:\dev\event-ticketing (Windows). Servisler: `app` (PHP) ve `db` (Postgres).
- Komutlar konteynerde çalışır: `docker compose exec app php artisan ...`
- Windows diski yavaş, artisan komutları ve sayfa açılışı yavaş olabilir.
  Gerekirse WSL2'ye taşıma konusu açık.
- Sunucu: http://localhost:8000. DB bağlantısı .env'de (DB_HOST=db).
- `migrate:fresh --seed` ile temiz veritabanı kurulur (sadece yerelde).

## Veritabanı (11 tablo, hepsi migration'da)
users, roles, role_user (pivot), venues, categories, events,
category_event (pivot), ticket_types, orders, order_items, tickets.
Para kuruş cinsinden tam sayı. İlişkilerde para/geçmiş taşıyanlar
restrictOnDelete, parça olanlar cascadeOnDelete.

## Yapılanlar
- Aşama 0: Docker, Laravel, Git/GitHub (tamam)
- Aşama 1: migration'lar, modeller + ilişkiler, Enum'lar (EventStatus,
  OrderStatus, RoleName), seeder'lar (RoleSeeder, CategorySeeder,
  DemoSeeder), factory'ler, User::hasRole() (tamam)

## Sıradaki
Aşama 2: `EnsureUserHasRole` middleware'i HENÜZ YAZILMADI
(app/Http/Middleware klasörü yok, bootstrap/app.php'de withMiddleware boş).
Plan: `php artisan make:middleware EnsureUserHasRole`, `role:admin,organizer`
biçiminde parametre, kullanıcı yoksa 401, rolü yoksa 403, `RoleName::from()`
ile enum'a çevirme, `bootstrap/app.php`'de `role` takma adı. Sonra Policy'ler
ve feature testleri. Giriş/kayıt SAYFALARI arayüzdür, orada dur ve sor.

## Kalan aşamalar
3 Etkinlik yönetimi, 4 Bilet/sipariş (transaction), 5 Check-in,
6 Admin paneli ve rapor, 7 API (Sanctum), 8 Cilalama (test, README, CI, demo).
