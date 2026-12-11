/**
 * ArtHub Persia theme persistence.
 * The selected light/dark mode and accent color are stored in localStorage.
 * Theme controls exist only on the home page; other pages only apply the
 * already-saved settings and never expose or change the controls.
 */
(function () {
  'use strict';

  var THEME_KEY = 'ahp_theme';
  var ACCENT_KEY = 'ahp_accent';
  var DEFAULT_ACCENT = { accent: '#D8A84E', dim: '#B98C3D', ink: '#1A1408' };

  function hexToRgb(hex) {
    hex = String(hex || '').replace('#', '');
    if (hex.length === 3) hex = hex.split('').map(function (c) { return c + c; }).join('');
    var num = parseInt(hex, 16);
    return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255 };
  }

  function rgbToHex(r, g, b) {
    return '#' + [r, g, b].map(function (v) {
      return Math.max(0, Math.min(255, Math.round(v))).toString(16).padStart(2, '0');
    }).join('');
  }

  function relativeLuminance(hex) {
    var rgb = hexToRgb(hex);
    var a = [rgb.r, rgb.g, rgb.b].map(function (v) {
      v /= 255;
      return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * a[0] + 0.7152 * a[1] + 0.0722 * a[2];
  }

  function darken(hex, amount) {
    var rgb = hexToRgb(hex);
    return rgbToHex(rgb.r * (1 - amount), rgb.g * (1 - amount), rgb.b * (1 - amount));
  }

  function contrastInk(hex) {
    return relativeLuminance(hex) > 0.5 ? '#1A1408' : '#F1EDE6';
  }

  function computeAccent(hex) {
    return { accent: hex, dim: darken(hex, 0.18), ink: contrastInk(hex) };
  }

  function readTheme() {
    try {
      var value = localStorage.getItem(THEME_KEY);
      return value === 'light' || value === 'dark' ? value : null;
    } catch (e) {
      return null;
    }
  }

  function readAccent() {
    try {
      var value = JSON.parse(localStorage.getItem(ACCENT_KEY) || 'null');
      return value && value.accent ? value : null;
    } catch (e) {
      return null;
    }
  }

  function applyTheme(mode) {
    document.documentElement.setAttribute('data-theme', mode);
    var metaTheme = document.querySelector('meta[name="theme-color"]');
    if (metaTheme) {
      metaTheme.setAttribute('content', mode === 'light' ? '#F7F3EA' : '#14121B');
    }
    var icon = document.getElementById('theme-mode-icon');
    if (icon) icon.textContent = mode === 'light' ? '☀️' : '🌙';
  }

  function applyAccent(values) {
    var root = document.documentElement.style;
    root.setProperty('--accent', values.accent);
    root.setProperty('--accent-dim', values.dim);
    root.setProperty('--accent-ink', values.ink);
  }

  function saveTheme(mode) {
    try { localStorage.setItem(THEME_KEY, mode); } catch (e) {}
    applyTheme(mode);
  }

  function saveAccent(hex) {
    var values = computeAccent(hex);
    try { localStorage.setItem(ACCENT_KEY, JSON.stringify(values)); } catch (e) {}
    applyAccent(values);
    updateActiveSwatch(hex);
  }

  function resetAccent() {
    try { localStorage.removeItem(ACCENT_KEY); } catch (e) {}
    applyAccent(DEFAULT_ACCENT);
    updateActiveSwatch(DEFAULT_ACCENT.accent);
  }

  function updateActiveSwatch(hex) {
    document.querySelectorAll('.accent-swatches .swatch').forEach(function (button) {
      button.classList.toggle(
        'active',
        String(button.getAttribute('data-color') || '').toLowerCase() === String(hex || '').toLowerCase()
      );
    });
  }

  function closePopover() {
    var popover = document.getElementById('theme-popover');
    var backdrop = document.getElementById('theme-popover-backdrop');
    if (popover) popover.hidden = true;
    if (backdrop) backdrop.hidden = true;
  }

  function initTheme() {
    // Always re-apply the saved settings on every page.
    // There are deliberately no theme controls on non-home pages.
    var mode = readTheme() || document.documentElement.getAttribute('data-theme') || 'dark';
    if (mode !== 'light' && mode !== 'dark') mode = 'dark';
    applyTheme(mode);

    var accent = readAccent();
    applyAccent(accent || DEFAULT_ACCENT);

    // Only bind controls when the home-page controls actually exist.
    var modeBtn = document.getElementById('theme-mode-btn');
    var colorBtn = document.getElementById('theme-color-btn');
    var popover = document.getElementById('theme-popover');
    var backdrop = document.getElementById('theme-popover-backdrop');
    var colorInput = document.getElementById('accent-custom-input');
    var resetBtn = document.getElementById('accent-reset-btn');

    if (!modeBtn && !colorBtn && !popover && !backdrop) return;

    if (modeBtn) {
      modeBtn.onclick = function () {
        var current = readTheme() || document.documentElement.getAttribute('data-theme') || 'dark';
        saveTheme(current === 'light' ? 'dark' : 'light');
      };
    }

    if (colorBtn) {
      colorBtn.onclick = function () {
        if (popover) popover.hidden = false;
        if (backdrop) backdrop.hidden = false;
      };
    }

    if (backdrop) {
      backdrop.onclick = closePopover;
    }

    if (colorInput) {
      colorInput.value = accent ? accent.accent : DEFAULT_ACCENT.accent;
      colorInput.oninput = function () { saveAccent(colorInput.value); };
    }

    document.querySelectorAll('.accent-swatches .swatch').forEach(function (button) {
      button.onclick = function () {
        var hex = button.getAttribute('data-color');
        if (!hex) return;
        saveAccent(hex);
        if (colorInput) colorInput.value = hex;
      };
    });

    if (resetBtn) {
      resetBtn.onclick = function () {
        resetAccent();
        if (colorInput) colorInput.value = DEFAULT_ACCENT.accent;
      };
    }

    document.onkeydown = function (event) {
      if (event.key === 'Escape') closePopover();
    };

    updateActiveSwatch(accent ? accent.accent : DEFAULT_ACCENT.accent);
  }

  // Apply immediately as well as on DOM ready, so the saved theme survives
  // normal navigation and bfcache restores without requiring a keyboard shortcut.
  (function applySavedThemeEarly() {
    var mode = readTheme();
    if (mode) applyTheme(mode);
    var accent = readAccent();
    if (accent) applyAccent(accent);
  })();

  document.addEventListener('DOMContentLoaded', initTheme);
  window.addEventListener('pageshow', initTheme);
})();
