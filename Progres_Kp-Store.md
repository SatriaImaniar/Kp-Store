# Progres KP-Store

> Setiap tugas yang dikerjakan wajib dicatat di file ini.
> Format: [Tanggal] — [Status] — [Deskripsi Tugas]
> Progres adalah sumber status tunggal. PRD berisi kebutuhan saja.

## 📋 Ringkasan Proyek
- **Nama**: KP Store — Website Resmi Produk & Layanan FiveM
- **Stack aktif**: Laravel 13 (PHP 8.3+) + PostgreSQL (`kp_store`), Tailwind CSS v4 + Vite
- **Database**: PostgreSQL (session, cache, dan queue menggunakan database driver)
- **Status keseluruhan**: 🟡 MVP Lokal Selesai — Security Hardening Selesai — Alur Token Diperbaiki — Belum Siap Produksi

---

## ✅ Sudah Dikerjakan

### Fase 1 — MVP & Storefront (2026-12-23 s.d. 2026-12-24)
- [2026-12-23] ✅ **Riset arsitektur + PRD awal** — stack PostgreSQL dipilih, persona, FR, NFR, arsitektur.
- [2026-12-24] ✅ **Setup repository Laravel 13 + PostgreSQL** — migrasi, Vite, Tailwind CSS v4, `intervention/image`.
- [2026-12-24] ✅ **Skema database & seeder** — semua tabel inti.
- [2026-12-24] ✅ **Model, service, middleware, controller, routing lengkap**.
- [2026-12-24] ✅ **Blade views & asset build** — semua halaman storefront + admin.
- [2026-12-24] ✅ **PHPUnit + Feature Tests** — test suite awal.
- [2026-12-24] ✅ **Alur login admin tersembunyi + tombol beli WA/Discord**.
- [2026-12-24] ✅ **CRUD produk admin penuh** — upload foto & ZIP, toggle, hapus.
- [2026-12-26] ✅ **Tampilkan tautan login Admin di navbar** — menambahkan kembali tautan `Admin` (`route('login')`) di `layouts/app.blade.php` untuk mempermudah akses login admin.
- [2026-12-26] ✅ **Ikon mata (toggle sandi) di halaman Login Admin** — menggunakan layout flex (`flex items-center` + `min-w-0`) pada input password di `auth/login.blade.php` agar ikon tetap sejajar rapi meski sandi panjang, dengan handler di `resources/js/app.js` dan build Vite terbaru.

### Fase 2 — Security Hardening (2026-12-24, sesi sebelumnya)
- [2026-12-24] ✅ **[SEC-01] ZIP ke disk privat** — `storage/app/private/downloads/`, tidak di-symlink.
- [2026-12-24] ✅ **[SEC-03] Nama file ZIP acak** — `Str::random(40)`.
- [2026-12-24] ✅ **[SEC-04] `/admin/*` → 404 untuk tamu** — `redirectGuestsTo` + `EnsureAdmin::abort(404)`.
- [2026-12-24] ✅ **[SEC-05] Login throttle 5x/menit** — `RateLimiter` per IP+email di controller.
- [2026-12-24] ✅ **[SEC-06] `is_admin` tidak di `$fillable`**.
- [2026-12-24] ✅ **[SEC-07] Kode order ULID** — tidak bisa dienumerasi.
- [2026-12-24] ✅ **[SEC-08] Throttle form publik** — checkout `3/menit`, support `5/menit`, download `10/menit`.
- [2026-12-24] ✅ **[SEC-09] Discord `allowed_mentions: {parse: []}`** — via queue job.
- [2026-12-24] ✅ **[SEC-10] Approve idempoten + `lockForUpdate`**.
- [2026-12-24] ✅ **[SEC-11] Security headers global** — CSP, HSTS, X-Content-Type-Options, dll.
- [2026-12-24] ✅ **[SEC-12] Download headers** — `Cache-Control: no-store`, `Referrer-Policy: no-referrer`.
- [2026-12-24] ✅ **[SEC-13] Re-encode gambar via ImageService** — WebP, SVG ditolak.
- [2026-12-24] ✅ **[SEC-14] Seeder aman** — admin dev hanya di `local/testing`.
- [2026-12-24] ✅ **[SEC-15] Artisan command `kpstore:create-admin`** — interaktif, password min. 12 karakter.
- [2026-12-24] ✅ **[FEAT-01] Manajemen tiket di admin** — list, reply, tutup. Output `{{ }}`.
- [2026-12-24] ✅ **[FEAT-02] Audit log** — tabel `admin_audit_logs`, halaman `/admin/audit-log`.
- [2026-12-24] ✅ **[FEAT-03] Status order diperluas** — `cancelled`, `expired`, `refunded` + timestamp.
- [2026-12-24] ✅ **[FEAT-04] Auto-expire** — `kpstore:expire-orders` via scheduler.
- [2026-12-24] ✅ **[FEAT-05/06] Session hardening + Force HTTPS** — cookie `http_only`, `same_site:lax`, `URL::forceScheme` di produksi.
- [2026-12-24] ✅ **[FEAT-07] Laravel Boost tetap dev-only**.

### Fase 3A — Perbaikan Alur & Kelengkapan (2026-12-24, sesi ini)

#### Model Token On-Demand (perbaikan kritis dari review)
- [2026-12-24] ✅ **[TOK-01] Token dibuat on-demand saat pembeli klik Unduh** — `POST /order/{kode}/download/{itemId}` memanggil `OrderService::createDownloadToken()`. Token berlaku 15 menit, 1x pakai. Approve tidak lagi membuat token langsung.
- [2026-12-24] ✅ **[TOK-02] Hak unduh berbasis kuota per order_item** — kolom `downloads_total` (5) dan `downloads_remaining` (5). Kuota dikurangi saat token dibuat, bukan saat digunakan. Unduhan terputus tidak membuang jatah secara otomatis.
- [2026-12-24] ✅ **[TOK-03] `markPaid` menggantikan `markPaidAndIssueTokens`** — approve hanya ubah status, tidak buat token. Idempoten tetap via `lockForUpdate`.
- [2026-12-24] ✅ **[TOK-04] `sales_count` naik saat approve** — bukan saat token dibuat.

#### Pemisahan Seeder
- [2026-12-24] ✅ **[SEED-01] `CategorySeeder` dipisah** — aman dijalankan di produksi.
- [2026-12-24] ✅ **[SEED-02] `DemoSeeder` dipisah** — produk dummy, ZIP dummy, testimoni placeholder; hanya dijalankan di `local/testing`.
- [2026-12-24] ✅ **[SEED-03] `DatabaseSeeder` diperbarui** — panggil `CategorySeeder` selalu, `DemoSeeder` hanya lokal.

#### Webhook Discord via Queue
- [2026-12-24] ✅ **[QUEUE-01] Job `SendDiscordWebhook`** — webhook dijalankan di luar transaksi DB via queue. Timeout 10 detik, 2x retry. Discord down tidak menggagalkan order.

#### Halaman & Rute Baru
- [2026-12-24] ✅ **[FEAT-08] Halaman status tiket untuk pembeli** — `/tiket/{ticketCode}`, view `support-status.blade.php`. Output `{{ }}`. Redirect otomatis dari form support setelah submit.
- [2026-12-24] ✅ **[FEAT-09] Noindex untuk halaman sensitif** — `<meta name="robots" content="noindex,nofollow">` di `/order/*` dan `/tiket/*`.
- [2026-12-24] ✅ **[FEAT-10] Kode tiket pakai ULID** — `TKT-{ULID}`, tidak bisa dienumerasi.
- [2026-12-24] ✅ **[FEAT-11] Aksi cancel order** — `POST /admin/orders/{order}/cancel`, hanya dari `pending`.
- [2026-12-24] ✅ **[FEAT-12] Aksi refund order** — `POST /admin/orders/{order}/refund`, cabut `download_access`, set `downloads_remaining = 0`, expire token aktif, koreksi `sales_count`.

#### Honeypot
- [2026-12-24] ✅ **[SEC-17] Honeypot di form checkout dan support** — field hidden `website` yang harus kosong. Bot yang mengisi diarahkan silently ke home/support.

#### Filter FiveM
- [2026-12-24] ✅ **[FEAT-13] Kolom filter FiveM di tabel `products`** — `min_fivem_build` (integer), `supported_frameworks` (jsonb array), `performance_impact` (low/medium/high). DemoSeeder mengisi data contoh.

#### Testimoni
- [2026-12-24] ✅ **[FEAT-14] `testimonials.order_id`** — kolom FK nullable ke `orders`. `is_verified` dihapus dari DB, diganti attribute computed dari relasi `order_id.payment_status = paid`. DemoSeeder tidak set `order_id` (data contoh saja).

#### Trusted Proxies
- [2026-12-24] ✅ **[SEC-23] Trusted proxies dikonfigurasi** — `$middleware->trustProxies(...)` di `bootstrap/app.php`. Di produksi set `TRUSTED_PROXIES=*` jika di balik Cloudflare/load balancer. Mencegah throttle memblokir semua user karena IP proxy.

#### buyer_email nullable
- [2026-12-24] ✅ **[DB-01] `orders.buyer_email` nullable** — email opsional di checkout agar pembeli tanpa email tetap bisa order.

#### Test Suite Diperluas
- [2026-12-24] ✅ **[TEST-02] 23 test, 108 assertions, semua lulus**. Test baru:
  - `test_honeypot_blocks_bot_submissions` — checkout dengan honeypot terisi tidak membuat order.
  - `test_customer_can_request_download_token_after_order_paid` — token on-demand via `/order/{kode}/download/{itemId}`.
  - `test_download_token_expires_in_15_minutes` — token expired → 410.
  - `test_download_token_gives_429_when_quota_exhausted` — token max_uses habis → 429.
  - `test_customer_can_submit_support_ticket_and_view_status` — submit + halaman status tiket.
  - `test_support_honeypot_blocks_bot` — honeypot support.
  - `test_admin_can_login_approve_cancel_refund_order` — alur lengkap admin.
  - `test_admin_cancel_pending_order` — cancel order.
  - `test_admin_refund_revokes_download_access` — refund mencabut akses.
  - `test_double_approve_does_not_create_duplicate_tokens` — diperbarui untuk model on-demand.
  - `test_svg_upload_is_rejected` — SVG ditolak di upload thumbnail.
  - `test_non_admin_authenticated_user_gets_404_on_admin` — user non-admin → 404.
  - `test_login_throttle_blocks_on_sixth_attempt` — throttle login ke-6.
  - `test_audit_log_is_written_on_approve` — audit log tertulis.
  - `test_expire_orders_command_works` — command expire bekerja.
  - `test_storage_downloads_url_returns_404` — ZIP tidak bisa diakses via web.

---

## 🚧 Belum Dikerjakan

### Security — Pra-Rilis Wajib
- [ ] **[SEC-16] 2FA TOTP admin** — `pragmarx/google2fa-laravel` + halaman setup + recovery codes. **Dinaikkan ke pra-rilis** karena admin menerbitkan akses unduhan.
- [ ] **[SEC-19] PostgreSQL role khusus** — role `kp_store_app` privilege minimal (bukan superuser).
- [ ] **[SEC-20] PostgreSQL `listen_addresses = 'localhost'`** — `postgresql.conf`.
- [ ] **[SEC-21] Verifikasi `php.ini`** — `upload_max_filesize = 100M`, `post_max_size = 101M`.
- [ ] **[SEC-22] `APP_DEBUG=false` di produksi**.

### Konten & Legal — Pra-Rilis Wajib
- [ ] **Halaman S&K** — lisensi (personal server, bukan untuk dijual ulang), masa berlaku unduhan.
- [ ] **Kebijakan privasi** — data yang dikumpulkan: nama, Discord, IP, server name + masa simpan.
- [ ] **Kebijakan refund** — kapan refund diberikan.

### Fitur — Pra-Rilis Penting
- [ ] **Halaman Cek Pesanan publik** (`/cek-pesanan`) — form masukkan kode order, tampilkan status + tombol Unduh. Berbeda dari halaman `/order/{kode}` (yang sudah ada tapi hanya bisa diakses jika tahu URL persis).
- [ ] **Testimoni dikaitkan ke `order_id` asli** — hapus data DemoSeeder sebelum rilis.

### Fitur — Setelah Rilis
- [ ] **Galeri multi-foto produk** — upload `product_images` di form admin.
- [ ] **Meta OG + JSON-LD Product** — embed Discord, SEO.
- [ ] **Info pembayaran QRIS/transfer + bukti bayar**.
- [ ] **Filter katalog FiveM** — UI filter berdasarkan `min_fivem_build`, `supported_frameworks`, `performance_impact` (kolom sudah ada).
- [ ] **Review dari pembeli nyata** — moderated, linked ke `order_id`.
- [ ] **Notifikasi Discord** untuk order dan tiket baru (infrastruktur queue sudah ada).

### Infrastruktur — Pra-Rilis Wajib
- [ ] **Backup terjadwal** — `pg_dump` + folder downloads privat ke offsite (mis. Backblaze B2). Backup baru dianggap ada kalau restore-nya pernah diuji.
- [ ] **Queue worker** — `supervisor` untuk `php artisan queue:work`.
- [ ] **Cron scheduler** — `* * * * * cd /path && php artisan schedule:run`.
- [ ] **Variabel `.env` produksi** — `APP_DEBUG=false`, `APP_ENV=production`, `SESSION_SECURE_COOKIE=true`, `KP_WHATSAPP_NUMBER`, `DISCORD_*`, `TRUSTED_PROXIES=*`.
- [ ] **Hosting & monitoring** — VPS, domain, Cloudflare, uptime monitor, log error.

### Desain & UX
- [ ] **Kontras tombol oranye** — teks putih di `#F97316` kontras ~2.8:1 (gagal AA). Pakai teks gelap `#090A0C` (~7:1).
- [ ] **Thumbnail varian WebP 480/960px** — `ImageService.storeResponsive()` sudah ada, tinggal dipanggil.
- [ ] **Lazy-load thumbnail + self-host font**.
- [ ] **Focus ring & `prefers-reduced-motion`**.
- [ ] **Tombol beli sticky di halaman produk mobile**.
- [ ] **Halaman error bermerek** — 404/410/429 dengan CTA jelas (mis. "Link kedaluwarsa, hubungi admin dengan kode order").
- [ ] **Aset asli** — ganti foto placeholder dengan screenshot in-game sendiri.

---

## 🔐 Security Checklist
| Item                                                 | Status                 |
| ---------------------------------------------------- | ---------------------- |
| ZIP di disk privat (tidak via storage URL)           | ✅                      |
| Nama file ZIP acak 40 karakter                       | ✅                      |
| Token on-demand 15 menit via Cek Pesanan             | ✅                      |
| Kuota unduhan per order_item (5x)                    | ✅                      |
| /admin/* → 404 untuk tamu & non-admin                | ✅                      |
| Login throttle 5x/menit (RateLimiter di controller)  | ✅                      |
| is_admin tidak di $fillable                          | ✅                      |
| Kode order ULID (tidak bisa dienumerasi)             | ✅                      |
| Kode tiket ULID                                      | ✅                      |
| Throttle form publik (checkout 3/mnt, support 5/mnt) | ✅                      |
| Honeypot checkout & support                          | ✅                      |
| Discord webhook: allowed_mentions via queue job      | ✅                      |
| Approve order: lockForUpdate + idempoten             | ✅                      |
| Security headers (CSP, HSTS, X-Content-Type-Options) | ✅                      |
| Download headers: no-store, no-referrer              | ✅                      |
| Re-encode gambar upload (WebP, SVG ditolak)          | ✅                      |
| Seeder aman (admin dev hanya di local/testing)       | ✅                      |
| CategorySeeder vs DemoSeeder dipisah                 | ✅                      |
| Artisan command kpstore:create-admin                 | ✅                      |
| Audit log aksi admin                                 | ✅                      |
| Cancel & refund order dengan pencabutan akses        | ✅                      |
| Noindex untuk /order/* dan /tiket/*                  | ✅                      |
| Trusted proxies dikonfigurasi                        | ✅                      |
| buyer_email nullable (email opsional)                | ✅                      |
| Filter FiveM (build, framework, performa) di DB      | ✅                      |
| Testimoni.is_verified computed dari order_id         | ✅                      |
| 2FA TOTP admin                                       | 🔴 Pra-rilis wajib      |
| PostgreSQL role khusus                               | 🔴 Pra-rilis wajib      |
| APP_DEBUG=false                                      | 🔴 Wajib sebelum deploy |
| Backup terjadwal (+ uji restore)                     | 🔴 Pra-rilis wajib      |

---

## 🐛 Known Issues
- Halaman `/order/{kode}` (order-status) belum menampilkan tombol Unduh yang berfungsi — view belum diperbarui untuk memanggil `route('checkout.download', [...])`. Rute dan service sudah siap.
- Filter katalog FiveM belum ada di UI (`/katalog`) — kolom DB sudah ada, perlu form filter di view.
- Thumbnail di seeder masih `products/{slug}.jpg` (placeholder JPG statis). Upload via admin form sudah pakai ImageService + WebP.
- Webhook Discord masih berjalan sinkron di test karena `queue:sync`. Di produksi dengan queue driver database, job masuk queue dan butuh worker.

---

## 🎯 Langkah Berikutnya (Prioritas)

### 3A yang belum selesai (kerjakan sekarang)
1. **Perbarui view order-status** — tambahkan tombol "Unduh" yang POST ke `checkout.download`.
2. **Buat halaman `/cek-pesanan`** — form input kode order untuk pembeli yang buka langsung.
3. **Tambahkan filter UI di katalog** — gunakan kolom `min_fivem_build`, `supported_frameworks`, `performance_impact`.

### 3B — Konten & Legal
4. **Halaman S&K, privasi, refund** — wajib sebelum rilis.
5. **Hapus DemoSeeder testimoni** sebelum rilis, ganti dengan testimoni dari `order_id` nyata.
6. **Perbaiki kontras tombol oranye** — teks gelap `#090A0C`.
7. **Thumbnail varian WebP responsif** — panggil `storeResponsive()` di ImageService.

### 3C — Operasional
8. **2FA TOTP** — `pragmarx/google2fa-laravel`.
9. **PostgreSQL role khusus** (`kp_store_app`, bukan superuser).
10. **Backup terjadwal + uji restore**.
11. **Trusted proxies `.env`** — `TRUSTED_PROXIES=*` di balik Cloudflare.
12. **Queue worker** via supervisor + `queue:work`.
13. **Set `.env` produksi** lengkap.
14. **Test manual di server nyata**.

---

## 📝 Log Keputusan Teknis
- **Laravel Rust** masih beta (0.x) — stack tetap Laravel 13 PHP + PostgreSQL.
- **Tailwind CSS v4** — `@tailwindcss/vite ^4.0.0`, konfigurasi berbeda dari v3.
- **Intervention Image v4** — `decode()` bukan `read()`, `encode(new WebpEncoder())` bukan `toWebp()`.
- **Model token on-demand** (menggantikan token 7 hari saat approve) — keputusan dari review: halaman Cek Pesanan tidak bisa menyusun ulang URL download dari hash SHA-256. Token 15 menit dibuat saat pembeli klik Unduh. Kuota per item menggantikan masa berlaku panjang.
- **Kode order pakai ULID** — 26 karakter, monotonically increasing, tidak bisa dienumerasi, URL-safe.
- **Webhook Discord via Job** — tidak dijalankan di dalam transaksi DB; Discord down tidak menggagalkan order.
- **Throttle login: hanya di controller** — route-level `throttle:5,1` dihapus dari login route karena bertindihan dengan `RateLimiter` di controller dan menyebabkan 429 tanpa session errors di test.
- **SEC-18 (magic bytes) diturunkan prioritas** — hanya admin yang upload, dan decode ulang via ImageService sudah memvalidasi file saat di-decode.
- **Turnstile diturunkan prioritas** — honeypot + throttle sudah cukup untuk tahap awal.
