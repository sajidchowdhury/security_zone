(function () {
  'use strict';

  var storageKey = 'securityzone-ui-theme';
  var root = document.documentElement;
  var MAX_TOASTS = 4;

  /* --------------------------------------------------------------------
     Toasts - presentation replacement for alert() pop-ups.
     Usage:  szToast('Supplier saved')                 (type inferred)
             szToast(msg, 'error')                     (forced type)
             szToast(msg, 'success', { duration: 9000 })
     The message is shown in the top-right corner; errors stay longer.
     -------------------------------------------------------------------- */
  var ICONS = {
    success: '<span class="fa fa-check-circle" aria-hidden="true"></span>',
    error: '<span class="fa fa-exclamation-triangle" aria-hidden="true"></span>',
    info: '<span class="fa fa-info-circle" aria-hidden="true"></span>'
  };

  function inferType(message) {
    var m = String(message);
    if (/success|saved|updated|inserted|deleted|deleted!|done|completed|copied/i.test(m)) return 'success';
    if (/error|failed|fail|invalid|can ?t|can not|cannot|please|not blank|blank|empty|required|missing|reject|select a|enter a/i.test(m)) return 'error';
    return 'info';
  }

  function toastContainer() {
    var box = document.getElementById('sz-toasts');
    if (!box) {
      box = document.createElement('div');
      box.id = 'sz-toasts';
      box.setAttribute('aria-live', 'polite');
      document.body.appendChild(box);
    }
    return box;
  }

  function removeToast(node) {
    if (!node || node.dataset.szClosing === '1') return;
    node.dataset.szClosing = '1';
    node.classList.add('sz-toast-out');
    setTimeout(function () {
      if (node.parentNode) node.parentNode.removeChild(node);
    }, 250);
  }

  window.szToast = function (message, type, opts) {
    opts = opts || {};
    var kind = type || inferType(message);
    var duration = opts.duration || (kind === 'error' ? 6500 : 3200);

    var box = toastContainer();
    var node = document.createElement('div');
    node.className = 'sz-toast sz-toast-' + kind;
    node.setAttribute('role', kind === 'error' ? 'alert' : 'status');
    node.innerHTML =
      ICONS[kind] +
      '<div class="sz-toast-msg"></div>' +
      '<button type="button" class="sz-toast-close" aria-label="Dismiss">&times;</button>';
    node.querySelector('.sz-toast-msg').textContent = String(message == null ? '' : message);

    node.querySelector('.sz-toast-close').addEventListener('click', function () {
      removeToast(node);
    });
    box.appendChild(node);

    // keep at most MAX_TOASTS on screen
    while (box.children.length > MAX_TOASTS) {
      removeToast(box.children[0]);
    }
    setTimeout(function () { removeToast(node); }, duration);

    return { dismiss: function () { removeToast(node); } };
  };

  /* --------------------------------------------------------------------
     Light / dark theme toggle - rendered inside the horizontal top bar
     so it sits with the other icons instead of floating over them.
     -------------------------------------------------------------------- */
  function preferredTheme() {
    try {
      var saved = localStorage.getItem(storageKey);
      if (saved === 'light' || saved === 'dark') return saved;
    } catch (e) {}
    return 'light';
  }

  function applyTheme(theme) {
    var selected = theme === 'dark' ? 'dark' : 'light';
    root.setAttribute('data-sz-theme', selected);

    var button = document.getElementById('sz-theme-toggle');
    if (button) {
      button.setAttribute('aria-pressed', selected === 'dark' ? 'true' : 'false');
      button.innerHTML = selected === 'dark'
        ? '<span class="fa fa-sun-o" aria-hidden="true"></span><span>Light mode</span>'
        : '<span class="fa fa-moon-o" aria-hidden="true"></span><span>Dark mode</span>';
    }

    try { localStorage.setItem(storageKey, selected); } catch (e) {}
  }

  function installControl() {
    if (document.getElementById('sz-theme-toggle')) return;

    var button = document.createElement('button');
    button.type = 'button';
    button.id = 'sz-theme-toggle';
    button.title = 'Switch dark / light mode';
    button.setAttribute('aria-label', 'Switch color theme');
    button.addEventListener('click', function () {
      applyTheme(root.getAttribute('data-sz-theme') === 'dark' ? 'light' : 'dark');
    });

    var bar = document.querySelector('.x-navigation-horizontal');
    if (bar) {
      var li = document.createElement('li');
      li.className = 'xn-icon-button pull-right sz-theme-item';
      li.appendChild(button);
      var signout = bar.querySelector('li.pull-right:last-of-type');
      if (signout) { bar.insertBefore(li, signout); } else { bar.appendChild(li); }
    } else {
      document.body.appendChild(button);
    }
    applyTheme(preferredTheme());
  }

  applyTheme(preferredTheme());

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', installControl);
  } else {
    installControl();
  }
}());
