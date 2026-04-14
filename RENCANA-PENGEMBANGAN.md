# Rencana Pengembangan — ASA / Berjodoh

Dokumen ini menyimpan **keputusan dan rencana** yang sudah dibahas untuk pengembangan backend, database, dan kontrol akses. Bukan spesifikasi implementasi penuh; gunakan sebagai acuan saat coding.

**Proyek saat ini:** frontend statis (HTML/CSS/JS). Backend dan database **belum** diimplementasi.

---

## 1. Tujuan produk (konteks)

- Platform perjodohan (ASA / Berjodoh): profil, filter, artikel, onboarding login.
- Ingin **backend PHP + MySQL** di **hosting biasa** (shared hosting, cPanel).
- Frontend tetap HTML/JS; komunikasi ke server lewat **`fetch`** ke **domain yang sama** (mis. `/api/...`) untuk menghindari masalah CORS.

---

## 2. Arsitektur backend (Fase 2)

### 2.1 Pola umum

| Aspek | Keputusan |
|-------|-----------|
| Bahasa | PHP |
| Database | MySQL / MariaDB |
| Akses data | **ORM** (Object-Relational Mapping) — lihat **§2.4** |
| Letak API | Folder **`/api/`** di domain utama (disarankan) atau subdomain terpisah (perlu CORS) |
| Frontend | Tetap file HTML/JS; panggil endpoint dengan `fetch`, `credentials: 'include'` untuk session |
| Autentikasi | **Session + cookie** (praktis di shared hosting); alternatif JWT jika nanti ada app mobile |

### 2.2 Struktur folder di server (contoh)

```
public_html/
├── index.html, login.html, kandidat.php, …
├── assets/
└── api/
    ├── bootstrap.php       # muat Composer autoload + inisialisasi ORM
    ├── config.php          # koneksi DB (idealnya di luar web root jika memungkinkan)
    ├── Models/             # entitas ORM (User, Profile, Subscription, …)
    ├── migrations/         # atau gunakan perintah migrasi framework (jika dipakai)
    ├── auth/
    ├── profile/
    ├── candidates/
    └── admin/
```

*(Folder `vendor/` hasil `composer install` berada di atas `public_html` atau di `api/` — jangan expose konfigurasi sensitif.)*

### 2.3 Praktik penting

- Response API: `Content-Type: application/json`
- Password: `password_hash()` / `password_verify()`
- Query: melalui **ORM**; di bawah kap mesin ORM memakai **parameter binding** (setara prepared statements). Hindari **SQL mentah** (`DB::raw` tanpa binding) kecuali terkontrol.
- **HTTPS** di production
- File sensitif (`config.php`) tidak boleh bisa di-download langsung dari URL

### 2.4 ORM — konsep & pilihan di PHP

**Mengapa ORM**

- Model data sebagai **objek/kelas** (User, Profile, …), bukan array hasil query manual.
- Relasi deklaratif: `User hasOne Profile`, `User hasMany Subscription`, mengurangi JOIN manual yang rawan salah.
- **Migrasi skema** (versi tabel) terdokumentasi di kode, bukan hanya di phpMyAdmin.
- Validasi, casting tipe, dan pola query lebih konsisten — tetap harus **menerapkan otorisasi di service layer** (ORM tidak menggantikan §5.2).

**Syarat di hosting**

- **Composer** untuk mengelola pustaka ORM.
- PHP versi sesuai pustaka (umumnya **8.1+** disarankan); cek versi di panel hosting sebelum memilih paket.

**Pilihan umum (disarankan pilih satu jalur)**

| Pendekatan | Kelebihan singkat | Catatan |
|------------|-------------------|---------|
| **Laravel** (framework penuh) | Eloquent, migrasi, auth, struktur jelas | Lebih “besar”; cocok jika bersedia struktur proyek Laravel + routing; hosting harus kuat enough |
| **Illuminate Database saja** (paket `illuminate/database`) | Gaya **Eloquent** tanpa seluruh Laravel; cocok dengan folder `api/` + PHP entry point sendiri | Ringan relatif; tetap pakai Composer |
| **Doctrine ORM** | Kuat untuk domain kompleks, **Data Mapper**, banyak dipakai enterprise | Kurva belajar lebih curam; sering dipasangkan Symfony / Slim |
| **Cycle ORM** | Modern, PHP 8+ | Komunitas lebih kecil dari Eloquent/Doctrine |
| **RedBeanPHP** | Minimal konfigurasi | Kurang ideal jika ERD sudah ketat dan tim ingin migrasi ketat |

**Rekomendasi selaras rencana saat ini**

- Jika ingin tetap **ringan** tetapi jelas: **`illuminate/database` + Eloquent** di luar `public_html` atau di `api/`, dengan **migrasi** (`illuminate/database` mendukung schema builder / atau paket `phinx` terpisah).
- Jika tim siap **standarisasi penuh**: **Laravel** untuk API + Blade/redirect untuk `kandidat.php` setara — satu ekosistem.

**Yang tetap wajib meski pakai ORM**

- Filter **`where('user_id', session_user_id)`** (atau policy/gate) pada setiap baca/tulis data milik pengguna — ORM tidak otomatis membatasi ke “hanya data saya”.
- **Mass assignment**: gunakan **`$fillable` / `$guarded`** (Eloquent) atau properti eksplisit di Doctrine agar field sensitif tidak bisa di-set dari input luar.
- Revisi **§5** tetap berlaku (CSRF, XSS, upload, dll.).

**Migrasi skema**

- Simpan definisi perubahan tabel di **`database/migrations`** (Laravel) atau setara (Phinx, Doctrine Migrations).
- Alur deploy: jalankan `php artisan migrate` atau skrip migrasi di server (SSH/cron) sesuai kemampuan hosting.

---

## 3. Database & ERD (ringkasan)

Desain mengikuti field yang sudah ada di UI: `login.html` (wizard), `profil.html`, `kandidat.html`, `artikel.html`, form kontak di `index.html`.

### 3.1 Entitas inti

- **users** — email, hash password, nama, username, verifikasi email, **`role`** (`user` | `admin`), timestamp
- **profiles** — 1:1 dengan user: nama tampilan, headline, bio, tanggal lahir, gender, agama, kota/lokasi, pekerjaan, foto, publik/tidak, dll.
- **matching_preferences** — 1:1: tertarik dengan (pria/wanita), tujuan di platform (dari wizard login)
- **ref_religion** — kode filter selaras dengan `data-religion` di kandidat (mis. `muslim`, `christian`)
- **ref_location_city** — slug selaras dengan `data-location` (mis. `jakarta`, `tangerang`)
- **profile_likes** — siapa menyukai profil siapa (unik per pasangan user)
- **Tag minat / looking for** — pivot `profile_interest_tags`, `profile_looking_for_tags` **atau** JSON di MVP
- **profile_social_links** — URL sosial media (dari halaman profil)
- **user_notification_settings** — preferensi notifikasi (opsional)
- **article_categories** + **articles** — slug kategori seperti di `artikel.html` (`single`, `dating`, …)
- **contact_messages** — pesan dari form kontak

### 3.2 Tambahan untuk akses berbayar & admin

- **subscriptions** (atau `payments`)
  - `user_id`, `status` (`active` | `expired` | `cancelled` | `pending`), `valid_until` / `ends_at`, referensi pembayaran opsional
  - User “sudah membayar” = ada langganan **aktif** dan masa berlaku belum lewat

- **site_settings** (key–value) atau satu baris konfigurasi
  - **`jelajahi_profil_enabled`** — `1`/`0`: admin bisa **matikan/hidupkan** akses fitur Jelajahi Profil secara global
  - Opsional: `jelajahi_profil_message` (teks untuk user saat fitur off)
  - Opsional: `jelajahi_profil_requires_payment` untuk fleksibilitas kebijakan ke depan

### 3.3 Diagram ERD

Diagram lengkap (Mermaid) pernah dirancang dalam diskusi; intinya:

- `users` 1—1 `profiles`, 1—1 `matching_preferences`
- `users` 1—N `subscriptions`
- `users` M—N `users` lewat `profile_likes` (liker → yang disukai)
- `articles` N—1 `article_categories`

Untuk visual ulang, tempel diagram Mermaid ke [mermaid.live](https://mermaid.live).

---

## 4. Halaman Jelajahi Profil — akses terbatas

### 4.1 Kebijakan

Halaman **Jelajahi Profil** (`kandidat`):

1. **Tidak** untuk sembarang pengunjung.
2. Hanya user yang **sudah membayar** (langganan aktif) yang boleh akses **data profil orang lain**.
3. **Admin** bisa mengatur **permission global**: jika fitur dimatikan, user biasa tidak mendapat akses (meskipun sudah bayar) — kecuali kebijakan khusus untuk admin (bypass untuk moderasi).

### 4.2 Pengecekan di server (wajib)

- Ubah **`kandidat.html` → `kandidat.php`** (atau include dari PHP) dengan logika di awal:
  1. `session_start()`
  2. Baca **`jelajahi_profil_enabled`** → jika off, redirect atau pesan tetap
  3. Belum login → redirect ke login
  4. Bukan admin → cek **subscription aktif** → jika tidak, redirect ke halaman berlangganan/pembayaran
  5. Admin → boleh bypass pembayaran (sesuaikan kebutuhan bisnis)

- Endpoint **`/api/candidates/list.php`** (dan sejenisnya) harus **mengulang logika yang sama**; jangan hanya mengunci halaman HTML.

### 4.3 Frontend

- Link menu boleh mengarah ke `kandidat.php`.
- Mengandalkan “menyembunyikan menu” saja **tidak aman**; pengguna bisa ketik URL langsung.

### 4.4 Panel admin (rencana)

- Halaman khusus role `admin`: toggle **`jelajahi_profil_enabled`**, kelola langganan user, dll.
- Tahap awal: set manual lewat phpMyAdmin juga bisa.

---

## 5. Keamanan backend & perlindungan data per pengguna

Platform jodoh menyimpan data **pribadi dan sensitif**. Semua poin di bawah ini adalah **rencana wajib** saat backend dibuat, bukan opsional.

### 5.1 Autentikasi & sesi

- Simpan password hanya sebagai **hash** (`password_hash` dengan algoritma kuat, jangan MD5/SHA1 tunggal).
- **Session**: `session_regenerate_id(true)` setelah login sukses untuk hindari fixation; timeout sesi tidak terlalu lama; `logout` hancurkan sesi di server.
- Cookie session: di production gunakan flag **`Secure`**, **`HttpOnly`**, **`SameSite`** (Strict atau Lax) sesuai kebutuhan `fetch` same-site.
- Batasi percobaan login (**rate limiting** / lockout singkat) untuk mengurangi brute force.
- Verifikasi email sebelum fitur sensitif (opsional tahap awal, disarankan sebelum produksi penuh).

### 5.2 Otorisasi (siapa boleh akses apa)

- **Setiap endpoint** yang membaca/mengubah data user harus memeriksa: user **login** dan **hanya** beroperasi pada data yang diizinkan.
- Aturan emas: **`user_id` dari session**, bukan dari body request — jangan percaya `user_id` yang dikirim klien untuk operasi “profil saya”.
- **Profil orang lain**: hanya tampilkan field yang memang boleh publik (mis. tidak tampilkan email, nomor telepon penuh, alamat rumah kecuali kebijakan produk mengizinkan).
- **Admin**: jalur admin terpisah; cek `role === admin` di server untuk setiap aksi admin; jangan hanya mengandalkan URL tersembunyi.
- API **kandidat / jelajahi**: sudah direncanakan — cek langganan + setting global; tambahkan cek **profil target** `is_profile_public` jika ada opsi menyembunyikan dari direktori.

### 5.3 Isolasi data di database & query

- Semua query yang mengambil data milik user memakai **WHERE user_id = ?** dengan nilai dari session (bukan dari input bebas).
- **Prepared statements** untuk semua input — cegah SQL injection.
- Hak akses DB: akun MySQL untuk aplikasi hanya **SELECT/INSERT/UPDATE** pada tabel yang perlu; hindari user DB dengan `DROP` / `FILE` kecuali untuk migrasi terpisah.
- Backup database terenkripsi atau disimpan aman; jangan commit dump berisi data nyata ke repositori publik.

### 5.4 Input, output & XSS

- **Validasi di server** (format email, panjang teks, enum yang diizinkan) — validasi HTML saja tidak cukup.
- Saat menampilkan data user di HTML: **escape output** (`htmlspecialchars` di PHP) kecuali sengaja render HTML yang sudah disanitasi.
- Untuk artikel/konten rich text: pertimbangkan sanitizer ketat atau format terbatas (markdown → HTML aman).

### 5.5 CSRF

- Untuk **POST/PUT/DELETE** yang mengubah data (profil, suka, admin toggle): gunakan **token CSRF** di form atau header, diverifikasi di server.
- SameSite cookie membantu tetapi **tidak menggantikan** token untuk semua skenario.

### 5.6 Upload file (foto profil)

- Simpan di **luar `public_html`** atau dengan nama file **acak** + path tidak bisa ditebak; jangan percaya ekstensi file saja — cek **MIME** dan ukuran maksimum.
- Opsional: resize gambar di server; tolak file yang bukan gambar.
- Jangan eksekusi PHP di folder upload (konfigurasi server / `.htaccess` jika Apache).

### 5.7 Rate limiting & abuse

- Batasi frekuensi request ke login, API daftar, dan endpoint publik untuk mengurangi spam dan scraping.
- Log percobaan gagal yang mencurigakan (tanpa menyimpan password plain).

### 5.8 Transport & konfigurasi server

- **HTTPS** wajib di production; redirect HTTP → HTTPS.
- Header keamanan bermanfaat: mis. `X-Content-Type-Options: nosniff`, `X-Frame-Options` atau CSP sesuai kebutuhan.
- **`config.php`**, kunci API gateway, kunci SMTP: **di luar web root** jika memungkinkan; jangan masuk Git publik (`.env` atau file di atas `public_html`).

### 5.9 Privasi & kepatuhan (data per pengguna)

- **Kebijakan privasi** & **persetujuan** penggunaan data (terutama foto, agama, lokasi) — jelas di UI dan dokumen hukum sesuai yurisdiksi (mis. UU PDP Indonesia jika berlaku).
- Hak user: **akses**, **koreksi**, **hapus akun** / data — rencanakan endpoint atau proses manual.
- **Retensi**: berapa lama menyimpan pesan kontak, log, data non-aktif; hapus atau anonimkan sesuai kebijakan.
- **Minimisasi data**: hanya kumpulkan field yang benar-benar dipakai untuk produk.
- Internal: akses data user oleh staf hanya sesuai kebutuhan (**need-to-know**); audit log untuk aksi admin pada data sensitif (opsional tapi disarankan).

### 5.10 Checklist singkat sebelum go-live

- [ ] HTTPS aktif; cookie session aman  
- [ ] Password di-hash; tidak ada secret di repo  
- [ ] Semua query sensitif pakai prepared statements + `user_id` dari session  
- [ ] Endpoint profil/kandidat/admin memakai otorisasi eksplisit  
- [ ] CSRF untuk aksi mengubah data  
- [ ] Upload foto aman (validasi, path, tidak executable)  
- [ ] Rate limit login & endpoint rawan  
- [ ] Kebijakan privasi & alur hapus akun terdefinisi  

---

## 6. Hosting biasa

- Upload situs statis ke **`public_html`**; `index.html` sebagai landing.
- Backend: pastikan paket punya **PHP** + **MySQL**, **SSL**.
- Untuk **ORM + Composer**: pastikan hosting mengizinkan **Composer** (SSH atau deploy dari mesin lokal lalu upload `vendor/`), dan versi **PHP** memenuhi syarat pustaka ORM.
- **Node.js** umumnya tidak tersedia di shared hosting murah — stack **PHP + MySQL** selaras dengan rencana ini.

---

## 7. Urutan implementasi (disarankan)

1. Inisialisasi **`composer.json`**, pilih dan pasang **ORM** (lihat **§2.4**), struktur folder `Models/` + koneksi di `bootstrap.php`
2. Tulis **migrasi** untuk `users` (+ `role`), `profiles`, `subscriptions`, `site_settings` — jalankan di lingkungan dev lalu production
3. Model ORM + relasi dasar (`User` → `Profile`, `Subscription`, …)
4. Auth: register, login, logout, session — sekaligus baseline **§5** (hash password, cookie, regenerate id)
5. API profil: get/update **hanya untuk `user_id` session** + validasi input + CSRF (lewat model/repositori ORM)
6. Gate **`kandidat.php`** + API kandidat dengan cek **setting admin** + **langganan aktif** + field publik saja
7. Integrasi pembayaran (gateway) — update `subscriptions` via ORM/transaksi DB
8. Panel admin minimal: toggle `jelajahi_profil_enabled` + otorisasi admin ketat
9. Upload foto profil dengan aturan **§5.6** (path file disimpan di kolom profil lewat model)
10. Artikel & kontak dari DB (opsional, setelah inti jalan)

---

## 8. Catatan terkait kode yang ada sekarang

- Beberapa halaman mereferensikan `send_email.js` (file belum ada) dan `index_login.html` (file tidak ada di repo) — perlu dibersihkan saat integrasi backend.
- Lihat **`Readme.md`** untuk struktur file frontend dan daftar halaman.

---

## 9. Changelog dokumen

| Tanggal | Perubahan |
|---------|-----------|
| 2026-04-03 | Dokumen awal: arsitektur PHP/MySQL, ERD ringkas, akses Jelajahi Profil (berbayar + admin), hosting, urutan kerja |
| 2026-04-03 | Bagian **§5 Keamanan backend & data per pengguna**: autentikasi/sesi, otorisasi, isolasi DB, XSS, CSRF, upload, rate limit, HTTPS, privasi/PDP, checklist go-live; urutan implementasi diselaraskan |
| 2026-04-03 | **ORM**: §2.1/§2.3/§2.4 (konsep, pilihan Eloquent standalone vs Laravel vs Doctrine, migrasi, mass assignment, hosting Composer/PHP); struktur `Models/`; §6 & §7 diperbarui |

---

*Dokumen ini dapat diperbarui seiring keputusan produk dan teknis baru.*
