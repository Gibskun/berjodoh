# ASA — Website Platform Perjodohan (Frontend Statis)

Repositori ini berisi **situs web statis** untuk merek **ASA**: platform perjodohan / matchmaking yang menekankan nilai, privasi, dan hubungan serius. Antarmuka utamanya berbahasa Indonesia; basis tata letak berasal dari template **Nova** (Bootstrap 5), lalu dikustomisasi untuk konten ASA.

---

## Ringkasan produk (dari konten situs)

- **Positioning:** “Platform jodoh terpercaya” — mempertemukan pengguna berdasarkan nilai, minat, dan tujuan hidup.
- **Nilai yang ditonjolkan:** keamanan & privasi, kecocokan yang relevan, transparansi proses, fokus hubungan dewasa dan berkomitmen.
- **Cakupan teknis:** **frontend** (HTML/CSS/JS) plus folder **`api/`** — backend **PHP** (session, JSON API, MySQL lewat Illuminate Database). Halaman seperti `login.html` dan `kandidat.html` memanggil `assets/js/api.js` ke endpoint `api/*.php`. Untuk **Jelajahi Profil** yang mengambil data server, gunakan **`kandidat.php`** (bukan hanya `kandidat.html`). Panel admin: **`admin.php`**.

---

## Struktur proyek (tingkat tinggi)

```
project website berjodoh/
├── index.html              # Beranda (pengunjung umum)
├── index_after_login.html  # Varian beranda (judul “Welcome to ASA”; konten mirip index)
├── login.html              # Onboarding + daftar/masuk (terhubung API)
├── profil.html             # Pengaturan akun (terhubung API)
├── kandidat.html           # Jelajahi profil (klien; data statis / demo)
├── kandidat.php            # Jelajahi profil — data kandidat dari database
├── admin.php               # Panel admin (perlu login role admin)
├── produk.html             # Halaman produk/layanan
├── tentang.html            # Tentang kami
├── artikel.html            # Daftar artikel + filter kategori (jQuery)
├── artikel_isi_1.html      # Isi artikel 1
├── artikel_isi_2.html      # Isi artikel 2
├── api/                    # Backend PHP: auth, profil, kandidat, kontak, admin, CSRF, dll.
├── database/               # schema.sql + migrasi SQL untuk upgrade DB lama
├── Readme.md
└── assets/
    ├── css/                # style.css (tema utama), login, profil, kandidat, product, tentang, artikel
    ├── js/                 # api.js, custom.js, login.js, kandidat.js, artikel.js, profil.js, map-custom.js
    ├── images/             # Logo, hero, konten visual
    └── vendors/            # Bootstrap 5, AOS, Swiper, GSAP, GLightbox, Isotope, PHPMailer (folder vendor), dll.
```

---

## Daftar halaman HTML

| File | Fungsi singkat |
|------|----------------|
| `index.html` | Landing: hero, about, layanan, testimoni, CTA, kontak, footer. Navbar: **Login** → `login.html`. |
| `index_after_login.html` | Varian beranda; pola layout sama dengan `index.html` (berguna sebagai mock “setelah login”). |
| `login.html` | Alur **5 langkah** lalu **Daftar** / **Masuk** — `login.js` + `api.js` ke `api/auth/register.php`, `api/auth/login.php`, dll. |
| `produk.html` | Penjelasan produk/layanan ASA dengan stylesheet `product.css`. |
| `kandidat.html` | Jelajahi profil (konten/demo di HTML); filter & UI; bisa memanggil API untuk suka jika login. |
| `kandidat.php` | Versi server: daftar kandidat dari **MySQL** (butuh PHP + DB + izin fitur Jelajahi). |
| `admin.php` | Panel admin (daftar user, pengaturan WhatsApp, dll.) — hanya untuk akun **role admin**. |
| `artikel.html` | Listing artikel; filter `.post-box` via **jQuery** di `artikel.js`. |
| `artikel_isi_1.html`, `artikel_isi_2.html` | Halaman baca artikel. |
| `tentang.html` | Profil perusahaan / tim / misi dengan `tentang.css`. |
| `profil.html` | **Pengaturan Akun** — sinkron dengan API (`api/profile/get.php`, `api/profile/update.php`) di samping perilaku UI lokal. |

**Navigasi umum:** Home, Produk Kami, Jelajahi Profil, Artikel, Tentang Kami — konsisten di sebagian besar halaman.

---

## Teknologi & pustaka

### Inti

- **HTML5**, **CSS3**
- **Bootstrap 5** (`assets/vendors/bootstrap/`) — grid, komponen, offcanvas navbar
- **Bootstrap Icons**
- **Google Fonts — Inter**

### Vendor (folder `assets/vendors/`)

- **AOS** — animasi on scroll (`data-aos`)
- **Swiper** — carousel (mis. di `kandidat.html`)
- **GSAP** — animasi (mis. marquee logo di `custom.js`)
- **GLightbox** — lightbox
- **Isotope + imagesLoaded** — layout masonry / filter portfolio (jika elemen `#portfolio-grid` ada)
- **PureCounter** — penghitung angka
- **PHPMailer** — disertakan sebagai vendor (biasanya untuk email server-side; **tidak terintegrasi otomatis** dengan form kontak statis ini)

### CDN (beberapa halaman)

- **jQuery** — dipakai di `artikel.js` dan halaman terkait; `profil.html` memuat jQuery 1.10.2 dari CDN
- **Bootstrap 5.3.2 bundle** — dimuat di `artikel.html` (selain copy lokal)
- **ScrollReveal** — dimuat di akhir `index.html`
- **Swiper 11** — tambahan dari jsDelivr di `kandidat.html`

---

## Berkas CSS kustom (`assets/css/`)

| File | Dipakai oleh |
|------|----------------|
| `style.css` | `index.html`, `index_after_login.html` — gaya tema utama Nova yang disesuaikan ASA |
| `login.css` | `login.html` — layout kartu autentikasi |
| `kandidat.css` | `kandidat.html` |
| `product.css` | `produk.html` |
| `tentang.css` | `tentang.html` |
| `artikel.css` | `artikel.html` dan halaman artikel |
| `profil.css` | `profil.html` |

**Tema terang/gelap:** banyak halaman menjalankan skrip di `<head>` yang membaca `localStorage.getItem('theme')` dan mengatur `data-bs-theme` pada `<html>` agar menghindari kedip saat memuat (flicker). Nilai default: `light`.

---

## Berkas JavaScript kustom (`assets/js/`)

### `custom.js`

- Menandai **nav aktif** saat scroll untuk section dengan class `.section` dan link `.scroll-link` (anchor `#id`).
- Inisialisasi **Isotope** pada `#portfolio-grid` bila ada.
- **Navbar scroll** (`navbarScrollInit`): menambah class `active` pada navbar setelah scroll.
- **Marquee logo** dengan GSAP (`horizontalLoop`), counter, theme toggle, back-to-top, dan utilitas lain sesuai template asli.

### `login.js`

- Mengatur **wizard onboarding**: `nextStep()`, `showStep()`, `selectOption()`, `showLogin()`, `restart()`.
- **Daftar / masuk / lupa password** mengirim ke backend lewat **`ASAApi`** di `api.js` (perlu server PHP + database).

### `api.js`

- Mendefinisikan **`ASAApi`** dengan `BASE = 'api/'` — semua panggilan memakai path relatif dari root situs (mis. `api/auth/login.php`).
- Membutuhkan **cookie session** dan token CSRF dari `api/csrf.php`.

### `kandidat.js`

- `navbarScrollInit` pada scroll.
- Delegasi klik untuk `.like-btn` (toggle teks hati). Perlu diingat: ada juga logika serupa **inline** di `kandidat.html` untuk tombol dengan struktur berbeda (`.heart`).

### `artikel.js`

- Filter kategori artikel dengan **jQuery**: menampilkan/menyembunyikan `.post-box` berdasarkan `data-filter`.
- `navbarScrollInit` sama seperti di atas.

### `profil.js`

- `triggerUpload()` + **FileReader** untuk pratinjau avatar.
- `saveProfile()` — validasi password dan pengiriman ke API bila terhubung backend.

### `map-custom.js`

- Plugin jQuery untuk **Google Map** dengan styling kustom (membutuhkan elemen `#google_map` dan konteks jQuery). Periksa apakah halaman Anda benar-benar memuat jQuery + skrip ini + API Maps jika ingin dipakai.

---

## Alur fitur khusus

### Onboarding & login (`login.html`)

1. Pilih agama  
2. Pilih ketertarikan (Pria/Wanita)  
3. Isi pekerjaan  
4. Pilih tujuan di ASA  
5. Form buat akun atau beralih ke **Masuk**

### Jelajahi profil (`kandidat.html`)

- Dropdown **agama** dan **lokasi** memfilter slide Swiper berdasarkan `data-religion` dan `data-location` pada setiap slide.
- Jika tidak ada slide yang cocok, elemen `#noResult` ditampilkan dan carousel disembunyikan.

### Artikel (`artikel.html`)

- Klik filter memakai class pada `.post-box` (mis. kategori); animasi show/hide via jQuery.

---

## Setup pertama kali di perangkat baru

Lakukan langkah berikut sekali agar **API PHP** dan **MySQL** siap dipakai (login, profil, kandidat dinamis, admin).

### Prasyarat

- **PHP 8.0+** (ekstensi `pdo_mysql`, session).
- **Composer** — https://getcomposer.org/
- **MySQL** atau **MariaDB** (lokal atau jarak jauh).

### 1. Salin proyek

Letakkan folder `project website berjodoh` di mesin Anda (clone, zip, atau copy).

### 2. Database

1. Buat database kosong, misalnya nama **`berjodoh`** (sesuaikan dengan langkah 3).
2. Impor skema dan data awal:

   - Lewat phpMyAdmin: impor file **`database/schema.sql`**, atau
   - Lewat CLI (sesuaikan user/password):

   ```bash
   mysql -u root -p berjodoh < database/schema.sql
   ```

   File **`database/migrations/*.sql`** dipakai untuk **upgrade** database yang sudah ada dari versi skema lama. **`database/schema.sql`** sudah memuat hasil gabungan migrasi **001–004**; instal baru cukup impor `schema.sql` saja (tanpa menjalankan folder `migrations/`).

   Setelah impor, periksa komentar di atas **`INSERT`** di `schema.sql` untuk akun demo (mis. admin / member) dan password uji — jangan dipakai di produksi.

### 3. Konfigurasi API

1. Di folder **`api/`**, salin konfigurasi database:

   - `config.example.php` → **`config.php`**
   - Sesuaikan `host`, `port`, `database`, `username`, `password`.

2. **Email OTP (lupa password)** — opsional tapi disarankan:

   - Salin `mail.config.example.php` → **`mail.config.php`**
   - Isi kredensial SMTP (`host`, `port`, `username`, `password`, `from_email`, dll.).

### 4. Dependensi PHP (Composer)

Dari folder **`api/`**:

```bash
composer install
```

Jika folder **`api/vendor/`** sudah lengkap dari repositori, langkah ini tetap aman dijalankan untuk memastikan dependensi sesuai `composer.lock`.

---

## Cara menjalankan secara lokal

Proyek ini **tidak memerlukan build** front-end (tanpa npm/webpack wajib).

1. Buka folder proyek di file explorer.
2. **Opsi A:** buka `index.html` langsung di browser (beberapa fitur tetap jalan; path relatif sudah diset untuk struktur ini).
3. **Opsi B (disarankan):** jalankan **Live Server** / server statis sederhana agar perilaku `fetch`, CORS, dan path lebih konsisten.

Contoh dengan Python (dari folder **root** proyek):

```bash
python -m http.server 8080
```

Lalu buka `http://localhost:8080/index.html`.

**Penting:** server statis (Python di atas) **tidak menjalankan PHP**. Untuk **login, daftar, profil, kandidat dari database, admin**, jalankan dari **folder root** proyek dengan **PHP built-in server** agar folder `api/` dan berkas `.php` di root diproses:

```bash
php -S localhost:8080
```

Lalu buka misalnya `http://localhost:8080/index.html`, `http://localhost:8080/login.html`, atau `http://localhost:8080/kandidat.php`.

### Windows — PowerShell + XAMPP (sering salah tempel perintah)

- **`>>` bukan perintah.** Itu hanya tampilan PowerShell saat baris berlanjut; jangan ikut mengetik atau menempel `>>` di depan baris berikutnya. Satu baris = satu perintah, atau gunakan `;` untuk menggabung.

- **Jalankan server PHP dari folder root proyek** (bukan dari `api/`):

  ```powershell
  cd "C:\lokasi\anda\project website berjodoh"
  & "C:\xampp\php\php.exe" -S localhost:8080
  ```

  (`&` di PowerShell menjalankan executable yang path-nya ada spasi/kutip.)

- **`cd` tidak bisa digabung dengan perintah lain tanpa pemisah.** Salah: `cd "path" C:\xampp\php\php.exe ...`  
  Benar: `cd "path"; & "C:\xampp\php\php.exe" -S localhost:8080`

- **Composer “not recognized”** artinya Composer belum terpasang atau belum ada di **PATH**. Opsi:
  1. Pasang [Composer untuk Windows](https://getcomposer.org/download/) (installer menambahkan `composer` ke PATH), lalu buka PowerShell **baru** dan jalankan dari folder `api/`: `composer install` (perintah lengkap: **`install`**, bukan `instal`).
  2. Atau unduh `composer.phar`, letakkan misalnya di `C:\tools\`, lalu dari folder `api/`:  
     `& "C:\xampp\php\php.exe" C:\tools\composer.phar install`
  3. Jika folder **`api/vendor/`** sudah ikut tersalin utuh dari mesin lain, API bisa jalan tanpa menjalankan Composer di laptop baru — tetap pastikan `api/config.php` mengarah ke MySQL XAMPP Anda.

- **Sudah berada di `...\project\api`?** Jangan `cd api` lagi (tidak ada subfolder `api` di dalamnya). Untuk naik ke root: `cd ..` lalu jalankan `php -S ...` dari root.

---

## Yang perlu diketahui pengembang (keterbatasan & konsistensi)

1. **Backend opsional untuk sekadar browsing:** tanpa PHP + MySQL, halaman statis tetap bisa dibuka; **autentikasi dan data dinamis** membutuhkan API dan database sesuai bagian setup di atas.
2. **Referensi skrip hilang:** `index.html` dan `kandidat.html` memuat `assets/js/send_email.js`, tetapi **file tersebut tidak ada** di `assets/js/`. Form kontak akan error di konsol sampai file dibuat atau baris skrip dihapus/diganti.
3. **Link `index_login.html`:** beberapa halaman (`produk.html`, `kandidat.html`, `tentang.html`, `profil.html`) mengarahkan tombol “Get Started” ke `index_login.html`, sedangkan di repositori hanya ada `index_after_login.html` dan `login.html`. Sesuaikan href jika ingin alur yang jelas (mis. ke `login.html` atau `index_after_login.html`).
4. **Favicon login:** `login.html` memakai `assets/images/logo_asa_dark.svg` — pastikan file tersebut ada atau ganti path ke logo yang tersedia (mis. `assets/images/logo/logo-baru.svg`).
5. **Footer template:** tautan seperti `page-about.html`, `page-careers.html`, dll. masih dari template Nova asli dan **mungkin tidak ada** di proyek ini.
6. **Duplikasi logika like** di `kandidat.html` (inline + `kandidat.js`) — disarankan disatukan saat refactor.
7. **Bahasa & `lang` HTML:** banyak halaman memakai `lang="en"` meski konten Indonesia — bisa diubah ke `id` untuk aksesibilitas dan SEO.

---

## Aset merek

- Logo utama aplikasi: `assets/images/logo/logo-app.svg`
- Favicon umum: `assets/images/logo/logo-baru.svg`
- Gambar hero contoh: `assets/images/foto1.png` (dan aset lain di `assets/images/`)

---

## Lisensi & atribusi template

Basis desain dan kode template **Nova** (Bootstrap 5):

- Hak cipta desain & kode: [Freebiesbug](https://freebiesbug.com/)
- Lisensi: **MIT** (sesuai readme template asli)
- Distribusi template: [ThemeWagon](https://themewagon.com) — [Nova Bootstrap 5](https://themewagon.github.io/Nova-Bootstrap-5/)

Kustomisasi konten, struktur halaman ASA, dan aset tambahan merupakan pekerjaan di atas template tersebut. Hormati ketentuan lisensi MIT dan atribusi jika template mengharuskan mempertahankan credit di footer.

---

## Ringkasan cepat untuk kontributor

- Edit teks dan section langsung di file **HTML** / **PHP** terkait.
- Gaya global utama: `assets/css/style.css`; gaya per halaman: file CSS bernama sama dengan konteks halaman.
- Perubahan skema DB: utamakan **`database/schema.sql`** untuk dokumentasi penuh; tambahkan migrasi di **`database/migrations/`** bila perlu upgrade bertahap.
- Sebelum deploy, perbaiki referensi **skrip hilang**, **link rusak**, dan unifikasi tombol CTA (Login / Get Started).
- Untuk produksi: set `config.php` / `mail.config.php` dengan aman (jangan commit secret), HTTPS, dan kebijakan privasi sesuai regulasi setempat.

---

## CMS Konten Halaman (Admin Only)

Fitur CMS memungkinkan admin mengubah konten teks halaman tanpa edit file HTML.

### Setup database CMS

1. Jalankan migration tabel CMS:

```sql
SOURCE database/migrations/005_create_cms_contents.sql;
```

2. (Opsional, direkomendasikan) isi data awal konten:

```sql
SOURCE database/migrations/006_seed_cms_default_content.sql;
```

3. (Opsional) isi starter meta title untuk halaman lain:

```sql
SOURCE database/migrations/007_seed_cms_starter_all_pages.sql;
```

4. (Opsional) isi starter section detail untuk produk, login, profil, dan kandidat:

```sql
SOURCE database/migrations/009_seed_cms_detailed_other_pages.sql;
```

5. (Opsional) isi starter konten artikel:

```sql
SOURCE database/migrations/010_seed_cms_artikel_pages.sql;
```

6. (Opsional) contoh halaman baru + komponen dinamis:

```sql
SOURCE database/migrations/011_seed_cms_new_page_example.sql;
```

### Cara pakai CMS

1. Login sebagai akun admin.
2. Buka `admin.php`.
3. Di panel **CMS Konten Halaman**:
   - pilih halaman,
   - atau isi **slug halaman baru** (contoh: `promo-ramadhan`),
   - klik **Muat konten**,
   - atau klik **Isi template** untuk draft JSON otomatis,
   - gunakan **Salin dari halaman** jika ingin menyalin semua baris dari halaman lain,
   - edit lewat tabel visual,
   - klik **Simpan konten**.

Tabel visual tetap punya preview JSON di bawahnya sebagai referensi, jadi admin bisa cek struktur data sebelum menyimpan.

### Library komponen siap pakai

Di panel CMS ada section **Library Komponen**:

1. Isi `Target selector` (contoh: `#cms-components`, `#home`, atau `.container`).
2. Pilih `Mode` (`append`, `prepend`, atau `replace`).
3. Pilih jenis komponen (Hero, CTA, Pricing, Testimonials, FAQ, Contact).
4. Klik `Insert`.
5. Komponen akan ditambahkan sebagai baris CMS (`attr_name` directive), lalu klik `Simpan konten`.

### Menambah komponen baru via CMS

Untuk menambah komponen HTML baru ke container tertentu, isi `attr_name` dengan directive:

- `__append_html`: menambahkan HTML di akhir elemen target.
- `__prepend_html`: menambahkan HTML di awal elemen target.
- `__replace_html`: mengganti seluruh elemen target dengan HTML baru.
- `__remove`: menghapus elemen target.

Contoh target dinamis halaman baru tersedia di `cms.php`:

- `#cms-root`
- `#cms-components`

Halaman baru bisa diakses via:

- `cms.php?page=nama-slug`

### Struktur item JSON CMS

- `content_key`: key unik dalam satu halaman.
- `selector`: CSS selector elemen target.
- `attr_name`: kosongkan jika ubah teks; isi untuk ubah atribut (`href`, `src`, `placeholder`, dll).
- `content_value`: nilai konten yang disimpan.
- `is_html`: `true` untuk render HTML, `false` untuk plain text.
- `is_active`: aktif/nonaktif item override.
- `sort_order`: urutan penerapan di frontend.

---

*Dokumen ini disusun berdasarkan peninjauan struktur file dan isi sumber di repositori proyek website berjodoh (ASA).*
