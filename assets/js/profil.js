function notifyProfil(message, variant) {
  if (window.showAsaNotify) {
    window.showAsaNotify(message, { variant: variant || 'info', theme: 'profil' });
  } else {
    alert(message);
  }
}

document.addEventListener('DOMContentLoaded', function () {
  const upload = document.getElementById('uploadPhoto');
  const preview = document.getElementById('avatarPreview');
  var avatarOriginalSrc = preview ? preview.getAttribute('src') : '';
  if (upload && preview) {
    upload.addEventListener('change', function (e) {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function () {
        preview.src = reader.result;
      };
      reader.readAsDataURL(file);
    });
  }
  var resetPhoto = document.getElementById('btnResetPhoto');
  if (resetPhoto && preview) {
    resetPhoto.addEventListener('click', function () {
      if (upload) upload.value = '';
      preview.src = avatarOriginalSrc || 'assets/images/kandidat/gambar4.jpg';
    });
  }

  if (!window.ASAApi) return;

  window.ASAApi.profileGet().then(function (res) {
    if (!res.ok || !res.data.ok) {
      window.location.href = 'login.html';
      return;
    }
    var d = res.data;
    window.__profilOriginalEmail = (d.email || '').trim().toLowerCase();
    setVal('profilUsername', d.username);
    setVal('profilName', d.name);
    setVal('profilEmail', d.email);
    var p = d.profile;
    if (p) {
      setVal('profilCompany', p.company);
      setVal('profilHeadline', p.headline || p.occupation);
      setVal('profilBio', p.bio);
      setVal('profilBirthday', p.birth_date || '');
      setVal('profilPhone', p.phone);
      setVal('profilWebsite', p.website);
      if (p.photo_url && preview) {
        preview.src = p.photo_url;
        avatarOriginalSrc = p.photo_url;
      }
    }
  });

  var saveBtn = document.getElementById('btnSaveProfil');
  if (saveBtn) saveBtn.addEventListener('click', saveProfile);

  var logoutBtn = document.getElementById('btnLogoutProfil');
  if (logoutBtn && window.ASAApi) {
    logoutBtn.addEventListener('click', function () {
      logoutBtn.disabled = true;
      window.ASAApi.getCsrfToken().then(function (csrf) {
        return window.ASAApi.logout(csrf);
      }).then(function () {
        window.location.href = 'index.html';
      }).catch(function () {
        window.location.href = 'index.html';
      });
    });
  }

  initProfilEmailModal();
});

function setVal(id, v) {
  var el = document.getElementById(id);
  if (el && v != null && v !== undefined) el.value = v;
}

function val(id) {
  var el = document.getElementById(id);
  return el ? el.value.trim() : '';
}

function isProfilEmailModalOpen() {
  var m = document.getElementById('profilEmailPassModal');
  return m && !m.hasAttribute('hidden');
}

function showProfilModalError(msg) {
  var err = document.getElementById('profilEmailPassError');
  if (!err) return;
  err.textContent = msg || '';
  err.hidden = !msg;
}

function clearProfilModalError() {
  showProfilModalError('');
}

function openProfilEmailModal() {
  var m = document.getElementById('profilEmailPassModal');
  var inp = document.getElementById('profilModalCurrentPass');
  clearProfilModalError();
  if (inp) inp.value = '';
  if (m) {
    m.removeAttribute('hidden');
    document.body.classList.add('profil-modal-open');
  }
  if (inp) {
    setTimeout(function () {
      inp.focus();
    }, 80);
  }
}

function closeProfilEmailModal() {
  var m = document.getElementById('profilEmailPassModal');
  var inp = document.getElementById('profilModalCurrentPass');
  var btn = document.getElementById('profilEmailPassConfirm');
  if (inp) inp.value = '';
  clearProfilModalError();
  if (btn) btn.disabled = false;
  if (m) {
    m.setAttribute('hidden', '');
    document.body.classList.remove('profil-modal-open');
  }
}

function initProfilEmailModal() {
  var modal = document.getElementById('profilEmailPassModal');
  if (!modal) return;

  modal.querySelectorAll('[data-profil-modal-close]').forEach(function (el) {
    el.addEventListener('click', function () {
      closeProfilEmailModal();
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && isProfilEmailModalOpen()) {
      closeProfilEmailModal();
    }
  });

  var confirmBtn = document.getElementById('profilEmailPassConfirm');
  if (confirmBtn) {
    confirmBtn.addEventListener('click', function () {
      var inp = document.getElementById('profilModalCurrentPass');
      var pw = inp ? inp.value.trim() : '';
      if (!pw) {
        showProfilModalError('Masukkan kata sandi saat ini.');
        if (inp) inp.focus();
        return;
      }
      clearProfilModalError();
      var prep = prepareProfileSave(pw);
      if (prep.error) {
        showProfilModalError(prep.error);
        return;
      }
      if (prep.needModal) {
        showProfilModalError('Masih memerlukan kata sandi.');
        return;
      }
      confirmBtn.disabled = true;
      executeProfileSave(prep.payload).finally(function () {
        confirmBtn.disabled = false;
      });
    });
  }
}

/**
 * @param {string|undefined} passwordOverride — dari modal; undefined = pakai field tab Kata sandi
 */
function prepareProfileSave(passwordOverride) {
  var curPassEl = document.getElementById('profilCurrentPass');
  var fromField = curPassEl ? curPassEl.value.trim() : '';
  var curVal = passwordOverride !== undefined ? String(passwordOverride).trim() : fromField;

  var newPass = document.getElementById('profilNewPass');
  var confirmPass = document.getElementById('profilRepeatPass');
  var np = newPass ? newPass.value : '';
  var cp = confirmPass ? confirmPass.value : '';

  if (np || cp) {
    if (np !== cp) {
      return { error: 'Konfirmasi password tidak sesuai' };
    }
  }

  var emailVal = val('profilEmail').toLowerCase();
  var orig = window.__profilOriginalEmail || '';
  var emailChanged = !!(emailVal && emailVal !== orig);
  var wantsPwdChange = np.length > 0;

  var needsCurPass = emailChanged || wantsPwdChange;
  if (needsCurPass && !curVal) {
    if (passwordOverride === undefined) {
      return { needModal: true };
    }
    return { error: 'Kata sandi tidak boleh kosong.' };
  }

  var payload = {
    username: val('profilUsername'),
    name: val('profilName'),
    email: emailVal,
    headline: val('profilHeadline'),
    occupation: val('profilHeadline'),
    bio: val('profilBio'),
    birth_date: val('profilBirthday') || null,
    company: val('profilCompany'),
    phone: val('profilPhone'),
    website: val('profilWebsite'),
  };

  if (emailChanged && curVal) {
    payload.current_password = curVal;
  }
  if (wantsPwdChange && curVal) {
    payload.current_password = curVal;
    payload.new_password = np;
  }

  return { payload: payload };
}

function executeProfileSave(payload) {
  return window.ASAApi.getCsrfToken().then(function (csrf) {
    return window.ASAApi.profileUpdate(payload, csrf);
  }).then(function (res) {
    if (res.ok && res.data.ok) {
      closeProfilEmailModal();
      notifyProfil('Profil berhasil diperbarui', 'success');
      if (res.data.email) {
        window.__profilOriginalEmail = String(res.data.email).trim().toLowerCase();
        setVal('profilEmail', res.data.email);
      }
      var newPass = document.getElementById('profilNewPass');
      var confirmPass = document.getElementById('profilRepeatPass');
      var curPass = document.getElementById('profilCurrentPass');
      if (newPass) newPass.value = '';
      if (confirmPass) confirmPass.value = '';
      if (curPass) curPass.value = '';
      return;
    }
    return Promise.reject(new Error((res.data && res.data.error) || 'Gagal menyimpan'));
  }).catch(function (err) {
    var msg = (err && err.message) ? err.message : 'Tidak terhubung ke server';
    if (isProfilEmailModalOpen()) {
      showProfilModalError(msg);
    } else {
      notifyProfil(msg, 'error');
    }
    return Promise.reject(err);
  });
}

function saveProfile() {
  if (!window.ASAApi) return;

  var prep = prepareProfileSave(undefined);
  if (prep.error) {
    notifyProfil(prep.error, 'warning');
    return;
  }
  if (prep.needModal) {
    openProfilEmailModal();
    return;
  }
  executeProfileSave(prep.payload).catch(function () {});
}
