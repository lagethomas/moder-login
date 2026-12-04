<?php
/**
 * Partial: avatar vetorial interativo.
 *
 * O SVG é decorativo (aria-hidden no contêiner). As interações são aplicadas
 * por resources/js/pages/auth.js através dos data-attributes:
 * - [data-avatar-svg]  estado geral (is-sleepy, is-blinking, hands-cover...)
 * - [data-avatar-head] inclinação da cabeça
 * - [data-avatar-face] paralaxe dos olhos
 * - [data-pupil]       movimento das pupilas
 * - [data-avatar-mouth] expressão da boca
 */
?>
<div class="avatar-wrapper" data-avatar aria-hidden="true">
    <svg class="avatar-svg is-sleepy" data-avatar-svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" focusable="false">
        <defs>
            <clipPath id="auth-left-eye-clip">
                <ellipse cx="78" cy="106" rx="13" ry="14" />
            </clipPath>
            <clipPath id="auth-right-eye-clip">
                <ellipse cx="122" cy="106" rx="13" ry="14" />
            </clipPath>
            <clipPath id="auth-torso-clip">
                <path d="M36 200 C36 164, 64 152, 100 152 C136 152, 164 164, 164 200 Z" />
            </clipPath>
        </defs>

        <!-- Tronco e vestuário -->
        <g class="avatar-body">
            <g class="outfit-day" clip-path="url(#auth-torso-clip)">
                <rect class="svg-shirt-day" x="34" y="150" width="132" height="52" />
                <rect class="svg-shirt-day-placket" x="96" y="168" width="8" height="32" rx="2" />
                <circle class="svg-shirt-day-button" cx="100" cy="178" r="1.8" />
                <circle class="svg-shirt-day-button" cx="100" cy="188" r="1.8" />
                <path class="svg-shirt-day-collar" d="M77 152 L100 172 L123 152 L114 149 L100 164 L86 149 Z" />
            </g>

            <g class="outfit-night" clip-path="url(#auth-torso-clip)">
                <rect class="svg-pajama-base" x="34" y="150" width="132" height="52" />
                <rect class="svg-pajama-stripe" x="50" y="150" width="7" height="52" />
                <rect class="svg-pajama-stripe" x="68" y="150" width="7" height="52" />
                <rect class="svg-pajama-stripe" x="86" y="150" width="7" height="52" />
                <rect class="svg-pajama-stripe" x="107" y="150" width="7" height="52" />
                <rect class="svg-pajama-stripe" x="125" y="150" width="7" height="52" />
                <rect class="svg-pajama-stripe" x="143" y="150" width="7" height="52" />
                <path class="svg-pajama-trim" d="M75 152 L100 177 L125 152 L117 149 L100 168 L83 149 Z" />
                <line class="avatar-pajama-line" x1="100" y1="175" x2="100" y2="200" />
                <circle class="svg-pajama-button" cx="100" cy="182" r="2.2" />
                <circle class="svg-pajama-button" cx="100" cy="193" r="2.2" />
            </g>

            <rect class="svg-skin-shadow" x="88" y="133" width="24" height="25" rx="10" />
        </g>

        <!-- Cabeça articulada -->
        <g class="avatar-head-group" data-avatar-head>
            <circle class="svg-skin-shadow" cx="46" cy="110" r="11" />
            <circle class="svg-skin-shadow" cx="154" cy="110" r="11" />

            <rect class="svg-skin" x="50" y="56" width="100" height="92" rx="44" />

            <path class="svg-hair" d="M48 96 C46 58, 70 38, 102 38 C134 38, 154 58, 152 96 C150 78, 138 68, 124 66 C112 74, 92 76, 74 68 C60 70, 50 80, 48 96 Z" />
            <path class="svg-hair-highlight" d="M76 46 C92 40, 114 42, 128 52 C114 50, 92 50, 76 46 Z" />

            <!-- Touca de dormir (modo escuro) -->
            <g class="sleep-cap-group">
                <path class="svg-cap-body" d="M51 74 C53 34, 88 20, 118 28 C136 33, 146 44, 150 54 C140 53, 133 57, 127 64 C108 58, 76 60, 51 74 Z" />
                <path class="avatar-cap-stripe" d="M76 34 Q96 42 114 33" fill="none" stroke-width="4" stroke-linecap="round" />
                <path class="avatar-cap-stripe" d="M98 27 Q116 37 132 34" fill="none" stroke-width="4" stroke-linecap="round" />
                <path class="svg-cap-band" d="M47 74 C66 61, 134 61, 153 74 C154 81, 149 85, 143 83 C124 72, 76 72, 57 83 C51 85, 46 81, 47 74 Z" />
                <g class="sleep-cap-pompom">
                    <circle class="svg-cap-pompom" cx="151" cy="55" r="8.5" />
                </g>
            </g>

            <g class="avatar-face-features" data-avatar-face>
                <ellipse class="svg-cheek" cx="67" cy="123" rx="8" ry="5" />
                <ellipse class="svg-cheek" cx="133" cy="123" rx="8" ry="5" />

                <path class="avatar-eyebrow-left avatar-brow" d="M64 87 Q78 82 90 87" fill="none" stroke-width="3.6" stroke-linecap="round" />
                <path class="avatar-eyebrow-right avatar-brow" d="M110 87 Q122 82 136 87" fill="none" stroke-width="3.6" stroke-linecap="round" />

                <!-- Olho esquerdo -->
                <g>
                    <ellipse class="svg-eye-white" cx="78" cy="106" rx="13" ry="14" />
                    <g class="avatar-pupil" data-pupil="left" clip-path="url(#auth-left-eye-clip)">
                        <circle class="svg-iris" cx="78" cy="106" r="7.5" />
                        <circle class="svg-pupil" cx="78" cy="106" r="4.2" />
                        <circle class="svg-glint" cx="75.5" cy="103" r="2" />
                    </g>
                    <rect class="avatar-eyelid svg-skin" x="64" y="91" width="28" height="30" rx="12" />
                </g>

                <!-- Olho direito -->
                <g>
                    <ellipse class="svg-eye-white" cx="122" cy="106" rx="13" ry="14" />
                    <g class="avatar-pupil" data-pupil="right" clip-path="url(#auth-right-eye-clip)">
                        <circle class="svg-iris" cx="122" cy="106" r="7.5" />
                        <circle class="svg-pupil" cx="122" cy="106" r="4.2" />
                        <circle class="svg-glint" cx="119.5" cy="103" r="2" />
                    </g>
                    <rect class="avatar-eyelid svg-skin" x="108" y="91" width="28" height="30" rx="12" />
                </g>

                <path class="avatar-nose" d="M97 115 Q100 119 103 115" fill="none" stroke-width="2.6" stroke-linecap="round" />

                <path class="avatar-mouth" data-avatar-mouth d="M88 130 Q100 138 112 130" fill="none" stroke-width="3.2" stroke-linecap="round" />
            </g>
        </g>

        <!-- Mão esquerda -->
        <g class="avatar-hand-left">
            <rect class="svg-shirt-day outfit-sleeve-day" x="45" y="138" width="26" height="68" rx="13" />
            <g class="outfit-sleeve-night">
                <rect class="svg-pajama-base" x="45" y="138" width="26" height="68" rx="13" />
                <rect class="svg-pajama-trim" x="45" y="138" width="26" height="7" rx="3" />
            </g>
            <rect class="svg-hand" x="42" y="88" width="44" height="54" rx="18" />
            <rect class="svg-hand" x="44" y="80" width="10" height="24" rx="5" />
            <rect class="svg-hand" x="54" y="76" width="10" height="28" rx="5" />
            <rect class="svg-hand" x="64" y="78" width="10" height="26" rx="5" />
            <rect class="svg-hand" x="74" y="83" width="10" height="22" rx="5" />
        </g>

        <!-- Mão direita -->
        <g class="avatar-hand-right">
            <rect class="svg-shirt-day outfit-sleeve-day" x="129" y="138" width="26" height="68" rx="13" />
            <g class="outfit-sleeve-night">
                <rect class="svg-pajama-base" x="129" y="138" width="26" height="68" rx="13" />
                <rect class="svg-pajama-trim" x="129" y="138" width="26" height="7" rx="3" />
            </g>
            <rect class="svg-hand" x="114" y="88" width="44" height="54" rx="18" />
            <rect class="svg-hand" x="116" y="83" width="10" height="22" rx="5" />
            <rect class="svg-hand" x="126" y="78" width="10" height="26" rx="5" />
            <g class="peek-finger-gap">
                <rect class="svg-hand" x="136" y="76" width="10" height="28" rx="5" />
                <rect class="svg-hand" x="146" y="80" width="10" height="24" rx="5" />
            </g>
        </g>
    </svg>
</div>
