<?php
/**
 * Partial: cenário atmosférico animado (dia e noite).
 *
 * Puramente decorativo: aria-hidden e pointer-events none.
 * A camada visível é controlada por [data-theme] no <html>.
 * Todas as animações ficam em resources/css/modules/auth.css.
 */
?>
<div class="auth-backdrop" aria-hidden="true">
    <!-- Camada diurna -->
    <div class="auth-scene-layer auth-scene-day">
        <div class="auth-sun-wrap">
            <div class="auth-sun-glow"></div>
            <svg class="auth-sun-rays" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false">
                <circle class="auth-sun-disc" cx="50" cy="50" r="22" />
                <line class="auth-sun-ray" x1="50" y1="8" x2="50" y2="18" />
                <line class="auth-sun-ray" x1="50" y1="82" x2="50" y2="92" />
                <line class="auth-sun-ray" x1="8" y1="50" x2="18" y2="50" />
                <line class="auth-sun-ray" x1="82" y1="50" x2="92" y2="50" />
                <line class="auth-sun-ray" x1="20.3" y1="20.3" x2="27.4" y2="27.4" />
                <line class="auth-sun-ray" x1="72.6" y1="72.6" x2="79.7" y2="79.7" />
                <line class="auth-sun-ray" x1="79.7" y1="20.3" x2="72.6" y2="27.4" />
                <line class="auth-sun-ray" x1="27.4" y1="72.6" x2="20.3" y2="79.7" />
            </svg>
        </div>

        <svg class="auth-cloud auth-cloud-1" viewBox="0 0 200 70" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M32 60 H168 C184 60 194 49 194 36 C194 24 184 15 172 15 C168 6 158 2 147 4 C139 -2 125 -2 116 6 C106 -1 90 1 83 11 C72 9 61 15 58 25 C43 25 32 35 32 48 Z" />
        </svg>
        <svg class="auth-cloud auth-cloud-2" viewBox="0 0 200 70" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M26 58 H162 C177 58 186 48 186 36 C186 25 177 17 166 17 C161 8 150 5 140 8 C131 2 117 3 109 11 C99 6 85 9 79 18 C67 17 57 24 55 34 C40 34 26 44 26 58 Z" />
        </svg>
        <svg class="auth-cloud auth-cloud-3" viewBox="0 0 200 70" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M32 60 H168 C184 60 194 49 194 36 C194 24 184 15 172 15 C168 6 158 2 147 4 C139 -2 125 -2 116 6 C106 -1 90 1 83 11 C72 9 61 15 58 25 C43 25 32 35 32 48 Z" />
        </svg>

        <svg class="auth-bird auth-bird-1" viewBox="0 0 36 16" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M2 11 Q10 3 18 11 Q26 3 34 11" />
        </svg>
        <svg class="auth-bird auth-bird-2" viewBox="0 0 36 16" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M2 11 Q10 3 18 11 Q26 3 34 11" />
        </svg>
        <svg class="auth-bird auth-bird-3" viewBox="0 0 36 16" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M2 11 Q10 3 18 11 Q26 3 34 11" />
        </svg>
    </div>

    <!-- Camada noturna -->
    <div class="auth-scene-layer auth-scene-night">
        <div class="auth-moon-wrap">
            <div class="auth-moon-glow"></div>
            <svg class="auth-moon" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" focusable="false">
                <path class="auth-moon-crescent" d="M46 12 A28 28 0 1 0 68 54 A22 22 0 1 1 46 12 Z" />
            </svg>
        </div>

        <span class="auth-star auth-star-md auth-star-1"></span>
        <span class="auth-star auth-star-sm auth-star-2"></span>
        <span class="auth-star auth-star-md auth-star-3"></span>
        <span class="auth-star auth-star-sm auth-star-4"></span>
        <span class="auth-star auth-star-md auth-star-5"></span>
        <span class="auth-star auth-star-sm auth-star-6"></span>
        <span class="auth-star auth-star-md auth-star-7"></span>
        <span class="auth-star auth-star-sm auth-star-8"></span>
        <span class="auth-star auth-star-sm auth-star-9"></span>
        <span class="auth-star auth-star-md auth-star-10"></span>
        <span class="auth-star auth-star-sm auth-star-11"></span>
        <span class="auth-star auth-star-md auth-star-12"></span>

        <span class="auth-firefly auth-firefly-1"></span>
        <span class="auth-firefly auth-firefly-2"></span>
        <span class="auth-firefly auth-firefly-3"></span>
        <span class="auth-firefly auth-firefly-4"></span>
        <span class="auth-firefly auth-firefly-5"></span>

        <span class="auth-shooting-star"></span>
    </div>
</div>
