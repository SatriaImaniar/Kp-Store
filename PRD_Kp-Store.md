# Product Requirements Document (PRD) — KP Store

**Versi**: 3.1  
**Tanggal**: 2026-12-24  
**Produk**: KP Store — Website Resmi Produk & Layanan FiveM  
**Stack**: Laravel 13 (PHP 8.3+) · PostgreSQL · Tailwind CSS v4 · Vite  
**Status implementasi**: Lihat `Progres_Kp-Store.md` (sumber status tunggal)

---

## 1. Ringkasan Produk

KP Store adalah platform etalase dan distribusi aset digital FiveM: Mod Grafik Pack, Citizen & Character Pack, MLO & Mapping, Handling & Drift.

**Masalah yang diselesaikan**
1. Pembeli butuh satu tempat untuk melihat katalog dengan spesifikasi teknis FiveM (build, framework, dampak performa) dan melakukan pembelian cepat tanpa registrasi akun.
2. Admin butuh panel internal aman untuk mengelola produk dan memverifikasi pembayaran.
3. File ZIP produk harus hanya bisa diunduh pembeli yang sudah membayar — tidak boleh bisa diakses via URL langsung.

**Prinsip desain**
- Tanpa login pengunjung.
- Konversi langsung ke admin via WhatsApp atau Discord.
- Panel admin tertutup — tamu mendapat 404, bukan halaman login.
- File ZIP di disk privat, nama acak, dikirim via controller.
- Semua output dari input pengguna menggunakan `{{ }}`, tidak pernah `{!! !!}`.

---

## 2. Persona

| Persona                                   | Kebutuhan Utama                                                                                                                           | Akses       |
| ----------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------- |
| **Pembeli** (Server Owner / Player FiveM) | Katalog terfilter (build, framework, performa, harga), spesifikasi teknis, beli cepat, cek status pesanan, unduh file, buka tiket support | Tanpa login |
| **Admin KP Store**                        | Login aman, CRUD produk, approve/cancel/refund order, balas tiket, audit log                                                              | Wajib login |

---

## 3. Alur Pembelian

Semua pembelian melewati satu alur hybrid — alur WA/Discord sekarang membuat order terlebih dahulu.

### Alur (satu-satunya, semua tercatat)
1. Pembeli klik **Beli via WhatsApp** atau **Pesan Sekarang** → isi form singkat (nama, Discord tag, kontak opsional).
2. Order `pending` dibuat dengan kode ULID (mis. `KP-01JGQ8X9MHJVZRPKDF4N7NQ5HC`).
3. Pembeli diarahkan ke halaman **Cek Pesanan** (`/order/{kode}`) + jika WA, chat terbuka dengan kode order sudah terisi.
4. Admin konfirmasi pembayaran → klik **Approve** di panel admin.
5. Pembeli buka halaman **Cek Pesanan** → klik **Unduh** → token 15 menit dibuat → download dimulai.
6. Jika token expired atau kuota habis, pembeli bisa minta token baru selama `downloads_remaining > 0`.

**Mengapa model token on-demand:**
- Halaman Cek Pesanan tidak bisa menyusun ulang URL download dari hash SHA-256.
- Token pendek (15 menit) + kuota per item (5x) lebih aman dari token 7 hari yang menggantung di cache.
- Unduhan terputus tidak langsung membuang jatah — token expired < 15 menit yang belum dipakai tidak dihitung sebagai unduhan.

---

## 4. Kebutuhan Fungsional (FR)

Status per FR: ✅ Selesai · 🚧 Sebagian · 🔴 Belum

### FR-01: Storefront Beranda (`/`) — ✅
- Hero section, ringkasan nilai produk.
- Kategori aktif + jumlah produk per kategori.
- Maks. 4 produk unggulan (`is_featured`, `is_active`) dengan thumbnail, versi, harga, harga coret.
- Testimoni terverifikasi — label "Terverifikasi" hanya tampil jika `testimonial.order_id` valid dan order berstatus `paid`. Data demo wajib dihapus sebelum rilis.

### FR-02: Katalog & Filter (`/katalog`) — 🚧 (kolom DB selesai, UI filter belum)
- Paginasi 9 produk per halaman.
- Pencarian teks (`q`) pada nama dan deskripsi.
- Filter:
  - Kategori (`category` slug)
  - Build minimum FiveM (`min_fivem_build`) — kolom integer di DB ✅
  - Framework (`supported_frameworks` jsonb) — ESX, QBCore, Qbox, standalone ✅
  - Dampak performa (`performance_impact`) — low/medium/high ✅
  - Rentang harga (min/max) — 🔴 belum ada UI
- Sortir: Unggulan, Terlaris, Harga Terendah, Harga Tertinggi.

### FR-03: Detail Produk (`/produk/{slug}`) — ✅
- Foto utama, spesifikasi teknis (build FiveM, framework, dampak performa, ukuran file, versi).
- Deskripsi lengkap, fitur, persyaratan, changelog.
- Galeri multi-foto (`product_images`) — 🔴 belum di form admin.
- Dua tombol aksi beli langsung (WA + Discord) + form Pesan Sekarang.
- Tombol beli sticky di bawah halaman di mobile — 🔴 belum.
- Meta OG + JSON-LD Product — 🔴 belum.

### FR-04: Form Checkout (`/checkout`) — ✅
- Field: nama, email (opsional), Discord tag, server name, metode pembayaran, catatan.
- Honeypot field `website` (harus kosong) ✅.
- Throttle: `3 request/menit` per IP ✅.
- Kode order: `KP-{ULID}` ✅.
- Redirect ke halaman Cek Pesanan setelah submit ✅.

### FR-05: Halaman Cek Pesanan (`/order/{kode}`) — 🚧
- Tampilkan: status order, item, instruksi pembayaran sesuai status.
- Tombol **Unduh** per item jika `order.payment_status = paid` dan `item.downloads_remaining > 0` → POST ke `/order/{kode}/download/{itemId}` ✅ (rute & service siap, **view belum diperbarui**).
- Noindex ✅.
- Halaman `/cek-pesanan` (form input kode) untuk pembeli yang kehilangan URL — 🔴 belum.

### FR-06: Unduhan Aman (`/download/{token}`) — ✅
- Token dibuat on-demand saat pembeli klik Unduh, berlaku 15 menit, 1x pakai ✅.
- Kuota: `downloads_remaining` per order_item, default 5 ✅.
- File ZIP dari disk privat `storage/app/private/downloads/`, nama acak ✅.
- HTTP 410 jika expired, 429 jika max_uses habis ✅.
- Headers: `Cache-Control: no-store`, `Referrer-Policy: no-referrer`, `X-Content-Type-Options: nosniff` ✅.

### FR-07: Form Tiket Support (`/support`) — ✅
- Field: nama, Discord tag, email (opsional), kategori, subjek, pesan (maks. 2000 karakter).
- Honeypot field ✅.
- Throttle: `5 request/menit` ✅.
- Kode tiket: `TKT-{ULID}` ✅.
- Redirect ke halaman status tiket setelah submit ✅.

### FR-08: Halaman Status Tiket (`/tiket/{kode}`) — ✅
- Tampilkan: pesan pembeli, balasan admin (jika ada), status (open/resolved).
- Semua output dari input user menggunakan `{{ }}` ✅.
- Noindex ✅.

### FR-09: Autentikasi Admin (`/kp-admin/masuk`) — ✅
- Tidak ada link login di halaman publik ✅.
- Tamu yang membuka `/admin/*` → 404 ✅.
- Throttle: 5 percobaan/menit per IP+email via `RateLimiter` ✅.
- Hanya user `is_admin = true` yang bisa masuk ✅.
- 2FA TOTP — 🔴 wajib sebelum rilis.

### FR-10: Manajemen Produk Admin (`/admin/products`) — ✅
- List, Create, Edit, Toggle aktif, Hapus (dilindungi jika ada riwayat order).
- Upload thumbnail: `mimes:jpg,jpeg,png,webp`, maks. 4MB, nama acak, re-encode ke WebP (SVG ditolak) ✅.
- Upload ZIP: `mimes:zip,rar,7z`, maks. 100MB, nama acak, disk privat ✅.
- Kolom FiveM: `min_fivem_build`, `supported_frameworks`, `performance_impact` ✅ (di DB, 🔴 belum di form admin).
- Galeri multi-foto — 🔴 belum.

### FR-11: Manajemen Pesanan Admin (`/admin/orders`) — ✅
- List dengan filter status.
- Approve (`pending → paid`): idempoten, `lockForUpdate`, naikkan `sales_count` ✅.
- Cancel (`pending → cancelled`): cabut akses ✅.
- Refund (`paid → refunded`): cabut `download_access`, set `downloads_remaining = 0`, expire token aktif, koreksi `sales_count` ✅.
- Auto-expire pending > 24 jam via scheduler ✅.
- Status: `pending`, `paid`, `cancelled`, `expired`, `refunded`.

### FR-12: Manajemen Tiket Support Admin (`/admin/tickets`) — ✅
- List, balas (teks, `{{ }}`), tutup ✅.

### FR-13: Audit Log Admin (`/admin/audit-log`) — ✅
- Semua aksi admin tercatat: approve, cancel, refund, create/update/delete/toggle produk, reply/close tiket ✅.

### FR-14: Dashboard Admin (`/admin`) — ✅
- Statistik + 8 order terbaru + link cepat ke semua fitur admin ✅.

### FR-15: Halaman Legal — 🔴 Wajib Sebelum Rilis
- Syarat & Ketentuan.
- Kebijakan Privasi (data yang dikumpulkan, masa simpan, hak penghapusan).
- Kebijakan Refund.

---

## 5. Kebutuhan Non-Fungsional (NFR)

### Keamanan (detail di Security Checklist di Progres_Kp-Store.md)
- File ZIP tidak bisa diakses via URL langsung.
- Token unduhan tidak bisa ditebak, dibatasi waktu dan kuota.
- Rute admin tidak terbocor ke tamu.
- Semua aksi admin tercatat di audit log.
- Input user tidak pernah dirender via `{!! !!}`.
- Discord webhook tidak bisa memicu @everyone.

### Performa
- PostgreSQL sebagai database utama (session, cache, queue).
- Indeks pada `products(is_active, is_featured)`, `products(price)`, `products(min_fivem_build)`, `products(performance_impact)`, `orders(payment_status, created_at)`.
- Thumbnail varian WebP 480/960px dengan lazy-load — TODO.
- Webhook Discord via queue (tidak memblokir respons HTTP) ✅.
- Unduhan 100MB: stream via PHP-FPM cukup untuk awal; pertimbangkan `X-Accel-Redirect` di produksi saat traffic naik.

### Aksesibilitas
- Kontras teks di tombol oranye harus ≥ 4.5:1 (WCAG AA) — teks gelap `#090A0C` di `#F97316` (~7:1). TODO.
- Focus ring.
- `prefers-reduced-motion`. TODO.

### SEO
- `noindex` untuk `/order/*`, `/tiket/*`, `/download/*` ✅.
- Meta OG + JSON-LD Product untuk halaman produk — TODO.
- Sitemap.xml — TODO.

---

## 6. Arsitektur Data

### Tabel Inti
| Tabel              | Kolom Kunci Tambahan / Perubahan                                                                                        |
| ------------------ | ----------------------------------------------------------------------------------------------------------------------- |
| `users`            | `is_admin` (tidak di $fillable)                                                                                         |
| `categories`       | master data, aman di produksi                                                                                           |
| `products`         | `min_fivem_build`, `supported_frameworks` (jsonb), `performance_impact`                                                 |
| `product_images`   | galeri multi-foto                                                                                                       |
| `orders`           | `order_code (ULID)`, `payment_status`, `paid_at`, `cancelled_at`, `expired_at`, `refunded_at`, `buyer_email (nullable)` |
| `order_items`      | `download_access`, `downloads_total`, `downloads_remaining`                                                             |
| `download_tokens`  | `token_hash (SHA-256)`, `expires_at (15 mnt)`, `max_uses (1)`, `used_count`                                             |
| `testimonials`     | `order_id (FK nullable)`, `is_verified` dihapus (computed)                                                              |
| `support_tickets`  | `ticket_code (ULID)`, `admin_reply`, `resolved_at`                                                                      |
| `admin_audit_logs` | `user_id`, `action`, `target_type`, `target_id`, `context (jsonb)`, `ip`                                                |

### Disk Storage
| Disk        | Root                             | Publik           | Isi                          |
| ----------- | -------------------------------- | ---------------- | ---------------------------- |
| `public`    | `storage/app/public/`            | Ya (via symlink) | Thumbnail WebP (nama acak)   |
| `downloads` | `storage/app/private/downloads/` | Tidak            | File ZIP (nama acak 40 char) |

---

## 7. Variabel Lingkungan Produksi

```env
APP_NAME="KP Store"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://kpstore.id

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=kp_store
DB_USERNAME=kp_store_app      # BUKAN postgres superuser
DB_PASSWORD=<password-kuat>

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

QUEUE_CONNECTION=database

TRUSTED_PROXIES=*             # Set jika di balik Cloudflare/Nginx/load balancer

KP_WHATSAPP_NUMBER=628XXXXXXXXXX
DISCORD_INVITE_URL=https://discord.gg/xxxx
DISCORD_ADMIN_TAG=adminKPStore#0001
DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/...
```

---

## 8. Checklist Deployment

1. `APP_DEBUG=false`, `APP_ENV=production`.
2. `php artisan kpstore:create-admin` — buat admin produksi.
3. `php artisan migrate --force`.
4. `php artisan db:seed --class=CategorySeeder` — hanya kategori.
5. `php artisan storage:link` — symlink hanya disk `public`.
6. `php artisan config:cache` && `php artisan route:cache`.
7. `npm run build`.
8. Set cron: `* * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1`.
9. Set supervisor untuk `php artisan queue:work --sleep=3 --tries=3`.
10. Verifikasi `php.ini`: `upload_max_filesize = 100M`, `post_max_size = 101M`.
11. PostgreSQL: role `kp_store_app`, `listen_addresses = 'localhost'`.
12. Verifikasi `/storage/downloads/` tidak bisa diakses via browser.
13. Repo **tetap private**.

---

## 9. Backup

- **Harian**: `pg_dump kp_store | gzip > backup_$(date +%Y%m%d).sql.gz` → offsite.
- **Harian**: sync `storage/app/private/downloads/` → offsite (mis. Backblaze B2).
- **Retensi**: minimum 30 hari.
- **Uji restore** wajib sebelum go-live dan setiap bulan.

---

## 10. Kebijakan Konten

### Testimoni
- Label "Terverifikasi" = `testimonial.order_id` valid + `order.payment_status = paid` (computed, tidak bisa diubah manual).
- Semua data demo dari `DemoSeeder` wajib dihapus sebelum rilis.

### Produk Nonaktif
- Pembeli yang sudah membayar tetap bisa mengunduh (`order_items.download_access = true`).
- Produk nonaktif tidak muncul di katalog publik.

### Hak Unduh
- Token 15 menit, 1x pakai per token. Kuota default 5x per item.
- Jika kuota habis, pembeli hubungi admin dengan kode order.
- Masa berlaku hak unduh perlu tertulis di S&K (saran: 1 tahun dari tanggal pembelian).

---

## 11. Out of Scope (Versi Ini)
- Pembayaran otomatis (Midtrans/Xendit/Tripay).
- Multi-vendor / marketplace pihak ketiga.
- Notifikasi email (email opsional, belum jadi keharusan).
- Dashboard analitik penjualan (grafik, konversi).
- Layanan jasa pasang/custom.

---

## 12. Risiko & Mitigasi

| Risiko                                            | Mitigasi                                            | Status        |
| ------------------------------------------------- | --------------------------------------------------- | ------------- |
| File ZIP bocor via URL langsung                   | Disk privat + nama acak                             | ✅             |
| Rute admin terbocor                               | 404 untuk tamu, bukan redirect                      | ✅             |
| Brute force login                                 | RateLimiter 5x/menit                                | ✅ — 2FA belum |
| Double-approve + duplikasi                        | lockForUpdate + idempoten                           | ✅             |
| Bot spam form                                     | Honeypot + throttle                                 | ✅             |
| @everyone via input pengunjung                    | allowed_mentions: {parse: []}                       | ✅             |
| Polyglot exploit upload gambar                    | Re-encode via ImageService                          | ✅             |
| Data hilang tanpa backup                          | Backup terjadwal + uji restore                      | 🔴             |
| Testimoni palsu "terverifikasi"                   | Computed dari order_id                              | ✅             |
| Throttle login memblokir semua user (IP proxy)    | Trusted proxies + CGNAT awareness                   | ✅ (config)    |
| Webhook Discord memblokir order jika Discord down | Queue job, gagal silently                           | ✅             |
| Unduhan 100MB menahan FPM worker                  | Stream response; X-Accel-Redirect saat traffic naik | 🟡 cukup awal  |

---

## 13. Metrik Sukses

| Metrik                                         | Target             |
| ---------------------------------------------- | ------------------ |
| Order dibuat → paid                            | > 60% dalam 24 jam |
| Waktu respons tiket                            | < 48 jam           |
| Uptime                                         | 99.5%              |
| LCP halaman produk (desktop)                   | < 2.5 detik        |
| Zero file ZIP yang bisa diakses via URL publik | 100%               |

---

## 14. Roadmap

### Fase 3A — Perbaikan Alur (sedang dikerjakan)
- ✅ Model token on-demand.
- ✅ Honeypot checkout & support.
- ✅ Cancel & refund order.
- ✅ Halaman status tiket untuk pembeli.
- ✅ Noindex halaman sensitif.
- ✅ Filter FiveM di DB.
- ✅ Testimoni linked ke order.
- ✅ Trusted proxies.
- 🚧 View order-status (tombol Unduh belum aktif).
- 🔴 Halaman `/cek-pesanan` (form input kode order).
- 🔴 UI filter katalog FiveM.

### Fase 3B — Konten & Legal (sebelum rilis)
- Halaman S&K, privasi, refund.
- Testimoni dari order nyata (hapus data demo).
- Perbaiki kontras tombol oranye.
- Thumbnail varian WebP responsif.
- Meta OG + JSON-LD Product.

### Fase 3C — Operasional (sebelum rilis)
- 2FA TOTP admin.
- PostgreSQL role khusus.
- Backup terjadwal + uji restore.
- Queue worker + cron.
- Set `.env` produksi + hosting.
- Test manual di server nyata.

### Fase 4 — Setelah Rilis
- Info pembayaran QRIS/transfer + bukti bayar.
- Filter UI FiveM di katalog.
- Review dari pembeli nyata (moderated, linked ke order).
- Galeri multi-foto di form admin.
- Notifikasi Discord untuk order dan tiket baru.

### Fase 5 — Nanti
- Pembayaran otomatis (Midtrans/Xendit/Tripay).
- Bundle dan voucher diskon.
- LICENSE.txt berisi kode order di dalam ZIP.
- Dashboard analitik penjualan.
- Layanan jasa pasang/custom.
