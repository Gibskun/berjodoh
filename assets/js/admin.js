(function () {
  'use strict';

  if (!window.ASAApi) return;

  var tbody = document.getElementById('asa-admin-users-tbody');
  var msgEl = document.getElementById('asa-admin-msg');

  function setMsg(text, isErr) {
    if (!msgEl) return;
    msgEl.textContent = text || '';
    msgEl.classList.toggle('text-danger', !!isErr);
    msgEl.classList.toggle('text-success', !!text && !isErr);
  }

  function escapeHtml(s) {
    if (s == null) return '';
    var d = document.createElement('div');
    d.textContent = String(s);
    return d.innerHTML;
  }

  function rowHtml(u) {
    var isAdmin = u.role === 'admin';
    var isActive = u.is_active !== false;
    var activeChecked = isActive ? ' checked' : '';
    var jelDisabled = isAdmin || !isActive ? ' disabled' : '';
    var jelChecked = u.jelajahi_allowed ? ' checked' : '';
    var subYes = u.subscription_active
      ? '<span class="asa-admin-badge asa-admin-badge--aktif">Aktif</span>'
      : '<span class="asa-admin-badge asa-admin-badge--tidak">Tidak</span>';
    var activeDisabled = '';
    return (
      '<tr data-user-id="' +
      u.id +
      '">' +
      '<td class="asa-admin-cell-id">' +
      u.id +
      '</td>' +
      '<td class="asa-admin-cell-name">' +
      '<span class="asa-admin-name">' +
      escapeHtml(u.name || '') +
      '</span><br><span class="asa-admin-email">' +
      escapeHtml(u.email || '') +
      '</span></td>' +
      '<td class="asa-admin-cell-mono">' +
      escapeHtml(u.username || '') +
      '</td>' +
      '<td><div class="form-check form-switch mb-0">' +
      '<input class="form-check-input asa-is-active-toggle" type="checkbox" role="switch" data-user-id="' +
      u.id +
      '"' +
      activeChecked +
      activeDisabled +
      ' aria-label="Akun aktif (boleh login)"></div></td>' +
      '<td>' +
      subYes +
      '</td>' +
      '<td><div class="form-check form-switch mb-0">' +
      '<input class="form-check-input asa-jelajahi-toggle" type="checkbox" role="switch" data-user-id="' +
      u.id +
      '"' +
      jelChecked +
      jelDisabled +
      ' aria-label="Izinkan Jelajahi Profil"></div></td>' +
      '<td><select class="form-select form-select-sm asa-admin-select-role" data-user-id="' +
      u.id +
      '" aria-label="Peran">' +
      '<option value="user"' +
      (!isAdmin ? ' selected' : '') +
      '>Member</option>' +
      '<option value="admin"' +
      (isAdmin ? ' selected' : '') +
      '>Admin</option>' +
      '</select></td>' +
      '</tr>'
    );
  }

  function loadUsers(quiet) {
    if (!tbody) return;
    if (!quiet) setMsg('Memuat…');
    window.ASAApi.adminUsersList().then(function (res) {
      if (!res.ok || !res.data || !res.data.ok || !Array.isArray(res.data.users)) {
        setMsg((res.data && res.data.error) || 'Gagal memuat daftar.', true);
        return;
      }
      tbody.innerHTML = '';
      res.data.users.forEach(function (u) {
        var wrap = document.createElement('tbody');
        wrap.innerHTML = rowHtml(u);
        var tr = wrap.firstElementChild;
        tbody.appendChild(tr);
        bindRowHandlers(tr);
      });
      if (!quiet) setMsg('');
    }).catch(function () {
      setMsg('Kesalahan jaringan.', true);
    });
  }

  function applyUserRow(tr, u) {
    var wrap = document.createElement('tbody');
    wrap.innerHTML = rowHtml(u);
    var next = wrap.firstElementChild;
    tr.parentNode.replaceChild(next, tr);
    bindRowHandlers(next);
  }

  function bindRowHandlers(tr) {
    var uid = parseInt(tr.getAttribute('data-user-id'), 10);
    if (!uid) return;

    var activeTog = tr.querySelector('.asa-is-active-toggle');
    var toggle = tr.querySelector('.asa-jelajahi-toggle');
    var roleSel = tr.querySelector('.asa-admin-select-role');

    if (activeTog && !activeTog.disabled) {
      activeTog.addEventListener('change', function () {
        var on = activeTog.checked;
        activeTog.disabled = true;
        setMsg('');
        window.ASAApi.getCsrfToken().then(function (csrf) {
          return window.ASAApi.adminUserUpdate({ user_id: uid, is_active: on }, csrf);
        }).then(function (res) {
          activeTog.disabled = false;
          if (!res.ok || !res.data || !res.data.ok) {
            activeTog.checked = !on;
            setMsg((res.data && (res.data.message || res.data.error)) || 'Gagal menyimpan.', true);
            return;
          }
          setMsg(on ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
          applyUserRow(tr, res.data.user);
        }).catch(function () {
          activeTog.disabled = false;
          activeTog.checked = !on;
          setMsg('Kesalahan jaringan.', true);
        });
      });
    }

    if (toggle && !toggle.disabled) {
      toggle.addEventListener('change', function () {
        var on = toggle.checked;
        toggle.disabled = true;
        setMsg('');
        window.ASAApi.getCsrfToken().then(function (csrf) {
          return window.ASAApi.adminUserUpdate(
            { user_id: uid, jelajahi_allowed: on },
            csrf
          );
        }).then(function (res) {
          toggle.disabled = false;
          if (!res.ok || !res.data || !res.data.ok) {
            toggle.checked = !on;
            setMsg((res.data && res.data.error) || 'Gagal menyimpan.', true);
            return;
          }
          setMsg('Jelajahi & langganan diselaraskan.');
          applyUserRow(tr, res.data.user);
        }).catch(function () {
          toggle.disabled = false;
          toggle.checked = !on;
          setMsg('Kesalahan jaringan.', true);
        });
      });
    }

    if (roleSel) {
      var lastRole = roleSel.value;
      roleSel.addEventListener('change', function () {
        var role = roleSel.value;
        roleSel.disabled = true;
        setMsg('');
        window.ASAApi.getCsrfToken().then(function (csrf) {
          return window.ASAApi.adminUserUpdate({ user_id: uid, role: role }, csrf);
        }).then(function (res) {
          roleSel.disabled = false;
          if (!res.ok || !res.data || !res.data.ok) {
            roleSel.value = lastRole;
            var err =
              (res.data && (res.data.message || res.data.error)) || 'Gagal menyimpan peran.';
            setMsg(err, true);
            return;
          }
          setMsg('Peran disimpan.');
          applyUserRow(tr, res.data.user);
        }).catch(function () {
          roleSel.disabled = false;
          roleSel.value = lastRole;
          setMsg('Kesalahan jaringan.', true);
        });
      });
    }
  }

  if (tbody) {
    loadUsers(false);
  }

  /* WhatsApp settings */
  var waForm = document.getElementById('asa-admin-wa-form');
  var waMsgEl = document.getElementById('asa-admin-wa-msg');
  var waPhone = document.getElementById('asa-wa-phone');
  var waReg = document.getElementById('asa-wa-msg-regular');
  var waPrem = document.getElementById('asa-wa-msg-premium');
  var waSaveBtn = document.getElementById('asa-wa-save');

  function setWaMsg(text, isErr) {
    if (!waMsgEl) return;
    waMsgEl.textContent = text || '';
    waMsgEl.classList.toggle('text-danger', !!isErr);
    waMsgEl.classList.toggle('text-success', !!text && !isErr);
  }

  function loadWhatsapp() {
    if (!waForm || !waPhone || !waReg || !waPrem) return;
    window.ASAApi.adminWhatsappGet().then(function (res) {
      if (!res.ok || !res.data || !res.data.ok) {
        setWaMsg('Gagal memuat pengaturan WhatsApp.', true);
        return;
      }
      var d = res.data;
      waPhone.value = d.whatsapp_phone || '';
      waReg.value = d.message_regular || '';
      waPrem.value = d.message_premium || '';
      setWaMsg('');
    }).catch(function () {
      setWaMsg('Gagal memuat pengaturan WhatsApp.', true);
    });
  }

  if (waForm) {
    loadWhatsapp();
    waForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (waSaveBtn) waSaveBtn.disabled = true;
      setWaMsg('');
      window.ASAApi.getCsrfToken().then(function (csrf) {
        return window.ASAApi.adminWhatsappSave(
          {
            whatsapp_phone: waPhone ? waPhone.value : '',
            message_regular: waReg ? waReg.value : '',
            message_premium: waPrem ? waPrem.value : '',
          },
          csrf
        );
      }).then(function (res) {
        if (waSaveBtn) waSaveBtn.disabled = false;
        if (!res.ok || !res.data || !res.data.ok) {
          setWaMsg((res.data && res.data.error) || 'Gagal menyimpan.', true);
          return;
        }
        if (waPhone && res.data.whatsapp_phone !== undefined) {
          waPhone.value = res.data.whatsapp_phone || '';
        }
        setWaMsg('Pengaturan WhatsApp disimpan.');
      }).catch(function () {
        if (waSaveBtn) waSaveBtn.disabled = false;
        setWaMsg('Kesalahan jaringan.', true);
      });
    });
  }

  /* CMS content settings */
  var cmsPage = document.getElementById('asa-cms-page');
  var cmsPageCustom = document.getElementById('asa-cms-page-custom');
  var cmsCopySource = document.getElementById('asa-cms-copy-source');
  var cmsJson = document.getElementById('asa-cms-json');
  var cmsLoadBtn = document.getElementById('asa-cms-load');
  var cmsTemplateBtn = document.getElementById('asa-cms-template');
  var cmsAddBtn = document.getElementById('asa-cms-add-row');
  var cmsCopySourceBtn = document.getElementById('asa-cms-copy-source-btn');
  var cmsClearBtn = document.getElementById('asa-cms-clear');
  var cmsSaveBtn = document.getElementById('asa-cms-save');
  var cmsRows = document.getElementById('asa-cms-rows');
  var cmsMsgEl = document.getElementById('asa-admin-cms-msg');
  var cmsComponentTarget = document.getElementById('asa-cms-component-target');
  var cmsComponentMode = document.getElementById('asa-cms-component-mode');
  var cmsComponentType = document.getElementById('asa-cms-component-type');
  var cmsComponentInsertBtn = document.getElementById('asa-cms-component-insert');

  var CMS_COMPONENT_LIBRARY = {
    hero_simple:
      '<section class="py-5 rounded-4" style="background:linear-gradient(135deg,#fff3f5,#ffffff);border:1px solid #f0c6cc">' +
      '<div class="container">' +
      '<span class="text-uppercase text-muted small d-block mb-2">Section Hero</span>' +
      '<h2 class="mb-3">Judul Hero Baru</h2>' +
      '<p class="mb-3">Deskripsi singkat untuk menarik perhatian pengunjung.</p>' +
      '<a class="btn btn-primary" href="produk.html">Call To Action</a>' +
      '</div>' +
      '</section>',
    cta_banner:
      '<section class="p-4 p-md-5 rounded-4" style="background:#722F37;color:#fff">' +
      '<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">' +
      '<div><h3 class="mb-1">Ayo mulai perjalananmu</h3><p class="mb-0">Dapatkan rekomendasi pasangan yang lebih terarah.</p></div>' +
      '<a class="btn btn-light" href="login.html">Daftar Sekarang</a>' +
      '</div>' +
      '</section>',
    pricing_cards:
      '<section class="py-5">' +
      '<div class="container"><div class="row g-3">' +
      '<div class="col-md-6"><div class="p-4 rounded-4 border h-100"><h4>Regular</h4><p>Mulai dari paket dasar.</p><strong>Rp359.000</strong></div></div>' +
      '<div class="col-md-6"><div class="p-4 rounded-4 border h-100" style="background:#fff3f5"><h4>Premium</h4><p>Pendampingan penuh.</p><strong>Rp1.259.000</strong></div></div>' +
      '</div></div>' +
      '</section>',
    testimonials:
      '<section class="py-5">' +
      '<div class="container">' +
      '<h3 class="mb-4">Apa kata mereka</h3>' +
      '<div class="row g-3">' +
      '<div class="col-md-4"><blockquote class="p-3 rounded-4 border">"Platform ini sangat membantu."<footer class="small mt-2">- User A</footer></blockquote></div>' +
      '<div class="col-md-4"><blockquote class="p-3 rounded-4 border">"Prosesnya jelas dan aman."<footer class="small mt-2">- User B</footer></blockquote></div>' +
      '<div class="col-md-4"><blockquote class="p-3 rounded-4 border">"Saya merasa lebih terarah."<footer class="small mt-2">- User C</footer></blockquote></div>' +
      '</div>' +
      '</div>' +
      '</section>',
    faq_simple:
      '<section class="py-5">' +
      '<div class="container">' +
      '<h3 class="mb-4">FAQ</h3>' +
      '<div class="accordion" id="faqCms">' +
      '<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Apa itu Berjodoh?</button></h2><div id="faq1" class="accordion-collapse collapse show"><div class="accordion-body">Platform untuk membantu menemukan pasangan sevisi.</div></div></div>' +
      '<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Apakah aman?</button></h2><div id="faq2" class="accordion-collapse collapse"><div class="accordion-body">Data pengguna dijaga dan proses terkurasi.</div></div></div>' +
      '</div>' +
      '</div>' +
      '</section>',
    contact_block:
      '<section class="py-5">' +
      '<div class="container">' +
      '<h3 class="mb-3">Hubungi Kami</h3>' +
      '<p class="mb-2">Email: info@berjodoh.com</p>' +
      '<p class="mb-4">WhatsApp: +62xxxxxxxxxx</p>' +
      '<a class="btn btn-outline-primary" href="produk.html">Lihat Produk</a>' +
      '</div>' +
      '</section>'
  };

  var CMS_TEMPLATES = {
    'index.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Berjodoh - Platform Jodoh Terpercaya', sort_order: 1 },
      { content_key: 'hero_subtitle', selector: '.hero-subtitle', content_value: 'PLATFORM JODOH TERPERCAYA', sort_order: 10 },
      { content_key: 'hero_title', selector: '.hero-title', content_value: 'Bertemu yang Tepat, di Waktu yang Tepat', sort_order: 20 },
      { content_key: 'hero_desc', selector: '.hero-description', content_value: 'Platform yang menghubungkanmu dengan sosok yang cocok secara nilai, minat, dan tujuan hidup.', sort_order: 30 },
      { content_key: 'hero_cta_primary', selector: '.cta .btn[href="produk.html"]', content_value: 'Mulai Dari Sini', sort_order: 40 },
      { content_key: 'hero_cta_secondary', selector: '.cta .btn.btn-white-outline[href="tentang.html"]', content_value: 'Mengenal Berjodoh', sort_order: 50 },
      { content_key: 'logos_title', selector: '.logos-title', content_value: 'Dipercaya oleh Ribuan Single di Indonesia', sort_order: 60 },
      { content_key: 'about_tag', selector: '#about .subtitle', content_value: 'About us', sort_order: 70 },
      { content_key: 'about_title', selector: '#about h2', content_value: 'Membantu Anda Menemukan Pasangan yang Tepat, Sevisi, dan Siap Berkomitmen', sort_order: 80 },
      { content_key: 'about_p1', selector: '#about p:nth-of-type(1)', content_value: 'Kami adalah platform perjodohan modern yang membantu Anda bertemu dengan pasangan yang benar-benar sevisi. Dengan proses yang aman, nyaman, dan terkurasi, kami mempertemukan Anda dengan calon pasangan yang memiliki nilai dan tujuan hidup yang selaras.', sort_order: 90 },
      { content_key: 'about_p2', selector: '#about p:nth-of-type(2)', content_value: 'Kami memahami kesibukan Anda, karena itu kami menghadirkan cara yang efisien dan tepat sasaran untuk menemukan hubungan yang dewasa dan bermakna.', sort_order: 100 },
      { content_key: 'values_heading', selector: '#about h4', content_value: 'Key Values and Vision', sort_order: 110 },
      { content_key: 'step1_title', selector: '.howitworks__v1 .step-card:nth-child(1) h3', content_value: 'Daftar Akun', sort_order: 120 },
      { content_key: 'step2_title', selector: '.howitworks__v1 .step-card:nth-child(2) h3', content_value: 'Lengkapi Profil', sort_order: 130 },
      { content_key: 'step3_title', selector: '.howitworks__v1 .step-card:nth-child(3) h3', content_value: 'Jelajahi Kandidat', sort_order: 140 },
      { content_key: 'step4_title', selector: '.howitworks__v1 .step-card:nth-child(4) h3', content_value: 'Temukan Kecocokan', sort_order: 150 },
      { content_key: 'pricing_tag', selector: '#pricing .subtitle', content_value: 'Pricing', sort_order: 160 },
      { content_key: 'pricing_title', selector: '#pricing h2', content_value: 'Paket setiap kebutuhan', sort_order: 170 },
      { content_key: 'faq_tag', selector: '#faq .subtitle', content_value: 'FAQ', sort_order: 180 },
      { content_key: 'faq_title', selector: '#faq h2', content_value: 'Frequently Asked Questions', sort_order: 190 },
      { content_key: 'contact_tag', selector: '#contact .subtitle', content_value: 'Contact', sort_order: 200 },
      { content_key: 'contact_title', selector: '#contact h2', content_value: 'Contact Us', sort_order: 210 }
    ],
    'tentang.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Tentang Kami - Berjodoh', sort_order: 1 },
      { content_key: 'header_title', selector: '.header-text h1', content_value: 'Tentang Kami', sort_order: 10 },
      { content_key: 'about_tag', selector: '.about-asa-text .about-tag', content_value: 'Tentang Kami', sort_order: 20 },
      { content_key: 'about_title', selector: '.about-asa-text h2', content_value: 'Membangun Relasi Serius <br /> dengan Nilai & Tujuan Sejalan', is_html: true, sort_order: 30 },
      { content_key: 'about_desc', selector: '.about-asa-text .about-desc', content_value: 'BERJODOH hadir sebagai ruang aman bagi kamu yang ingin melangkah menuju hubungan yang lebih serius.', sort_order: 40 },
      { content_key: 'about_point1_title', selector: '.about-points .point:nth-child(1) h4', content_value: 'Nilai & Komitmen', sort_order: 50 },
      { content_key: 'about_point1_desc', selector: '.about-points .point:nth-child(1) p', content_value: 'Setiap profil difokuskan pada keseriusan, prinsip hidup, dan kesiapan membangun masa depan bersama.', sort_order: 60 },
      { content_key: 'about_point2_title', selector: '.about-points .point:nth-child(2) h4', content_value: 'Proses Aman & Terarah', sort_order: 70 },
      { content_key: 'about_point2_desc', selector: '.about-points .point:nth-child(2) p', content_value: 'BERJODOH dirancang dengan pendekatan yang tertata, beretika, dan menjaga kenyamanan setiap penggunanya.', sort_order: 80 },
      { content_key: 'right_image_label', selector: '.stat-card span', content_value: 'Koneksi Bermakna', sort_order: 90 },
      { content_key: 'services_tag', selector: '.asa-services-header span', content_value: 'Layanan Kami', sort_order: 100 },
      { content_key: 'services_title', selector: '.asa-services-header h2', content_value: 'Apa yang ASA Lakukan untuk Kamu', sort_order: 110 },
      { content_key: 'service1_title', selector: '.asa-services-grid .asa-card:nth-child(1) h4', content_value: 'Profil Berbasis Nilai', sort_order: 120 },
      { content_key: 'service2_title', selector: '.asa-services-grid .asa-card:nth-child(2) h4', content_value: 'Pencocokan Terarah', sort_order: 130 },
      { content_key: 'service3_title', selector: '.asa-services-grid .asa-card:nth-child(3) h4', content_value: 'Ruang Interaksi Aman', sort_order: 140 },
      { content_key: 'service4_title', selector: '.asa-services-grid .asa-card:nth-child(4) h4', content_value: 'Pendampingan Proses', sort_order: 150 },
      { content_key: 'service5_title', selector: '.asa-services-grid .asa-card:nth-child(5) h4', content_value: 'Privasi Terjaga', sort_order: 160 },
      { content_key: 'service6_title', selector: '.asa-services-grid .asa-card:nth-child(6) h4', content_value: 'Tujuan Jangka Panjang', sort_order: 170 },
      { content_key: 'footer_newsletter_title', selector: 'footer h2.fs-5', content_value: 'Join our newsletter', sort_order: 180 },
      { content_key: 'footer_about_title', selector: 'footer .col-md-4 h3', content_value: 'About', sort_order: 190 }
    ],
    'produk.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Produk Berjodoh', sort_order: 1 },
      { content_key: 'hero_subtitle', selector: '.hero-subtitle', content_value: 'Selamat Datang di Berjodoh', sort_order: 10 },
      { content_key: 'hero_title', selector: '.hero-text h1', content_value: 'Temukan yang Sejalan, Mulai dari Saling Kenal', sort_order: 20 },
      { content_key: 'hero_desc', selector: '.hero-text p', content_value: 'Setiap orang punya cerita, nilai, dan tujuan hidup yang berbeda. Di ASA, kamu bisa menjelajahi profil dengan tenang untuk menemukan seseorang yang benar-benar sejalan denganmu.', sort_order: 30 },
      { content_key: 'hero_cta', selector: '.hero-buttons .btn', content_value: 'Mulai dari sini', sort_order: 40 },
      { content_key: 'pricing_tag', selector: '#pricing .subtitle', content_value: 'Pricing', sort_order: 50 },
      { content_key: 'pricing_title', selector: '#pricing h2', content_value: 'Paket setiap kebutuhan', sort_order: 60 },
      { content_key: 'regular_title', selector: '#pricing .price-table h3', content_value: 'Regular', sort_order: 70 },
      { content_key: 'premium_title', selector: '#pricing .price-table.popular h3', content_value: 'Premium', sort_order: 80 }
    ],
    'login.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Masuk & Daftar - Berjodoh', sort_order: 1 },
      { content_key: 'step1_title', selector: '#step-container .step:nth-child(1) h2', content_value: 'Agama kamu?', sort_order: 10 },
      { content_key: 'step1_desc', selector: '#step-container .step:nth-child(1) p', content_value: 'ASA menghargai nilai yang kamu pegang', sort_order: 20 },
      { content_key: 'step2_title', selector: '#step-container .step:nth-child(2) h2', content_value: 'Kamu tertarik dengan?', sort_order: 30 },
      { content_key: 'step3_title', selector: '#step-container .step:nth-child(3) h2', content_value: 'Pekerjaan kamu?', sort_order: 40 },
      { content_key: 'step4_title', selector: '#step-container .step:nth-child(4) h2', content_value: 'Apa tujuan kamu di ASA?', sort_order: 50 },
      { content_key: 'register_title', selector: '#step-container .step:nth-child(5) h2', content_value: 'Buat Akun ASA', sort_order: 60 },
      { content_key: 'login_title', selector: '#login-step h2', content_value: 'Masuk ke ASA', sort_order: 70 },
      { content_key: 'forgot_title', selector: '#forgot-step-email h2', content_value: 'Lupa password', sort_order: 80 },
      { content_key: 'forgot_otp_title', selector: '#forgot-step-otp h2', content_value: 'Masukkan OTP', sort_order: 90 },
      { content_key: 'forgot_pass_title', selector: '#forgot-step-password h2', content_value: 'Password baru', sort_order: 100 }
    ],
    'profil.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Pengaturan Akun - Berjodoh', sort_order: 1 },
      { content_key: 'hero_eyebrow', selector: '.profil-page__eyebrow', content_value: 'Akun Anda', sort_order: 10 },
      { content_key: 'hero_title', selector: '.profil-page__title', content_value: 'Pengaturan profil', sort_order: 20 },
      { content_key: 'hero_lead', selector: '.profil-page__lead', content_value: 'Perbarui data diri dan keamanan akun. Perubahan disimpan setelah Anda menekan Simpan.', sort_order: 30 },
      { content_key: 'general_title', selector: '#tab-general .profil-panel__title', content_value: 'Data utama', sort_order: 40 },
      { content_key: 'general_subtitle', selector: '#tab-general .profil-panel__subtitle', content_value: 'Foto, nama tampilan, dan kontak profesional.', sort_order: 50 },
      { content_key: 'password_title', selector: '#tab-password .profil-panel__title', content_value: 'Kata sandi', sort_order: 60 },
      { content_key: 'password_subtitle', selector: '#tab-password .profil-panel__subtitle', content_value: 'Kosongkan jika Anda tidak ingin mengganti kata sandi sekarang.', sort_order: 70 },
      { content_key: 'info_title', selector: '#tab-info .profil-panel__title', content_value: 'Informasi tambahan', sort_order: 80 },
      { content_key: 'info_subtitle', selector: '#tab-info .profil-panel__subtitle', content_value: 'Bio, tanggal lahir, dan cara dihubungi.', sort_order: 90 },
      { content_key: 'save_button', selector: '#btnSaveProfil', content_value: 'Simpan perubahan', sort_order: 100 },
      { content_key: 'logout_button', selector: '#btnLogoutProfil', content_value: 'Keluar', sort_order: 110 }
    ],
    'kandidat.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Jelajahi Profil - Berjodoh', sort_order: 1 },
      { content_key: 'header_title', selector: '.header-text h1', content_value: 'Jelajahi Profil', sort_order: 10 },
      { content_key: 'header_desc', selector: '.header-text p', content_value: 'Temukan Belahan Jiwa mu', sort_order: 20 },
      { content_key: 'team_heading', selector: '.team-heading h3', content_value: 'Langkah Baik Dimulai di Sini', sort_order: 30 },
      { content_key: 'team_subheading', selector: '.team-heading p', content_value: 'Dengan niat yang tepat, segalanya terasa lebih ringan.', sort_order: 40 }
    ],
    'kandidat.php': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Jelajahi Profil - Berjodoh', sort_order: 1 },
      { content_key: 'header_title', selector: '.header-text h1', content_value: 'Jelajahi Profil', sort_order: 10 },
      { content_key: 'header_desc', selector: '.header-text p', content_value: 'Temukan Belahan Jiwa mu', sort_order: 20 }
    ],
    'index_after_login.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Beranda - Berjodoh', sort_order: 1 },
      { content_key: 'hero_title', selector: '.hero-title', content_value: 'Selamat Datang di Berjodoh', sort_order: 10 }
    ],
    'artikel.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Artikel Berjodoh', sort_order: 1 },
      { content_key: 'hero_title', selector: '.home .text h3', content_value: 'Hal-hal yang Wajib <span> Ditanyakan Saat Pertemuan Pertama! </span>', is_html: true, sort_order: 10 },
      { content_key: 'hero_desc', selector: '.home .text p', content_value: 'Pertemuan pertama adalah kesempatan emas. Bukan untuk basa-basi panjang, tapi untuk mengetahui apakah hubungan ini layak dilanjutkan.', sort_order: 20 },
      { content_key: 'hero_cta', selector: '.home .text .btn', content_value: 'Baca Selengkapnya', sort_order: 30 },
      { content_key: 'section_title', selector: '.title .title-text h2', content_value: 'Kenali Mau Kamu', sort_order: 40 },
      { content_key: 'section_subtitle', selector: '.title .title-text .subtitle', content_value: 'Biar Hatimu Nggak Mudah Tersesat', sort_order: 50 },
      { content_key: 'filter_all', selector: '.post-filter .filter-item[data-filter="all"]', content_value: 'All', sort_order: 60 },
      { content_key: 'post1_title', selector: '.post-box:nth-of-type(1) .post-title', content_value: 'Menikmati Hidup Sebagai Single: Bukan Nunggu, Tapi Bertumbuh', sort_order: 70 },
      { content_key: 'post2_title', selector: '.post-box:nth-of-type(2) .post-title', content_value: 'Jangan Mulai Dengan "Hai", Langsung Tenggelam!', sort_order: 80 },
      { content_key: 'post3_title', selector: '.post-box:nth-of-type(3) .post-title', content_value: 'Berhenti Menganggap Hubungan Sebagai “Tujuan Akhir”', sort_order: 90 },
      { content_key: 'post4_title', selector: '.post-box:nth-of-type(4) .post-title', content_value: 'Kamu Tidak Harus Sempurna Untuk Dicintai.', sort_order: 100 },
      { content_key: 'post5_title', selector: '.post-box:nth-of-type(5) .post-title', content_value: 'Jangan Menyimpan Emosi Terlalu Lama', sort_order: 110 },
      { content_key: 'post6_title', selector: '.post-box:nth-of-type(6) .post-title', content_value: '“Siap Menikah Itu Bukan Cuma ‘Siap Sayang’, Tapi Siap Bertanggung Jawab”', sort_order: 120 }
    ],
    'artikel_isi_1.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Artikel - Berjodoh', sort_order: 1 },
      { content_key: 'article_title', selector: '.content .text h3', content_value: 'Hal-hal yang Wajib Ditanyakan Saat Pertemuan Pertama!', sort_order: 10 },
      { content_key: 'article_meta', selector: '.content .text p', content_value: '- 21 Agustus 2025 in Dating Tips', sort_order: 20 },
      { content_key: 'article_heading', selector: '.content .description h2:nth-of-type(1)', content_value: 'Biar nggak buang waktu sama orang yang nggak sejalan.', sort_order: 30 },
      { content_key: 'article_heading2', selector: '.content .description h2:nth-of-type(2)', content_value: 'Di bawah ini adalah beberapa hal yang penting banget ditanyakan (atau diamati) saat first meet.', sort_order: 40 },
      { content_key: 'article_heading3', selector: '.content .description h2:nth-of-type(3)', content_value: '1. Visi Pernikahan: Apa Tujuannya Menikah?', sort_order: 50 }
    ],
    'artikel_isi_2.html': [
      { content_key: 'meta_title', selector: 'title', content_value: 'Artikel - Berjodoh', sort_order: 1 },
      { content_key: 'article_title', selector: '.content .text h3', content_value: 'Menikmati Hidup Sebagai Single: Bukan Nunggu, Tapi Bertumbuh', sort_order: 10 },
      { content_key: 'article_meta', selector: '.content .text p', content_value: '- 12 February 2025 in Single Life', sort_order: 20 },
      { content_key: 'article_heading', selector: '.content .description h2:nth-of-type(1)', content_value: 'Single itu Status, Bukan Masalah', sort_order: 30 },
      { content_key: 'article_heading2', selector: '.content .description h2:nth-of-type(2)', content_value: 'Berhenti Menunggu, Mulai Mengisi', sort_order: 40 },
      { content_key: 'article_heading3', selector: '.content .description h2:nth-of-type(3)', content_value: 'Mengenal Diri Sendiri Lebih Dalam', sort_order: 50 }
    ]
  };

  function setCmsMsg(text, isErr) {
    if (!cmsMsgEl) return;
    cmsMsgEl.textContent = text || '';
    cmsMsgEl.classList.toggle('text-danger', !!isErr);
    cmsMsgEl.classList.toggle('text-success', !!text && !isErr);
  }

  function getCmsTargetPage() {
    var selected = cmsPage ? String(cmsPage.value || '').trim() : '';
    var custom = cmsPageCustom ? String(cmsPageCustom.value || '').trim().toLowerCase() : '';
    if (!custom) {
      return selected;
    }
    custom = custom.replace(/\s+/g, '-');
    custom = custom.replace(/[^a-z0-9._\/-]/g, '');
    if (!custom) {
      return selected;
    }
    if (!/\.(html|php)$/i.test(custom)) {
      custom += '.html';
    }
    return custom;
  }

  function cmsNormalizeEntry(item) {
    var row = item && typeof item === 'object' ? item : {};
    return {
      content_key: String(row.content_key || '').trim(),
      selector: String(row.selector || '').trim(),
      attr_name: String(row.attr_name || '').trim(),
      content_value: row.content_value == null ? '' : String(row.content_value),
      is_html: !!row.is_html,
      is_active: row.is_active === false ? false : true,
      sort_order: Number(row.sort_order || 0) || 0,
    };
  }

  function cmsNormalizeEntries(input) {
    if (!Array.isArray(input)) return [];
    return input.map(cmsNormalizeEntry);
  }

  function cmsRowHtml(entry) {
    var row = cmsNormalizeEntry(entry);
    var htmlChecked = row.is_html ? ' checked' : '';
    var activeChecked = row.is_active ? ' checked' : '';
    return '' +
      '<tr class="asa-cms-row">' +
      '<td><input type="text" class="form-control form-control-sm asa-cms-key" value="' + escapeHtml(row.content_key) + '" placeholder="hero_title"></td>' +
      '<td><input type="text" class="form-control form-control-sm asa-cms-selector" value="' + escapeHtml(row.selector) + '" placeholder=".hero-title"></td>' +
      '<td><input type="text" class="form-control form-control-sm asa-cms-attr" value="' + escapeHtml(row.attr_name) + '" placeholder="href"></td>' +
      '<td><textarea class="form-control form-control-sm asa-cms-value" rows="2" placeholder="Teks atau HTML">' + escapeHtml(row.content_value) + '</textarea></td>' +
      '<td class="text-center"><input type="checkbox" class="form-check-input asa-cms-html"' + htmlChecked + '></td>' +
      '<td class="text-center"><input type="checkbox" class="form-check-input asa-cms-active"' + activeChecked + '></td>' +
      '<td><input type="number" class="form-control form-control-sm asa-cms-order" value="' + row.sort_order + '"></td>' +
        '<td class="text-nowrap"><div class="d-flex gap-1 flex-wrap"><button type="button" class="btn btn-sm btn-outline-secondary asa-cms-duplicate">Salin</button><button type="button" class="btn btn-sm btn-outline-danger asa-cms-remove">Hapus</button></div></td>' +
      '</tr>';
  }

  function renderCmsRows(entries) {
    if (!cmsRows) return;
    cmsRows.innerHTML = '';
    var list = Array.isArray(entries) && entries.length ? entries : [];
    if (!list.length) {
      cmsRows.innerHTML = '<tr class="asa-cms-empty"><td colspan="8" class="text-center text-muted py-4">Belum ada baris. Klik <strong>Tambah baris</strong> atau <strong>Isi template</strong>.</td></tr>';
      updateCmsPreview([]);
      return;
    }
    list.forEach(function (entry) {
      var wrap = document.createElement('tbody');
      wrap.innerHTML = cmsRowHtml(entry);
      cmsRows.appendChild(wrap.firstElementChild);
    });
    bindCmsRowHandlers();
    updateCmsPreview(collectCmsEntries(true));
  }

  function bindCmsRowHandlers() {
    if (!cmsRows) return;
    var rows = cmsRows.querySelectorAll('.asa-cms-row');
    Array.prototype.forEach.call(rows, function (row) {
      var removeBtn = row.querySelector('.asa-cms-remove');
      var duplicateBtn = row.querySelector('.asa-cms-duplicate');
      if (removeBtn && !removeBtn.dataset.bound) {
        removeBtn.dataset.bound = '1';
        removeBtn.addEventListener('click', function () {
          row.remove();
          if (cmsRows && !cmsRows.querySelector('.asa-cms-row')) {
            renderCmsRows([]);
          } else {
            updateCmsPreview(collectCmsEntries(true));
          }
        });
      }
      if (duplicateBtn && !duplicateBtn.dataset.bound) {
        duplicateBtn.dataset.bound = '1';
        duplicateBtn.addEventListener('click', function () {
          var copy = cmsRowFromRow(row);
          var wrap = document.createElement('tbody');
          wrap.innerHTML = cmsRowHtml(copy);
          var nextRow = wrap.firstElementChild;
          row.parentNode.insertBefore(nextRow, row.nextSibling);
          bindCmsRowHandlers();
          updateCmsPreview(collectCmsEntries(true));
        });
      }
      Array.prototype.forEach.call(row.querySelectorAll('input, textarea'), function (input) {
        if (!input.dataset.bound) {
          input.dataset.bound = '1';
          input.addEventListener('input', function () { updateCmsPreview(collectCmsEntries(true)); });
          input.addEventListener('change', function () { updateCmsPreview(collectCmsEntries(true)); });
        }
      });
    });
  }

  function collectCmsEntries(skipInvalid) {
    if (!cmsRows) return [];
    var rows = cmsRows.querySelectorAll('.asa-cms-row');
    var entries = [];

    Array.prototype.forEach.call(rows, function (row) {
      var keyEl = row.querySelector('.asa-cms-key');
      var selectorEl = row.querySelector('.asa-cms-selector');
      var attrEl = row.querySelector('.asa-cms-attr');
      var valueEl = row.querySelector('.asa-cms-value');
      var htmlEl = row.querySelector('.asa-cms-html');
      var activeEl = row.querySelector('.asa-cms-active');
      var orderEl = row.querySelector('.asa-cms-order');

      var key = keyEl ? String(keyEl.value || '').trim() : '';
      var selector = selectorEl ? String(selectorEl.value || '').trim() : '';
      var attrName = attrEl ? String(attrEl.value || '').trim() : '';
      var contentValue = valueEl ? String(valueEl.value || '') : '';
      var isHtml = !!(htmlEl && htmlEl.checked);
      var isActive = !!(activeEl && activeEl.checked);
      var sortOrder = orderEl ? parseInt(orderEl.value || '0', 10) || 0 : 0;

      var isBlank = key === '' && selector === '' && attrName === '' && contentValue === '' && !isHtml && isActive && sortOrder === 0;
      if (isBlank) {
        return;
      }

      if (!key || !selector) {
        if (!skipInvalid) {
          throw new Error('Setiap baris wajib punya key dan selector.');
        }
        return;
      }

      entries.push({
        content_key: key,
        selector: selector,
        attr_name: attrName,
        content_value: contentValue,
        is_html: isHtml,
        is_active: isActive,
        sort_order: sortOrder,
      });
    });

    return entries;
  }

  function cmsRowFromRow(row) {
    if (!row) return {};
    return {
      content_key: row.querySelector('.asa-cms-key') ? row.querySelector('.asa-cms-key').value : '',
      selector: row.querySelector('.asa-cms-selector') ? row.querySelector('.asa-cms-selector').value : '',
      attr_name: row.querySelector('.asa-cms-attr') ? row.querySelector('.asa-cms-attr').value : '',
      content_value: row.querySelector('.asa-cms-value') ? row.querySelector('.asa-cms-value').value : '',
      is_html: !!(row.querySelector('.asa-cms-html') && row.querySelector('.asa-cms-html').checked),
      is_active: !!(row.querySelector('.asa-cms-active') && row.querySelector('.asa-cms-active').checked),
      sort_order: row.querySelector('.asa-cms-order') ? parseInt(row.querySelector('.asa-cms-order').value || '0', 10) || 0 : 0,
    };
  }

  function updateCmsPreview(entries) {
    if (!cmsJson) return;
    cmsJson.value = JSON.stringify(cmsNormalizeEntries(entries || []), null, 2);
  }

  function addCmsRow(entry) {
    if (!cmsRows) return;
    var wrap = document.createElement('tbody');
    wrap.innerHTML = cmsRowHtml(entry || {});
    var tr = wrap.firstElementChild;
    if (cmsRows.querySelector('.asa-cms-empty')) {
      cmsRows.innerHTML = '';
    }
    cmsRows.appendChild(tr);
    bindCmsRowHandlers();
    updateCmsPreview(collectCmsEntries(true));
  }

  function setCmsEntries(entries) {
    renderCmsRows(Array.isArray(entries) ? entries : []);
  }

  function loadCmsContent() {
    if (!cmsPage) return;
    var targetPage = getCmsTargetPage();
    if (!targetPage) {
      setCmsMsg('Pilih halaman atau isi slug custom.', true);
      return;
    }
    if (cmsLoadBtn) cmsLoadBtn.disabled = true;
    setCmsMsg('Memuat konten CMS (' + targetPage + ')...');

    window.ASAApi.adminCmsList(targetPage).then(function (res) {
      if (cmsLoadBtn) cmsLoadBtn.disabled = false;
      if (!res.ok || !res.data || !res.data.ok || !Array.isArray(res.data.entries)) {
        setCmsMsg((res.data && res.data.error) || 'Gagal memuat konten CMS.', true);
        return;
      }

      setCmsEntries(res.data.entries);
      setCmsMsg('Konten CMS berhasil dimuat.');
    }).catch(function () {
      if (cmsLoadBtn) cmsLoadBtn.disabled = false;
      setCmsMsg('Kesalahan jaringan.', true);
    });
  }

  function saveCmsContent() {
    if (!cmsPage || !cmsRows) return;
    var targetPage = getCmsTargetPage();
    if (!targetPage) {
      setCmsMsg('Pilih halaman atau isi slug custom.', true);
      return;
    }

    var entries;
    try {
      entries = collectCmsEntries(false);
    } catch (err) {
      setCmsMsg(err && err.message ? err.message : 'Baris CMS tidak valid.', true);
      return;
    }

    if (cmsSaveBtn) cmsSaveBtn.disabled = true;
    setCmsMsg('Menyimpan konten CMS...');

    window.ASAApi.getCsrfToken().then(function (csrf) {
      return window.ASAApi.adminCmsSave(targetPage, entries, csrf);
    }).then(function (res) {
      if (cmsSaveBtn) cmsSaveBtn.disabled = false;
      if (!res.ok || !res.data || !res.data.ok) {
        setCmsMsg((res.data && res.data.error) || 'Gagal menyimpan konten CMS.', true);
        return;
      }
      setCmsMsg('Konten CMS disimpan (' + (res.data.saved || 0) + ' item).');
      setCmsEntries(entries);
    }).catch(function () {
      if (cmsSaveBtn) cmsSaveBtn.disabled = false;
      setCmsMsg('Kesalahan jaringan.', true);
    });
  }

  function fillCmsTemplate() {
    if (!cmsPage) return;
    var targetPage = getCmsTargetPage();
    var list = CMS_TEMPLATES[targetPage] || [];
    if (!list.length) {
      setCmsMsg('Template belum tersedia untuk ' + targetPage + '.', true);
      return;
    }
    setCmsEntries(list);
    setCmsMsg('Template visual dimuat. Silakan sesuaikan lalu simpan.');
  }

  function copyCmsFromSource() {
    if (!cmsPage || !cmsCopySource) return;
    var targetPage = getCmsTargetPage();
    if (!targetPage) {
      setCmsMsg('Pilih halaman tujuan atau isi slug custom.', true);
      return;
    }
    var source = cmsCopySource.value;
    if (!source) {
      setCmsMsg('Pilih halaman sumber dulu.', true);
      return;
    }
    if (source === targetPage) {
      setCmsMsg('Halaman sumber dan tujuan tidak boleh sama.', true);
      return;
    }
    if (cmsCopySourceBtn) cmsCopySourceBtn.disabled = true;
    setCmsMsg('Menyalin konten dari ' + source + '...');

    window.ASAApi.adminCmsList(source).then(function (res) {
      if (cmsCopySourceBtn) cmsCopySourceBtn.disabled = false;
      if (!res.ok || !res.data || !res.data.ok || !Array.isArray(res.data.entries)) {
        setCmsMsg((res.data && res.data.error) || 'Gagal menyalin dari halaman sumber.', true);
        return;
      }
      setCmsEntries(res.data.entries);
      setCmsMsg('Konten dari ' + source + ' disalin ke editor halaman aktif.');
    }).catch(function () {
      if (cmsCopySourceBtn) cmsCopySourceBtn.disabled = false;
      setCmsMsg('Kesalahan jaringan.', true);
    });
  }

  function clearCmsRows() {
    renderCmsRows([]);
    setCmsMsg('Semua baris dikosongkan.');
  }

  function insertCmsComponent() {
    if (!cmsComponentType || !cmsComponentTarget || !cmsComponentMode) return;
    var type = String(cmsComponentType.value || '');
    var html = CMS_COMPONENT_LIBRARY[type] || '';
    if (!html) {
      setCmsMsg('Komponen tidak tersedia.', true);
      return;
    }

    var target = String(cmsComponentTarget.value || '').trim();
    if (!target) {
      setCmsMsg('Isi selector target komponen.', true);
      return;
    }

    var mode = String(cmsComponentMode.value || '__append_html');
    if (mode !== '__append_html' && mode !== '__prepend_html' && mode !== '__replace_html') {
      mode = '__append_html';
    }

    var keyBase = 'component_' + type;
    var entries = collectCmsEntries(true);
    var n = 1;
    var key = keyBase + '_' + n;
    while (entries.some(function (e) { return e.content_key === key; })) {
      n += 1;
      key = keyBase + '_' + n;
    }

    addCmsRow({
      content_key: key,
      selector: target,
      attr_name: mode,
      content_value: html,
      is_html: true,
      is_active: true,
      sort_order: 500 + n,
    });

    setCmsMsg('Komponen ' + type + ' ditambahkan ke editor. Simpan untuk menerapkan.');
  }

  if (cmsLoadBtn) {
    cmsLoadBtn.addEventListener('click', loadCmsContent);
  }
  if (cmsSaveBtn) {
    cmsSaveBtn.addEventListener('click', saveCmsContent);
  }
  if (cmsTemplateBtn) {
    cmsTemplateBtn.addEventListener('click', fillCmsTemplate);
  }
  if (cmsCopySourceBtn) {
    cmsCopySourceBtn.addEventListener('click', copyCmsFromSource);
  }
  if (cmsAddBtn) {
    cmsAddBtn.addEventListener('click', function () { addCmsRow({}); });
  }
  if (cmsClearBtn) {
    cmsClearBtn.addEventListener('click', clearCmsRows);
  }
  if (cmsComponentInsertBtn) {
    cmsComponentInsertBtn.addEventListener('click', insertCmsComponent);
  }
  if (cmsPage) {
    cmsPage.addEventListener('change', function () {
      setCmsMsg('');
      renderCmsRows([]);
    });
    loadCmsContent();
  }
  if (cmsPageCustom) {
    cmsPageCustom.addEventListener('input', function () {
      setCmsMsg('Target halaman: ' + getCmsTargetPage());
    });
  }
})();
