(function () {
  'use strict';

  if (!window.ASAApi) return;

  function currentPageSlug() {
    var custom = document.body && document.body.getAttribute('data-cms-page-slug');
    if (custom && String(custom).trim() !== '') {
      return String(custom).trim().toLowerCase();
    }

    var path = window.location.pathname || '';
    var clean = path.split('#')[0].split('?')[0];
    var parts = clean.split('/');
    var file = parts[parts.length - 1] || 'index.html';
    return String(file).toLowerCase();
  }

  function applyEntry(entry) {
    if (!entry || typeof entry.selector !== 'string' || entry.selector.trim() === '') {
      return;
    }

    var nodes;
    try {
      nodes = document.querySelectorAll(entry.selector);
    } catch (_e) {
      return;
    }

    if (!nodes || !nodes.length) {
      return;
    }

    var value = entry.content_value == null ? '' : String(entry.content_value);
    var attrName = entry.attr_name == null ? '' : String(entry.attr_name).trim();

    Array.prototype.forEach.call(nodes, function (node) {
      if (attrName) {
        if (attrName === '__append_html') {
          node.insertAdjacentHTML('beforeend', value);
          return;
        }
        if (attrName === '__prepend_html') {
          node.insertAdjacentHTML('afterbegin', value);
          return;
        }
        if (attrName === '__replace_html') {
          node.outerHTML = value;
          return;
        }
        if (attrName === '__remove') {
          node.remove();
          return;
        }
        node.setAttribute(attrName, value);
        return;
      }

      if (entry.is_html) {
        node.innerHTML = value;
      } else {
        node.textContent = value;
      }
    });
  }

  function loadCmsContent() {
    var page = currentPageSlug();
    window.ASAApi.cmsPage(page).then(function (res) {
      if (!res.ok || !res.data || !res.data.ok || !Array.isArray(res.data.entries)) {
        return;
      }

      res.data.entries.forEach(applyEntry);
    }).catch(function () {
      // Fail silently: hardcoded content tetap tampil.
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', loadCmsContent);
  } else {
    loadCmsContent();
  }
})();
