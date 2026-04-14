(function (global) {
  'use strict';

  var BASE = 'api/';

  function url(path) {
    return BASE + path.replace(/^\//, '');
  }

  global.ASAApi = {
    fetchCsrf: function () {
      return fetch(url('csrf.php'), { credentials: 'include' }).then(function (r) {
        return r.json();
      });
    },

    getCsrfToken: function () {
      return this.fetchCsrf().then(function (d) {
        return d.csrf_token || '';
      });
    },

    login: function (email, password, csrf) {
      return fetch(url('auth/login.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ email: email, password: password, csrf_token: csrf }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    forgotSend: function (email, csrf) {
      return fetch(url('auth/forgot-send.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ email: email, csrf_token: csrf }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    forgotVerifyOtp: function (email, otp, csrf) {
      return fetch(url('auth/forgot-verify-otp.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ email: email, otp: otp, csrf_token: csrf }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    forgotReset: function (email, resetToken, password, csrf) {
      return fetch(url('auth/forgot-reset.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({
          email: email,
          reset_token: resetToken,
          password: password,
          csrf_token: csrf,
        }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    register: function (payload, csrf) {
      payload.csrf_token = csrf;
      return fetch(url('auth/register.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify(payload),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    logout: function (csrf) {
      return fetch(url('auth/logout.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ csrf_token: csrf }),
      }).then(function (r) {
        return r.json();
      });
    },

    me: function () {
      return fetch(url('auth/me.php'), { credentials: 'include' }).then(function (r) {
        return r.json();
      });
    },

    candidatesList: function (religion, location) {
      var q = new URLSearchParams();
      if (religion && religion !== 'all') q.set('religion', religion);
      if (location && location !== 'all') q.set('location', location);
      var s = q.toString();
      return fetch(url('candidates/list.php') + (s ? '?' + s : ''), {
        credentials: 'include',
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    likeProfile: function (likedUserId, csrf) {
      return fetch(url('candidates/like.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ liked_user_id: likedUserId, csrf_token: csrf }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },

    /** Admin: aktifkan/nonaktifkan akses Jelajahi Profil untuk user_id (bukan admin). */
    adminMemberJelajahi: function (userId, allowed, csrf) {
      return fetch(url('admin/member-jelajahi.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({
          user_id: userId,
          jelajahi_allowed: !!allowed,
          csrf_token: csrf,
        }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    adminUsersList: function () {
      return fetch(url('admin/users-list.php'), { credentials: 'include' }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    /** Admin: ubah role dan/atau jelajahi_allowed (lihat api/admin/user-update.php). */
    adminUserUpdate: function (payload, csrf) {
      payload.csrf_token = csrf;
      return fetch(url('admin/user-update.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify(payload),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    /** Publik: URL wa.me untuk tombol paket Regular / Premium. */
    whatsappLinks: function () {
      return fetch(url('site/whatsapp-links.php')).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },

    adminWhatsappGet: function () {
      return fetch(url('admin/whatsapp-settings.php'), { credentials: 'include' }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },

    adminWhatsappSave: function (payload, csrf) {
      payload.csrf_token = csrf;
      return fetch(url('admin/whatsapp-settings.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify(payload),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },

    adminCmsList: function (page) {
      var q = new URLSearchParams();
      q.set('page', page || '');
      return fetch(url('admin/cms-content.php') + '?' + q.toString(), { credentials: 'include' }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    adminCmsSave: function (page, entries, csrf) {
      return fetch(url('admin/cms-content.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({
          page: page || '',
          entries: Array.isArray(entries) ? entries : [],
          csrf_token: csrf,
        }),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    cmsPage: function (page) {
      var q = new URLSearchParams();
      q.set('page', page || '');
      return fetch(url('site/cms-content.php') + '?' + q.toString()).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, status: r.status, data: d };
        });
      });
    },

    profileGet: function () {
      return fetch(url('profile/get.php'), { credentials: 'include' }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },

    profileUpdate: function (payload, csrf) {
      payload.csrf_token = csrf;
      return fetch(url('profile/update.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify(payload),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },

    contactSubmit: function (payload, csrf) {
      payload.csrf_token = csrf;
      return fetch(url('contact/submit.php'), {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify(payload),
      }).then(function (r) {
        return r.json().then(function (d) {
          return { ok: r.ok, data: d };
        });
      });
    },
  };
})(typeof window !== 'undefined' ? window : this);

if (typeof document !== 'undefined') {
  document.addEventListener('DOMContentLoaded', function () {
    var wrap = document.querySelector('.header-social.d-flex');
    if (!wrap || !window.ASAApi) return;

    var authLink = wrap.querySelector('a.btn-primary');
    if (!authLink) return;
    var authHref = (authLink.getAttribute('href') || '').split('/').pop();
    if (authHref !== 'login.html' && authHref !== 'profil.html') return;

    function asaRemoveAdminExtras() {
      var ha = document.getElementById('asa-header-admin');
      if (ha) {
        ha.remove();
      }
      document.querySelectorAll('[data-asa-admin-nav]').forEach(function (n) {
        n.remove();
      });
      document.querySelectorAll('[data-asa-admin-oc]').forEach(function (n) {
        n.remove();
      });
    }

    function asaRemoveLoggedInUi() {
      document.body.classList.remove('asa-logged-in');
      asaRemoveAdminExtras();
      var o = document.getElementById('asa-offcanvas-auth');
      if (o) {
        o.remove();
      }
    }

    function asaAttachLogout(btn) {
      btn.addEventListener('click', function () {
        btn.disabled = true;
        window.ASAApi.getCsrfToken().then(function (csrf) {
          return window.ASAApi.logout(csrf);
        }).then(function () {
          asaRemoveLoggedInUi();
          window.location.href = 'index.html';
        }).catch(function () {
          asaRemoveLoggedInUi();
          window.location.href = 'index.html';
        });
      });
    }

    window.ASAApi.me().then(function (d) {
      if (!d || !d.ok || !d.authenticated) {
        asaRemoveLoggedInUi();
        return;
      }

      document.body.classList.add('asa-logged-in');

      authLink.textContent = 'Profil';
      authLink.setAttribute('href', 'profil.html');

      if (!wrap.querySelector('#asa-header-logout')) {
        var out = document.createElement('button');
        out.type = 'button';
        out.id = 'asa-header-logout';
        out.className = 'btn btn-primary py-2';
        out.setAttribute('aria-label', 'Keluar dari akun');
        out.textContent = 'Keluar';
        asaAttachLogout(out);
        var toggler = wrap.querySelector('.fbs__net-navbar-toggler');
        if (toggler) {
          wrap.insertBefore(out, toggler);
        } else {
          wrap.appendChild(out);
        }
      }

      var offcanvasBody = document.querySelector('#fbs__net-navbars .offcanvas-body');
      if (offcanvasBody && !document.getElementById('asa-offcanvas-auth')) {
        var box = document.createElement('div');
        box.id = 'asa-offcanvas-auth';
        box.className = 'asa-offcanvas-auth';
        var ocLink = document.createElement('a');
        ocLink.href = 'profil.html';
        ocLink.className = 'asa-offcanvas-auth__link';
        ocLink.textContent = 'Profil';
        var ocBtn = document.createElement('button');
        ocBtn.type = 'button';
        ocBtn.className = 'asa-offcanvas-auth__logout';
        ocBtn.setAttribute('aria-label', 'Keluar dari akun');
        ocBtn.textContent = 'Keluar';
        asaAttachLogout(ocBtn);
        box.appendChild(ocLink);
        box.appendChild(ocBtn);
        offcanvasBody.appendChild(box);
      }

      var isAdmin = d.user && d.user.role === 'admin';
      if (isAdmin) {
        var onAdminPage =
          /admin\.php/i.test(window.location.pathname || '') ||
          /admin\.php/i.test(window.location.href || '');
        var navUl = document.querySelector('#fbs__net-navbars ul.navbar-nav');
        if (navUl && !navUl.querySelector('[data-asa-admin-nav]')) {
          var tentangA = navUl.querySelector('a[href="tentang.html"]');
          var tentangLi = tentangA ? tentangA.closest('li') : null;
          var admLi = document.createElement('li');
          admLi.className = 'nav-item';
          admLi.setAttribute('data-asa-admin-nav', '1');
          var admLink = document.createElement('a');
          admLink.className = 'nav-link scroll-link';
          admLink.href = 'admin.php';
          admLink.textContent = 'Admin';
          admLink.setAttribute('aria-label', 'Panel admin');
          if (onAdminPage) {
            admLink.classList.add('active');
            admLink.setAttribute('aria-current', 'page');
          }
          admLi.appendChild(admLink);
          if (tentangLi) {
            navUl.insertBefore(admLi, tentangLi.nextSibling);
          } else {
            navUl.appendChild(admLi);
          }
        }
      } else {
        asaRemoveAdminExtras();
      }
    }).catch(function () {
      asaRemoveLoggedInUi();
    });
  });
}
