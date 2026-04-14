<?php

declare(strict_types=1);

require __DIR__ . '/api/gates/admin_only.php';

?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin — Berjodoh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/logo/logo-baru.svg">
    <link href="assets/vendors/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendors/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/kandidat.css" rel="stylesheet">
    <link href="assets/css/asa-nav-auth.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
    <script>
      (function () {
        var storedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', storedTheme);
      })();
    </script>
  </head>
  <body class="asa-page-admin">
    <div class="site-wrap">
      <header class="fbs__net-navbar navbar navbar-expand-lg dark active" aria-label="navbar">
        <div class="container d-flex align-items-center justify-content-between">
          <a class="navbar-brand w-auto" href="index.html">
            <img class="logo dark img-fluid" src="assets/images/logo/logo-app.svg" width="95" alt="Berjodoh">
            <img class="logo light img-fluid" src="assets/images/logo/logo-app.svg" alt="Berjodoh">
          </a>
          <div class="offcanvas offcanvas-start w-75" id="fbs__net-navbars" tabindex="-1" aria-labelledby="fbs__net-navbarsLabel">
            <div class="offcanvas-header">
              <div class="offcanvas-header-logo">
                <a class="logo-link" id="fbs__net-navbarsLabel" href="index.html">
                  <img class="logo dark img-fluid" src="assets/images/logo/logo-app.svg" alt="">
                  <img class="logo light img-fluid" src="assets/images/logo/logo-app.svg" alt="">
                </a>
              </div>
              <button class="btn-close btn-close-black" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body align-items-lg-center">
              <ul class="navbar-nav nav me-auto ps-lg-5 mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link scroll-link" href="index.html">Home</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="produk.html">Produk Kami</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="kandidat.php">Jelajahi Profil</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="artikel.html">Artikel</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="tentang.html">Tentang Kami</a></li>
              </ul>
            </div>
          </div>
          <div class="ms-auto w-auto">
            <div class="header-social d-flex align-items-center gap-1">
              <a class="btn btn-primary py-2" href="login.html">Login</a>
              <button class="fbs__net-navbar-toggler justify-content-center align-items-center ms-auto" data-bs-toggle="offcanvas" data-bs-target="#fbs__net-navbars" aria-controls="fbs__net-navbars" aria-label="Toggle navigation" aria-expanded="false">
                <svg class="fbs__net-icon-menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="21" x2="3" y1="6" y2="6"></line>
                  <line x1="15" x2="3" y1="12" y2="12"></line>
                  <line x1="17" x2="3" y1="18" y2="18"></line>
                </svg>
                <svg class="fbs__net-icon-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="m6 6 12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </header>

      <main class="asa-admin-main">
        <div class="container py-4">
          <h1 class="h3 mb-2">Panel Admin</h1>
          <p class="text-muted mb-4">
            Atur izin <strong>Jelajahi Profil</strong> per member (perlu langganan aktif), jadikan user sebagai <strong>admin</strong>, dan nomor WhatsApp untuk tombol <strong>Lihat Produk</strong>.
          </p>

          <div class="card asa-admin-card asa-admin-wa-card mb-4">
            <div class="card-body asa-admin-wa-card__body">
              <h2 class="h5 mb-3">WhatsApp — Lihat Produk</h2>
              <p class="text-muted small mb-3">
                Satu nomor untuk kedua paket. Pesan awal berbeda untuk <strong>Regular</strong> dan <strong>Premium</strong> (muncul otomatis di kolom chat WhatsApp).
              </p>
              <form id="asa-admin-wa-form" class="asa-admin-wa-form" novalidate>
                <div class="mb-3">
                  <label class="form-label" for="asa-wa-phone">Nomor WhatsApp</label>
                  <input type="text" class="form-control" id="asa-wa-phone" name="whatsapp_phone" inputmode="numeric" autocomplete="tel" placeholder="6281234567890 (kode negara tanpa +)">
                  <div class="form-text">Disimpan hanya angka, contoh Indonesia: 62 di depan tanpa spasi.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="asa-wa-msg-regular">Pesan default — paket Regular</label>
                  <textarea class="form-control" id="asa-wa-msg-regular" name="message_regular" rows="3" maxlength="1200" placeholder="Halo, saya tertarik paket Regular…"></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="asa-wa-msg-premium">Pesan default — paket Premium</label>
                  <textarea class="form-control" id="asa-wa-msg-premium" name="message_premium" rows="3" maxlength="1200" placeholder="Halo, saya tertarik paket Premium…"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" id="asa-wa-save">Simpan pengaturan WhatsApp</button>
              </form>
              <p id="asa-admin-wa-msg" class="asa-admin-msg mt-3 mb-0" aria-live="polite"></p>
            </div>
          </div>

          <div class="card asa-admin-card asa-admin-cms-card mb-4">
            <div class="card-body asa-admin-wa-card__body">
              <h2 class="h5 mb-2">CMS Konten Halaman</h2>
              <p class="text-muted small mb-3">
                Kelola teks halaman dengan format JSON. Setiap item bisa mengubah <strong>teks</strong>, <strong>HTML</strong>, atau <strong>atribut</strong> elemen berdasarkan selector CSS.
              </p>

              <div class="row g-2 align-items-end">
                <div class="col-md-4">
                  <label class="form-label" for="asa-cms-page">Pilih halaman</label>
                  <select class="form-select" id="asa-cms-page" name="page">
                    <option value="index.html">index.html</option>
                    <option value="index_after_login.html">index_after_login.html</option>
                    <option value="tentang.html">tentang.html</option>
                    <option value="produk.html">produk.html</option>
                    <option value="artikel.html">artikel.html</option>
                    <option value="artikel_isi_1.html">artikel_isi_1.html</option>
                    <option value="artikel_isi_2.html">artikel_isi_2.html</option>
                    <option value="login.html">login.html</option>
                    <option value="profil.html">profil.html</option>
                    <option value="kandidat.html">kandidat.html</option>
                    <option value="kandidat.php">kandidat.php</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="asa-cms-page-custom">Atau slug halaman baru</label>
                  <input type="text" class="form-control" id="asa-cms-page-custom" placeholder="contoh: promo-ramadhan" aria-describedby="asa-cms-page-custom-help">
                  <div class="form-text" id="asa-cms-page-custom-help">Jika diisi, CMS akan menyimpan ke slug ini. Akses halaman baru via <strong>cms.php?page=slug</strong>.</div>
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="asa-cms-copy-source">Salin dari halaman</label>
                  <select class="form-select" id="asa-cms-copy-source" name="copy_source">
                    <option value="index.html">index.html</option>
                    <option value="index_after_login.html">index_after_login.html</option>
                    <option value="tentang.html">tentang.html</option>
                    <option value="produk.html">produk.html</option>
                    <option value="artikel.html">artikel.html</option>
                    <option value="artikel_isi_1.html">artikel_isi_1.html</option>
                    <option value="artikel_isi_2.html">artikel_isi_2.html</option>
                    <option value="login.html">login.html</option>
                    <option value="profil.html">profil.html</option>
                    <option value="kandidat.html">kandidat.html</option>
                    <option value="kandidat.php">kandidat.php</option>
                  </select>
                </div>
                <div class="col-md-4 d-flex gap-2 flex-wrap">
                  <button type="button" class="btn btn-outline-primary" id="asa-cms-load">Muat konten</button>
                  <button type="button" class="btn btn-outline-secondary" id="asa-cms-template">Isi template</button>
                  <button type="button" class="btn btn-outline-secondary" id="asa-cms-copy-source-btn">Salin</button>
                  <button type="button" class="btn btn-primary" id="asa-cms-save">Simpan konten</button>
                </div>
              </div>

              <div class="asa-admin-cms-toolbar mt-3 mb-2 d-flex flex-wrap gap-2 align-items-center">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="asa-cms-add-row">Tambah baris</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="asa-cms-clear">Kosongkan semua</button>
                <span class="text-muted small">Setiap baris mewakili satu override konten. Simpan untuk menulis ulang data halaman tersebut.</span>
              </div>

              <div class="asa-admin-cms-components card border-0 mb-3">
                <div class="card-body p-3">
                  <h3 class="h6 mb-2">Library Komponen</h3>
                  <p class="text-muted small mb-3">Sisipkan blok siap pakai ke halaman aktif tanpa menulis HTML dari nol.</p>
                  <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                      <label class="form-label" for="asa-cms-component-target">Target selector</label>
                      <input type="text" class="form-control" id="asa-cms-component-target" value="#cms-components" placeholder="#cms-components atau #home">
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="asa-cms-component-mode">Mode</label>
                      <select class="form-select" id="asa-cms-component-mode">
                        <option value="__append_html">Append (akhir)</option>
                        <option value="__prepend_html">Prepend (awal)</option>
                        <option value="__replace_html">Replace (ganti)</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="asa-cms-component-type">Komponen</label>
                      <select class="form-select" id="asa-cms-component-type">
                        <option value="hero_simple">Hero Simple</option>
                        <option value="cta_banner">CTA Banner</option>
                        <option value="pricing_cards">Pricing Cards</option>
                        <option value="testimonials">Testimonials</option>
                        <option value="faq_simple">FAQ Simple</option>
                        <option value="contact_block">Contact Block</option>
                      </select>
                    </div>
                    <div class="col-md-2 d-grid">
                      <button type="button" class="btn btn-outline-primary" id="asa-cms-component-insert">Insert</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="table-responsive asa-admin-cms-table-wrap">
                <table class="table table-sm align-middle asa-admin-cms-table mb-2">
                  <thead>
                    <tr>
                      <th scope="col">Key</th>
                      <th scope="col">Selector</th>
                      <th scope="col">Atribut</th>
                      <th scope="col">Nilai</th>
                      <th scope="col">HTML</th>
                      <th scope="col">Aktif</th>
                      <th scope="col">Urut</th>
                      <th scope="col"></th>
                    </tr>
                  </thead>
                  <tbody id="asa-cms-rows"></tbody>
                </table>
              </div>

              <div class="mt-3">
                <label class="form-label" for="asa-cms-json">Preview JSON</label>
                <textarea class="form-control asa-admin-cms-json" id="asa-cms-json" rows="8" spellcheck="false" readonly></textarea>
                <div class="form-text">
                  Preview ini dibuat otomatis dari baris visual. Gunakan tabel di atas sebagai editor utama.
                </div>
              </div>

              <p id="asa-admin-cms-msg" class="asa-admin-msg mt-3 mb-0" aria-live="polite"></p>
            </div>
          </div>

          <div class="card asa-admin-card">
            <div class="table-responsive asa-admin-table-responsive">
              <table class="table table-hover align-middle mb-0 asa-admin-table">
                <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nama / Email</th>
                    <th scope="col">Username</th>
                    <th scope="col">Akun aktif</th>
                    <th scope="col">Langganan</th>
                    <th scope="col">Jelajahi</th>
                    <th scope="col">Peran</th>
                  </tr>
                </thead>
                <tbody id="asa-admin-users-tbody"></tbody>
              </table>
            </div>
          </div>
          <p id="asa-admin-msg" class="asa-admin-msg mt-3 mb-0" aria-live="polite"></p>
        </div>
      </main>
    </div>

    <script src="assets/vendors/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="assets/js/api.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var oc = document.getElementById('fbs__net-navbars');
        if (!oc) return;
        oc.addEventListener('show.bs.offcanvas', function () {
          document.body.classList.add('offcanvas-active');
        });
        oc.addEventListener('hidden.bs.offcanvas', function () {
          document.body.classList.remove('offcanvas-active');
        });
      });
    </script>
    <script src="assets/js/admin.js"></script>
  </body>
</html>
