let currentStep = 0;
const steps = document.querySelectorAll('.step');
let onboardingData = {};
let csrfToken = '';
let forgotEmailActive = '';
let forgotResetToken = '';
let otpTimerId = null;

function notify(message, variant, duration) {
  if (window.showAsaNotify) {
    var o = { variant: variant || 'info' };
    if (duration != null) o.duration = duration;
    window.showAsaNotify(message, o);
  } else {
    alert(message);
  }
}

function showOnlyStep(id) {
  steps.forEach(function (step) {
    step.classList.remove('active');
  });
  const el = document.getElementById(id);
  if (el) el.classList.add('active');
}

function stopOtpTimer() {
  if (otpTimerId) {
    clearInterval(otpTimerId);
    otpTimerId = null;
  }
}

function startOtpTimer(seconds) {
  const label = document.getElementById('forgotOtpTimer');
  const resendBtn = document.getElementById('btnForgotResend');
  stopOtpTimer();
  let left = seconds;
  function tick() {
    if (label) {
      label.textContent = left > 0 ? 'Kedaluwarsa dalam ' + left + ' d' : 'OTP kedaluwarsa.';
    }
    if (resendBtn) resendBtn.disabled = left > 0;
    if (left <= 0) {
      stopOtpTimer();
      return;
    }
    left -= 1;
  }
  tick();
  otpTimerId = setInterval(tick, 1000);
}

function showStep(index) {
  steps.forEach((step) => step.classList.remove('active'));
  if (steps[index]) steps[index].classList.add('active');
}

function nextStep() {
  const agamaEl = document.getElementById('agama');
  const kerjaEl = document.getElementById('pekerjaan');
  const tujuanEl = document.getElementById('tujuan');

  if (currentStep === 0) {
    if (!agamaEl || !agamaEl.value) {
      notify('Pilih agama dulu.', 'warning');
      return;
    }
  }
  if (currentStep === 1) {
    if (!onboardingData.ketertarikan) {
      notify('Pilih dulu ketertarikan kamu.', 'warning');
      return;
    }
  }
  if (currentStep === 2) {
    if (!kerjaEl || !kerjaEl.value.trim()) {
      notify('Isi pekerjaan dulu.', 'warning');
      return;
    }
  }
  if (currentStep === 3) {
    if (!tujuanEl || !tujuanEl.value) {
      notify('Pilih tujuan dulu.', 'warning');
      return;
    }
  }

  currentStep++;
  showStep(currentStep);
}

function selectOption(btn, value) {
  btn.parentElement.querySelectorAll('button').forEach((b) => b.classList.remove('selected'));
  btn.classList.add('selected');
  onboardingData.ketertarikan = value;
}

function showLogin() {
  stopOtpTimer();
  forgotResetToken = '';
  forgotEmailActive = '';
  const otpInput = document.getElementById('forgotOtpInput');
  if (otpInput) otpInput.value = '';
  const np = document.getElementById('forgotNewPassword');
  if (np) np.value = '';
  showOnlyStep('login-step');
}

function showForgotEmail() {
  stopOtpTimer();
  forgotResetToken = '';
  forgotEmailActive = '';
  const otpInput = document.getElementById('forgotOtpInput');
  if (otpInput) otpInput.value = '';
  const np = document.getElementById('forgotNewPassword');
  if (np) np.value = '';
  showOnlyStep('forgot-step-email');
}

function restart() {
  currentStep = 0;
  showStep(0);
}

function readWizard() {
  const agama = document.getElementById('agama');
  const pekerjaan = document.getElementById('pekerjaan');
  const tujuan = document.getElementById('tujuan');
  return {
    agama: agama && agama.value ? agama.value : '',
    ketertarikan: onboardingData.ketertarikan || '',
    pekerjaan: pekerjaan ? pekerjaan.value.trim() : '',
    tujuan: tujuan && tujuan.value ? tujuan.value : '',
  };
}

async function doRegister() {
  if (!window.ASAApi) return;
  const nameEl = document.getElementById('regName');
  const emailEl = document.getElementById('regEmail');
  const passEl = document.getElementById('regPassword');
  const name = nameEl ? nameEl.value.trim() : '';
  const email = emailEl ? emailEl.value.trim() : '';
  const password = passEl ? passEl.value : '';
  if (!name || !email || !password) {
    notify('Lengkapi nama, email, dan password.', 'warning');
    return;
  }
  const w = readWizard();
  try {
    const csrf = csrfToken || (await window.ASAApi.getCsrfToken());
    csrfToken = csrf;
    const res = await window.ASAApi.register(
      {
        name,
        email,
        password,
        agama: w.agama,
        ketertarikan: w.ketertarikan,
        pekerjaan: w.pekerjaan,
        tujuan: w.tujuan,
      },
      csrf
    );
    if (res.ok && res.data.ok) {
      window.location.href = 'profil.html';
      return;
    }
    notify(res.data.error || 'Pendaftaran gagal.', 'error');
  } catch (e) {
    notify('Tidak terhubung ke server. Pastikan PHP & database sudah jalan.', 'error');
  }
}

async function doLogin() {
  if (!window.ASAApi) return;
  const emailEl = document.getElementById('loginEmail');
  const passEl = document.getElementById('loginPassword');
  const email = emailEl ? emailEl.value.trim() : '';
  const password = passEl ? passEl.value : '';
  if (!email || !password) {
    notify('Isi email dan password.', 'warning');
    return;
  }
  try {
    const csrf = csrfToken || (await window.ASAApi.getCsrfToken());
    csrfToken = csrf;
    const res = await window.ASAApi.login(email, password, csrf);
    if (res.ok && res.data.ok) {
      const params = new URLSearchParams(window.location.search);
      const next = params.get('next');
      const safe =
        next &&
        !next.includes('://') &&
        !next.startsWith('//') &&
        !next.startsWith('javascript:');
      window.location.href = safe ? next : 'index_after_login.html';
      return;
    }
    notify(res.data.error || 'Login gagal.', 'error');
  } catch (e) {
    notify('Tidak terhubung ke server.', 'error');
  }
}

async function doForgotSend(fromResend) {
  if (!window.ASAApi) return;
  const emailEl = document.getElementById('forgotEmail');
  var email = '';
  if (fromResend && forgotEmailActive) {
    email = forgotEmailActive;
  } else {
    email = emailEl ? emailEl.value.trim().toLowerCase() : '';
  }
  if (!email) {
    notify('Isi email.', 'warning');
    return;
  }
  try {
    const csrf = csrfToken || (await window.ASAApi.getCsrfToken());
    csrfToken = csrf;
    const res = await window.ASAApi.forgotSend(email, csrf);
    if (res.ok && res.data.ok) {
      forgotEmailActive = email;
      const hint = document.getElementById('forgotOtpHint');
      if (hint) {
        hint.textContent = fromResend
          ? 'Kode baru dikirim ke ' + email + '. Berlaku 1 menit.'
          : 'Kode dikirim ke ' + email + '. Berlaku 1 menit.';
      }
      const otpInput = document.getElementById('forgotOtpInput');
      if (otpInput) otpInput.value = '';
      showOnlyStep('forgot-step-otp');
      startOtpTimer(60);
      if (!fromResend) {
        notify(res.data.message || 'Periksa email Anda.', 'info', 7000);
      } else {
        notify('Kode OTP baru telah dikirim. Berlaku 1 menit.', 'info', 4500);
      }
      return;
    }
    notify(res.data.error || 'Permintaan gagal.', 'error');
  } catch (e) {
    notify('Tidak terhubung ke server.', 'error');
  }
}

async function doForgotVerify() {
  if (!window.ASAApi) return;
  const otpEl = document.getElementById('forgotOtpInput');
  const otp = otpEl ? otpEl.value.replace(/\D/g, '') : '';
  if (otp.length !== 6) {
    notify('Masukkan 6 digit OTP.', 'warning');
    return;
  }
  if (!forgotEmailActive) {
    notify('Kirim OTP dulu.', 'warning');
    return;
  }
  try {
    const csrf = csrfToken || (await window.ASAApi.getCsrfToken());
    csrfToken = csrf;
    const res = await window.ASAApi.forgotVerifyOtp(forgotEmailActive, otp, csrf);
    if (res.ok && res.data.ok && res.data.reset_token) {
      stopOtpTimer();
      forgotResetToken = res.data.reset_token;
      const np = document.getElementById('forgotNewPassword');
      if (np) np.value = '';
      showOnlyStep('forgot-step-password');
      return;
    }
    notify(res.data.error || 'OTP tidak valid atau sudah kedaluwarsa.', 'error');
  } catch (e) {
    notify('Tidak terhubung ke server.', 'error');
  }
}

async function doForgotSavePassword() {
  if (!window.ASAApi) return;
  const passEl = document.getElementById('forgotNewPassword');
  const password = passEl ? passEl.value : '';
  if (password.length < 8) {
    notify('Password minimal 8 karakter.', 'warning');
    return;
  }
  if (!forgotEmailActive || !forgotResetToken) {
    notify('Sesi reset tidak valid. Mulai dari awal.', 'error');
    return;
  }
  try {
    const csrf = csrfToken || (await window.ASAApi.getCsrfToken());
    csrfToken = csrf;
    const res = await window.ASAApi.forgotReset(forgotEmailActive, forgotResetToken, password, csrf);
    if (res.ok && res.data.ok) {
      notify(res.data.message || 'Password berhasil diubah.', 'success');
      const loginEmail = document.getElementById('loginEmail');
      if (loginEmail) loginEmail.value = forgotEmailActive;
      showLogin();
      return;
    }
    notify(res.data.error || 'Gagal menyimpan password.', 'error');
  } catch (e) {
    notify('Tidak terhubung ke server.', 'error');
  }
}

document.addEventListener('DOMContentLoaded', function () {
  var qs = new URLSearchParams(window.location.search);
  if (qs.get('daftar') === '1' || qs.get('register') === '1') {
    restart();
  } else {
    showLogin();
  }
  if (window.ASAApi) {
    window.ASAApi.fetchCsrf().then(function (d) {
      if (d && d.csrf_token) csrfToken = d.csrf_token;
    }).catch(function () {});
  }

  const btnReg = document.getElementById('btnRegister');
  const btnLog = document.getElementById('btnLogin');
  if (btnReg) btnReg.addEventListener('click', function (e) {
    e.preventDefault();
    doRegister();
  });
  if (btnLog) btnLog.addEventListener('click', function (e) {
    e.preventDefault();
    doLogin();
  });

  const loginEmail = document.getElementById('loginEmail');
  const loginPassword = document.getElementById('loginPassword');
  if (loginEmail) {
    loginEmail.addEventListener('keydown', function (ev) {
      if (ev.key !== 'Enter') return;
      ev.preventDefault();
      if (loginPassword) loginPassword.focus();
    });
  }
  if (loginPassword) {
    loginPassword.addEventListener('keydown', function (ev) {
      if (ev.key !== 'Enter') return;
      ev.preventDefault();
      doLogin();
    });
  }

  const regName = document.getElementById('regName');
  const regEmail = document.getElementById('regEmail');
  const regPassword = document.getElementById('regPassword');
  if (regName) {
    regName.addEventListener('keydown', function (ev) {
      if (ev.key !== 'Enter') return;
      ev.preventDefault();
      if (regEmail) regEmail.focus();
    });
  }
  if (regEmail) {
    regEmail.addEventListener('keydown', function (ev) {
      if (ev.key !== 'Enter') return;
      ev.preventDefault();
      if (regPassword) regPassword.focus();
    });
  }
  if (regPassword) {
    regPassword.addEventListener('keydown', function (ev) {
      if (ev.key !== 'Enter') return;
      ev.preventDefault();
      doRegister();
    });
  }

  const linkForgot = document.getElementById('linkForgotPassword');
  if (linkForgot) {
    linkForgot.addEventListener('click', function () {
      showForgotEmail();
      const fe = document.getElementById('forgotEmail');
      const le = document.getElementById('loginEmail');
      if (fe && le && le.value.trim()) fe.value = le.value.trim();
    });
    linkForgot.addEventListener('keydown', function (ev) {
      if (ev.key === 'Enter' || ev.key === ' ') {
        ev.preventDefault();
        linkForgot.click();
      }
    });
  }

  const btnFs = document.getElementById('btnForgotSend');
  const btnFv = document.getElementById('btnForgotVerify');
  const btnFr = document.getElementById('btnForgotResend');
  const btnFp = document.getElementById('btnForgotSavePassword');
  if (btnFs) btnFs.addEventListener('click', function (e) {
    e.preventDefault();
    doForgotSend(false);
  });
  if (btnFv) btnFv.addEventListener('click', function (e) {
    e.preventDefault();
    doForgotVerify();
  });
  if (btnFr) btnFr.addEventListener('click', function (e) {
    e.preventDefault();
    doForgotSend(true);
  });
  if (btnFp) btnFp.addEventListener('click', function (e) {
    e.preventDefault();
    doForgotSavePassword();
  });
});
