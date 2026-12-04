/**
 * resources/js/pages/auth.js
 * Inicialização exclusiva das telas públicas de autenticação.
 *
 * HTML/CSS-first:
 * - validação de formato: HTML5 (required, type=email, minlength);
 * - estados visuais: CSS (:user-invalid, [data-theme], prefers-reduced-motion);
 * - JavaScript restrito a tema persistido, revelar senha, loading e avatar.
 */

const MOUTH_PATHS = {
    neutral: 'M88 130 Q100 138 112 130',
    sleepy: 'M93 132 Q100 135 107 132',
    curious: 'M92 132 Q100 137 108 132',
    happy: 'M85 128 Q100 144 115 128',
    alert: 'M90 136 Q100 128 110 136',
    peek: 'M91 131 Q101 138 111 129',
};

export function initAuthPages() {
    const page = document.querySelector('[data-module="auth"]');
    if (!page) return;

    initThemeToggle(page);
    initPasswordToggles(page);
    initAvatar(page);
    initLoadingState(page);
}

function initThemeToggle(root) {
    const button = root.querySelector('[data-action="toggle-theme"]');
    if (!button) return;

    const html = document.documentElement;
    const label = button.querySelector('[data-theme-label]');
    const moon = button.querySelector('[data-theme-icon="moon"]');
    const sun = button.querySelector('[data-theme-icon="sun"]');

    const sync = (theme) => {
        const isDark = theme === 'dark';
        button.setAttribute('aria-pressed', String(isDark));
        if (label) label.textContent = isDark ? 'Modo claro' : 'Modo escuro';
        moon?.classList.toggle('hidden', isDark);
        sun?.classList.toggle('hidden', !isDark);
    };

    // Sincroniza o botão com o tema já renderizado pelo servidor.
    sync(html.getAttribute('data-theme') || 'light');

    // TODO: persistir o tema na sessão do servidor (cookie httpOnly) para
    // eliminar o intervalo entre a renderização e a leitura do localStorage.
    try {
        const saved = localStorage.getItem('theme');
        if (saved === 'light' || saved === 'dark') {
            html.setAttribute('data-theme', saved);
            sync(saved);
        }
    } catch {
        // Armazenamento indisponível: mantém o tema do servidor.
    }

    button.addEventListener('click', () => {
        const nextTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', nextTheme);
        sync(nextTheme);

        try {
            localStorage.setItem('theme', nextTheme);
        } catch {
            // Armazenamento indisponível: a preferência vale só nesta sessão.
        }

        root.dispatchEvent(new CustomEvent('auth:theme', {
            bubbles: true,
            detail: { theme: nextTheme },
        }));
    });
}

function initPasswordToggles(root) {
    root.querySelectorAll('[data-action="toggle-password"]').forEach((button) => {
        const wrapper = button.closest('.input-icon-wrapper');
        const input = wrapper?.querySelector('input');
        const icon = button.querySelector('.ph');
        if (!input) return;

        button.addEventListener('click', () => {
            const isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!isVisible));
            button.setAttribute('aria-label', isVisible ? 'Mostrar senha' : 'Ocultar senha');
            icon?.classList.toggle('ph-eye', isVisible);
            icon?.classList.toggle('ph-eye-slash', !isVisible);
            input.focus();
        });
    });
}

function initAvatar(root) {
    const svg = root.querySelector('[data-avatar-svg]');
    if (!svg) return;

    const card = root.querySelector('.auth-card');
    const head = svg.querySelector('[data-avatar-head]');
    const face = svg.querySelector('[data-avatar-face]');
    const pupils = Array.from(svg.querySelectorAll('[data-pupil]'));
    const mouth = svg.querySelector('[data-avatar-mouth]');
    const email = root.querySelector('input[type="email"]');
    const password = root.querySelector('input[name="password"]');
    const toggle = root.querySelector('[data-action="toggle-password"]');
    const html = document.documentElement;

    let isPasswordFocused = false;
    let isUserActive = false;
    let sleepyTimer = 0;

    const setMouth = (type) => {
        if (mouth) mouth.setAttribute('d', MOUTH_PATHS[type] || MOUTH_PATHS.neutral);
    };

    const hasFeedback = () => Boolean(
        card?.classList.contains('is-error') || card?.classList.contains('is-success')
    );

    const clearFeedback = () => {
        card?.classList.remove('is-error', 'is-success');
        svg.classList.remove('expr-alert', 'expr-happy');
    };

    const wake = () => {
        isUserActive = true;
        svg.classList.remove('is-sleepy');
        window.clearTimeout(sleepyTimer);
    };

    const scheduleSleepy = () => {
        window.clearTimeout(sleepyTimer);
        sleepyTimer = window.setTimeout(() => {
            const active = document.activeElement;
            const interacting = active === email || active === password || active === toggle;
            if (interacting || hasFeedback()) return;

            isUserActive = false;
            svg.classList.add('is-sleepy');
            if (html.getAttribute('data-theme') === 'dark') setMouth('sleepy');
        }, 1800);
    };

    const resetHead = () => {
        if (head) head.style.transform = '';
        if (face) face.style.transform = '';
        pupils.forEach((pupil) => {
            pupil.style.transform = '';
        });
        svg.classList.remove('expr-curious');

        if (!hasFeedback()) {
            const isDarkIdle = html.getAttribute('data-theme') === 'dark' && !isUserActive;
            setMouth(isDarkIdle ? 'sleepy' : 'neutral');
        }
    };

    const trackEmail = () => {
        wake();
        clearFeedback();
        if (!email) return;

        const length = email.value.length;
        const cursor = typeof email.selectionStart === 'number' ? email.selectionStart : length;
        const progress = Math.min(Math.max(length, cursor) / 26, 1);
        const factor = (progress * 2) - 1;

        pupils.forEach((pupil) => {
            pupil.style.transform = `translate(${factor * 5.2}px, 3.2px)`;
        });
        if (face) face.style.transform = `translate(${factor * 3.2}px, 1.8px)`;
        if (head) head.style.transform = `translate(${factor * 2.5}px, 1px) rotate(${factor * 4.5}deg)`;

        svg.classList.add('expr-curious');
        setMouth('curious');
    };

    const updateHands = () => {
        clearFeedback();
        svg.classList.remove('expr-curious');
        const isVisible = password?.type === 'text';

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
            pupils.forEach((pupil, index) => {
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
        pupils.forEach((pupil) => {
            pupil.style.transform = '';
        });
        setMouth('neutral');
    };

    // Estado inicial vindo do servidor (erro/sucesso) ou tema escuro ocioso.
    if (card?.classList.contains('is-error')) {
        isUserActive = true;
        svg.classList.remove('is-sleepy');
        svg.classList.add('expr-alert');
        setMouth('alert');
    } else if (card?.classList.contains('is-success')) {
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
        email.addEventListener('focus', () => {
            isPasswordFocused = false;
            svg.classList.remove('hands-cover', 'hands-peek');
            trackEmail();
        });
        email.addEventListener('input', trackEmail);
        email.addEventListener('click', trackEmail);
        email.addEventListener('blur', () => {
            window.setTimeout(() => {
                if (document.activeElement !== password && document.activeElement !== toggle) {
                    resetHead();
                    scheduleSleepy();
                }
            }, 50);
        });
    }

    if (password) {
        password.addEventListener('focus', () => {
            isPasswordFocused = true;
            updateHands();
        });
        password.addEventListener('input', wake);
        password.addEventListener('blur', () => {
            window.setTimeout(() => {
                if (document.activeElement === toggle) return;
                if (password.type !== 'text') {
                    isPasswordFocused = false;
                    updateHands();
                }
            }, 60);
        });
    }

    if (toggle) {
        // O handler de visibilidade roda antes deste; o type já foi alternado.
        toggle.addEventListener('click', () => {
            isPasswordFocused = true;
            updateHands();
        });
    }

    const scheduleBlink = () => {
        const next = 2700 + Math.random() * 3300;
        window.setTimeout(() => {
            if (!svg.classList.contains('hands-cover')) {
                svg.classList.add('is-blinking');
                window.setTimeout(() => svg.classList.remove('is-blinking'), 130);
            }
            scheduleBlink();
        }, next);
    };

    scheduleBlink();

    root.addEventListener('auth:theme', (event) => {
        const theme = event.detail?.theme;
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
    root.querySelectorAll('[data-loading]').forEach((button) => {
        const form = button.closest('form');
        if (!form) return;

        form.addEventListener('submit', () => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.querySelector('.btn-label')?.setAttribute('hidden', 'hidden');
            button.querySelector('.spinner')?.removeAttribute('hidden');
        });
    });
}
