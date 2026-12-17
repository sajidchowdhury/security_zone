(function () {
  'use strict';

  var storageKey = 'securityzone-ui-theme';
  var root = document.documentElement;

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
        ? '<span aria-hidden="true">☀</span><span>Light mode</span>'
        : '<span aria-hidden="true">☾</span><span>Dark mode</span>';
    }

    try { localStorage.setItem(storageKey, selected); } catch (e) {}
  }

  function installControl() {
    if (document.getElementById('sz-theme-toggle')) return;

    var button = document.createElement('button');
    button.type = 'button';
    button.id = 'sz-theme-toggle';
    button.setAttribute('aria-label', 'Switch color theme');

    button.addEventListener('click', function () {
      applyTheme(root.getAttribute('data-sz-theme') === 'dark' ? 'light' : 'dark');
    });

    document.body.appendChild(button);
    applyTheme(preferredTheme());
  }

  applyTheme(preferredTheme());

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', installControl);
  } else {
    installControl();
  }
}());
