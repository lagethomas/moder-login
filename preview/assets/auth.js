/* Preview temporário — versão clássica das interações de auth. */

(function () {
  'use strict';

  var MOUTH_PATHS = {
    neutral: 'M88 130 Q100 138 112 130',
    sleepy: 'M93 132 Q100 135 107 132',
    curious: 'M92 132 Q100 137 108 132',
    happy: 'M85 128 Q100 144 115 128',
    alert: 'M90 136 Q100 128 110 136',
    peek: 'M91 131 Q101 138 111 129'
  };

  function initThemeToggle(root) {
    var button = root.querySelector('[data-action="toggle-theme"]');
    if (!button) return;

    var html = document.documentElement;
    var label = button.querySelector('[data-theme-label]');
    var moon = button.querySelector('[data-theme-icon="moon"]');
    var sun = button.querySelector('[data-theme-icon="sun"]');

    function sync(theme) {
      var isDark = theme === 'dark';
      button.setAttribute('aria-pressed', String(isDark));
      if (label) label.textContent = isDark ? 'Modo claro' : 'Modo escuro';
      if (moon) moon.classList.toggle('hidden', isDark);
      if (sun) sun.classList.toggle('hidden', !isDark);
    }

    sync(html.getAttribute('data-theme') || 'light');

    try {
      var saved = localStorage.getItem('preview-theme');
      if (saved === 'light' || saved === 'dark') {
        html.setAttribute('data-theme', saved);
        sync(saved);
      }
    } catch (error) {
      /* Sem armazenamento local no preview. */
    }

    button.addEventListener('click', function () {
      var nextTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', nextTheme);
      sync(nextTheme);

      try {
        localStorage.setItem('preview-theme', nextTheme);
      } catch (error) {
        /* Sem armazenamento local no preview. */
      }

      document.cookie = 'preview_theme=' + nextTheme + '; path=/; max-age=31536000; SameSite=Lax';

      root.dispatchEvent(new CustomEvent('auth:theme', {
        bubbles: true,
        detail: { theme: nextTheme }
      }));
    });
  }

  function initPasswordToggles(root) {
    root.querySelectorAll('[data-action="toggle-password"]').forEach(function (button) {
      var wrapper = button.closest('.input-icon-wrapper');
      var input = wrapper ? wrapper.querySelector('input') : null;
      var icon = button.querySelector('.ph');
      if (!input) return;

      button.addEventListener('click', function () {
        var isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.setAttribute('aria-pressed', String(!isVisible));
        button.setAttribute('aria-label', isVisible ? 'Mostrar senha' : 'Ocultar senha');
        if (icon) {
          icon.classList.toggle('ph-eye', isVisible);
          icon.classList.toggle('ph-eye-slash', !isVisible);
        }
        input.focus();
      });
    });
  }

  function initAvatar(root) {
    var svg = root.querySelector('[data-avatar-svg]');
    if (!svg) return;

    var card = root.querySelector('.auth-card');
    var head = svg.querySelector('[data-avatar-head]');
    var face = svg.querySelector('[data-avatar-face]');
    var pupils = Array.prototype.slice.call(svg.querySelectorAll('[data-pupil]'));
    var mouth = svg.querySelector('[data-avatar-mouth]');
    var email = root.querySelector('input[type="email"]');
    var password = root.querySelector('input[name="password"]');
    var toggle = root.querySelector('[data-action="toggle-password"]');
    var html = document.documentElement;

    var isPasswordFocused = false;
    var isUserActive = false;
    var sleepyTimer = 0;

    function setMouth(type) {
      if (mouth) mouth.setAttribute('d', MOUTH_PATHS[type] || MOUTH_PATHS.neutral);
    }

    function hasFeedback() {
      return Boolean(card && (card.classList.contains('is-error') || card.classList.contains('is-success')));
    }

    function clearFeedback() {
      if (card) card.classList.remove('is-error', 'is-success');
      svg.classList.remove('expr-alert', 'expr-happy');
    }

    function wake() {
      isUserActive = true;
      svg.classList.remove('is-sleepy');
      window.clearTimeout(sleepyTimer);
    }

    function scheduleSleepy() {
      window.clearTimeout(sleepyTimer);
      sleepyTimer = window.setTimeout(function () {
        var active = document.activeElement;
        var interacting = active === email || active === password || active === toggle;
        if (interacting || hasFeedback()) return;

        isUserActive = false;
        svg.classList.add('is-sleepy');
        if (html.getAttribute('data-theme') === 'dark') setMouth('sleepy');
      }, 1800);
    }

    function resetHead() {
      if (head) head.style.transform = '';
      if (face) face.style.transform = '';
      pupils.forEach(function (pupil) {
        pupil.style.transform = '';
      });
      svg.classList.remove('expr-curious');

      if (!hasFeedback()) {
        var isDarkIdle = html.getAttribute('data-theme') === 'dark' && !isUserActive;
        setMouth(isDarkIdle ? 'sleepy' : 'neutral');
      }
    }

    function trackEmail() {
      wake();
      clearFeedback();
      if (!email) return;

      var length = email.value.length;
      var cursor = typeof email.selectionStart === 'number' ? email.selectionStart : length;
      var progress = Math.min(Math.max(length, cursor) / 26, 1);
      var factor = (progress * 2) - 1;

      pupils.forEach(function (pupil) {
        pupil.style.transform = 'translate(' + (factor * 5.2) + 'px, 3.2px)';
      });
      if (face) face.style.transform = 'translate(' + (factor * 3.2) + 'px, 1.8px)';
      if (head) head.style.transform = 'translate(' + (factor * 2.5) + 'px, 1px) rotate(' + (factor * 4.5) + 'deg)';

      svg.classList.add('expr-curious');
      setMouth('curious');
    }

    function updateHands() {
      clearFeedback();
      svg.classList.remove('expr-curious');
      var isVisible = password && password.type === 'text';

      if (!isPasswordFocused) {
        svg.classList.remove('hands-cover', 'hands-peek');
        resetHead();
        scheduleSleepy();
        return;
      }

      wake();
      if (isVisible) {
        svg.classList.remove('hands-cover');
        svg.classList.add('hands-peek');
        if (head) head.style.transform = 'translate(-2px, 1px) rotate(-3deg)';
        if (face) face.style.transform = 'translate(2px, 1px)';
        pupils.forEach(function (pupil, index) {
          pupil.style.transform = index === 0
            ? 'translate(3px, 2px)'
            : 'translate(4.5px, 2.5px)';
        });
        setMouth('peek');
        return;
      }

      svg.classList.remove('hands-peek');
      svg.classList.add('hands-cover');
      if (head) head.style.transform = 'translate(0, 2px)';
      if (face) face.style.transform = '';
      pupils.forEach(function (pupil) {
        pupil.style.transform = '';
      });
      setMouth('neutral');
    }

    if (card && card.classList.contains('is-error')) {
      isUserActive = true;
      svg.classList.remove('is-sleepy');
      svg.classList.add('expr-alert');
      setMouth('alert');
    } else if (card && card.classList.contains('is-success')) {
      isUserActive = true;
      svg.classList.remove('is-sleepy');
      svg.classList.add('expr-happy');
      setMouth('happy');
    } else if (html.getAttribute('data-theme') === 'dark') {
      svg.classList.add('is-sleepy');
      setMouth('sleepy');
    } else {
      svg.classList.remove('is-sleepy');
      setMouth('neutral');
    }

    if (email) {
      email.addEventListener('focus', function () {
        isPasswordFocused = false;
        svg.classList.remove('hands-cover', 'hands-peek');
        trackEmail();
      });
      email.addEventListener('input', trackEmail);
      email.addEventListener('click', trackEmail);
      email.addEventListener('blur', function () {
        window.setTimeout(function () {
          if (document.activeElement !== password && document.activeElement !== toggle) {
            resetHead();
            scheduleSleepy();
          }
        }, 50);
      });
    }

    if (password) {
      password.addEventListener('focus', function () {
        isPasswordFocused = true;
        updateHands();
      });
      password.addEventListener('input', wake);
      password.addEventListener('blur', function () {
        window.setTimeout(function () {
          if (document.activeElement === toggle) return;
          if (password.type !== 'text') {
            isPasswordFocused = false;
            updateHands();
          }
        }, 60);
      });
    }

    if (toggle) {
      toggle.addEventListener('click', function () {
        isPasswordFocused = true;
        updateHands();
      });
    }

    function scheduleBlink() {
      var next = 2700 + Math.random() * 3300;
      window.setTimeout(function () {
        if (!svg.classList.contains('hands-cover')) {
          svg.classList.add('is-blinking');
          window.setTimeout(function () {
            svg.classList.remove('is-blinking');
          }, 130);
        }
        scheduleBlink();
      }, next);
    }

    scheduleBlink();

    root.addEventListener('auth:theme', function (event) {
      var theme = event.detail ? event.detail.theme : null;
      if (hasFeedback()) return;

      if (theme === 'dark') {
        if (!isUserActive) {
          svg.classList.add('is-sleepy');
          setMouth('sleepy');
        }
        return;
      }

      svg.classList.remove('is-sleepy');
      setMouth(isUserActive ? 'curious' : 'neutral');
    });
  }

  function initLoadingState(root) {
    root.querySelectorAll('[data-loading]').forEach(function (button) {
      var form = button.closest('form');
      if (!form) return;

      form.addEventListener('submit', function (event) {
        // No preview não há backend: evita navegar para uma rota inexistente.
        event.preventDefault();

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        var label = button.querySelector('.btn-label');
        var spinner = button.querySelector('.spinner');
        if (label) label.setAttribute('hidden', 'hidden');
        if (spinner) spinner.removeAttribute('hidden');

        window.setTimeout(function () {
          button.disabled = false;
          button.removeAttribute('aria-busy');
          if (label) label.removeAttribute('hidden');
          if (spinner) spinner.setAttribute('hidden', 'hidden');
        }, 900);
      });
    });
  }

  function init() {
    var root = document.querySelector('[data-module="auth"]');
    if (!root) return;

    initThemeToggle(root);
    initPasswordToggles(root);
    initAvatar(root);
    initLoadingState(root);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
