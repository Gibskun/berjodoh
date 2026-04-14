/**
 * Toast ringan — palet mengikuti tema halaman (body.asa-notify-theme-login | asa-notify-theme-profil).
 */
(function (global) {
  'use strict';

  var ICONS = {
    info: 'i',
    success: '✓',
    warning: '!',
    error: '!',
  };

  function detectTheme() {
    var b = document.body;
    if (b && b.classList.contains('asa-notify-theme-profil')) return 'profil';
    return 'login';
  }

  function ensureContainer(theme) {
    var id = 'asa-notify-container';
    var el = document.getElementById(id);
    if (!el) {
      el = document.createElement('div');
      el.id = id;
      el.setAttribute('aria-live', 'polite');
      el.setAttribute('aria-relevant', 'additions');
      document.body.appendChild(el);
    }
    el.className = 'asa-notify-container asa-notify-container--' + theme;
    return el;
  }

  /**
   * @param {string} message
   * @param {{ variant?: string, duration?: number, theme?: string }} opts
   */
  function showAsaNotify(message, opts) {
    opts = opts || {};
    var text = message == null ? '' : String(message);
    var variant = opts.variant || 'info';
    if (variant !== 'success' && variant !== 'warning' && variant !== 'error') {
      variant = 'info';
    }
    var duration = opts.duration != null ? opts.duration : variant === 'error' ? 5200 : 4200;
    var theme = opts.theme || detectTheme();
    var container = ensureContainer(theme);

    var toast = document.createElement('div');
    toast.className = 'asa-notify-toast asa-notify-toast--' + variant;
    toast.setAttribute('role', 'status');

    var icon = document.createElement('span');
    icon.className = 'asa-notify-toast__icon';
    icon.setAttribute('aria-hidden', 'true');
    icon.textContent = ICONS[variant] || ICONS.info;

    var span = document.createElement('span');
    span.className = 'asa-notify-toast__text';
    span.textContent = text;

    toast.appendChild(icon);
    toast.appendChild(span);
    container.appendChild(toast);

    function removeToast() {
      toast.classList.add('asa-notify-toast--out');
      setTimeout(function () {
        if (toast.parentNode) toast.parentNode.removeChild(toast);
      }, 300);
    }

    var t = duration > 0 ? setTimeout(removeToast, duration) : null;

    toast.addEventListener('click', function () {
      if (t) clearTimeout(t);
      removeToast();
    });

    return { close: removeToast };
  }

  global.showAsaNotify = showAsaNotify;
})(typeof window !== 'undefined' ? window : this);
