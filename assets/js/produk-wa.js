(function () {
  'use strict';

  function applyLinks(data) {
    document.querySelectorAll('a.js-wa-produk').forEach(function (a) {
      var pkg = a.getAttribute('data-wa-package');
      var url = pkg === 'premium' ? data.url_premium : data.url_regular;
      a.classList.remove('js-wa-produk--disabled');
      if (url) {
        a.href = url;
        a.target = '_blank';
        a.rel = 'noopener noreferrer';
        a.removeAttribute('aria-disabled');
        a.title = '';
      } else {
        a.href = '#';
        a.removeAttribute('target');
        a.removeAttribute('rel');
        a.setAttribute('aria-disabled', 'true');
        a.classList.add('js-wa-produk--disabled');
        a.title = 'WhatsApp belum dikonfigurasi oleh admin.';
        a.addEventListener('click', function (e) {
          e.preventDefault();
        });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (!document.querySelector('a.js-wa-produk')) return;
    if (!window.ASAApi || !window.ASAApi.whatsappLinks) return;
    window.ASAApi.whatsappLinks()
      .then(function (res) {
        if (!res.ok || !res.data || !res.data.ok) return;
        applyLinks(res.data);
      })
      .catch(function () {});
  });
})();
