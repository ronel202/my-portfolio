<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title><?= $card ? 'A Holiday Card from ' . htmlspecialchars($card['sender'], ENT_QUOTES, 'UTF-8') : '3D Christmas &amp; New Year 2027 Gift Card — Customizer &amp; Sender' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --card-w: min(74vw, 310px);
      --card-h: calc(var(--card-w) * 1.38);
      --card-t: 2px;  /* Sleek 2px rigid cardstock thickness per panel */
      --half-t: 1px;  /* Half thickness for exact translateZ offsets */

      /* Default Preset: Midnight Pine & Gold (Night Sky Backdrop) */
      --bg-studio: radial-gradient(ellipse at 50% 10%, #152540 0%, #0b1326 55%, #050811 100%);
      --cover-bg: linear-gradient(145deg, #12382b 0%, #0b241c 62%, #071712 100%);
      --inside-bg: linear-gradient(160deg, #fbf8f2 0%, #efe8db 100%);
      --back-bg: linear-gradient(145deg, #103227 0%, #071712 100%);
      --accent-hex: #d4af37;
      --edge-top: linear-gradient(90deg, #a67c22 0%, #fae8b8 50%, #9b731d 100%);
      --edge-bottom: linear-gradient(90deg, #7d5b14 0%, #d4af37 50%, #6d4f10 100%);
      --edge-side: linear-gradient(180deg, #fae8b8 0%, #d4af37 35%, #8f6b1b 72%, #e6c66a 100%);
      --edge-spine: linear-gradient(180deg, #d4af37 0%, #9b731d 50%, #d4af37 100%);
      --foil-grad: linear-gradient(135deg, #fae8b8 0%, #d4af37 35%, #fff3d1 55%, #a88022 80%, #e6c66a 100%);
      --foil-muted: rgba(212, 175, 55, 0.55);
      --ribbon-color: #8f1d2c;
      --ink-dark: #16241e;
      --ink-soft: #43574f;
      --panel-bg: rgba(11, 20, 17, 0.94);
      --header-ink: #fae8b8;
      --header-sub: rgba(250, 232, 184, 0.75);
    }

    body[data-theme="crimson"] {
      /* Crimson Velvet & Champagne (Deep Velvet Night Sky) */
      --bg-studio: radial-gradient(ellipse at 50% 10%, #2b182c 0%, #120b18 55%, #06030a 100%);
      --cover-bg: linear-gradient(145deg, #5a1422 0%, #3c0d16 62%, #24070d 100%);
      --inside-bg: linear-gradient(160deg, #fbf7f4 0%, #f1e5df 100%);
      --back-bg: linear-gradient(145deg, #47101b 0%, #24070d 100%);
      --accent-hex: #e0be86;
      --edge-top: linear-gradient(90deg, #9e742d 0%, #fce8c8 50%, #8e6724 100%);
      --edge-bottom: linear-gradient(90deg, #73521b 0%, #cfa152 50%, #634615 100%);
      --edge-side: linear-gradient(180deg, #fce8c8 0%, #cfa152 35%, #855e1e 72%, #e3be76 100%);
      --edge-spine: linear-gradient(180deg, #cfa152 0%, #8e6724 50%, #cfa152 100%);
      --foil-grad: linear-gradient(135deg, #fce8c8 0%, #cfa152 35%, #fff4dc 55%, #9e742d 80%, #e3be76 100%);
      --foil-muted: rgba(212, 166, 86, 0.55);
      --ribbon-color: #164032;
      --ink-dark: #2c151a;
      --ink-soft: #63444b;
      --panel-bg: rgba(28, 10, 14, 0.94);
      --header-ink: #fce8c8;
      --header-sub: rgba(252, 232, 200, 0.75);
    }

    body[data-theme="obsidian"] {
      /* Obsidian Eve & Fireworks Gold (Midnight Sapphire Sky) */
      --bg-studio: radial-gradient(ellipse at 50% 10%, #19223a 0%, #0b1020 55%, #03050a 100%);
      --cover-bg: linear-gradient(145deg, #1d1f26 0%, #121318 62%, #0a0b0e 100%);
      --inside-bg: linear-gradient(160deg, #f8f7f4 0%, #ebe8e1 100%);
      --back-bg: linear-gradient(145deg, #181a20 0%, #0a0b0e 100%);
      --accent-hex: #d4af37;
      --edge-top: linear-gradient(90deg, #9e812c 0%, #f9f3e3 50%, #8b7022 100%);
      --edge-bottom: linear-gradient(90deg, #6e5718 0%, #d4af37 50%, #5e4a12 100%);
      --edge-side: linear-gradient(180deg, #f9f3e3 0%, #d4af37 35%, #8b7022 72%, #e6c66a 100%);
      --edge-spine: linear-gradient(180deg, #d4af37 0%, #8b7022 50%, #d4af37 100%);
      --foil-grad: linear-gradient(135deg, #ffffff 0%, #d4af37 32%, #f9f3e3 52%, #9e812c 76%, #e6ecf5 100%);
      --foil-muted: rgba(212, 175, 55, 0.65);
      --ribbon-color: #b45309;
      --ink-dark: #18181b;
      --ink-soft: #52525b;
      --panel-bg: rgba(15, 16, 20, 0.94);
      --header-ink: #f9f3e3;
      --header-sub: rgba(249, 243, 227, 0.75);
    }

    * {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      font-family: 'Inter', sans-serif;
      background: var(--bg-studio);
      transition: background 0.35s ease;
    }

    .font-display { font-family: 'Cinzel', serif; }
    .font-serif-body { font-family: 'Cormorant Garamond', serif; }

    /* Fireworks Canvas Overlay (60fps, pointer-events: none) */
    #fx-canvas {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 35;
    }

    /* 3D Interactive Stage */
    #stage {
      position: fixed;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      perspective: 1400px;
      z-index: 10;
      user-select: none;
    }

    /* Night Sky Layer (Moon & Twinkling Stars) */
    #night-sky {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 1;
      overflow: hidden;
    }

    .night-moon {
      position: absolute;
      top: 10%;
      right: 11%;
      width: clamp(54px, 9vw, 88px);
      height: clamp(54px, 9vw, 88px);
      filter: drop-shadow(0 0 18px rgba(250, 232, 184, 0.45));
    }

    .sky-star {
      position: absolute;
      border-radius: 50%;
      background: #fff9e6;
      animation: star-twinkle 3.2s ease-in-out infinite;
    }

    @keyframes star-twinkle {
      0%, 100% { opacity: 0.95; transform: scale(1); }
      50% { opacity: 0.28; transform: scale(0.7); }
    }

    /* Radial Floor Shadow (zero GPU blur filter) */
    #floor-shadow {
      position: absolute;
      width: calc(var(--card-w) * 1.18);
      height: 58px;
      border-radius: 50%;
      background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.42) 0%, rgba(0, 0, 0, 0.14) 50%, transparent 72%);
      transform: translate3d(0, calc(var(--card-h) * 0.58), 0) rotateX(75deg);
      pointer-events: none;
      transition: width 0.6s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.6s ease;
    }

    /* Outer camera rig controlled by JS transform */
    #camera-rig {
      position: relative;
      width: var(--card-w);
      height: var(--card-h);
      transform-style: preserve-3d;
      will-change: transform;
    }

    /* Dual-panel card assembly */
    #card-assembly {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transition: transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
      cursor: grab;
      touch-action: none;
    }

    #card-assembly.dragging {
      cursor: grabbing;
    }

    #card-assembly.is-open {
      transform: translate3d(calc(var(--card-w) * 0.5), 0, 0);
    }

    /* Right Panel (stays anchored on the right when opened) */
    .panel-right {
      position: absolute;
      inset: 0;
      transform-style: preserve-3d;
      transform: translate3d(0, 0, calc(var(--half-t) * -1));
    }

    /* Left Panel (hinges open cleanly from the left spine with zero clipping) */
    .panel-left {
      position: absolute;
      inset: 0;
      transform-origin: left center;
      transform-style: preserve-3d;
      transform: translate3d(0, 0, var(--half-t)) rotateY(0deg);
      transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
      z-index: 2;
    }

    #card-assembly.is-open .panel-left {
      transform: translate3d(0, 0, calc(var(--half-t) * -1)) rotateY(-176deg);
    }

    .card-face {
      position: absolute;
      inset: 0;
      border-radius: 6px 14px 14px 6px;
      backface-visibility: hidden;
      -webkit-backface-visibility: hidden;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .face-front {
      background: var(--cover-bg);
      transform: translate3d(0, 0, var(--half-t));
      border: 1.5px solid var(--foil-muted);
      box-shadow: 0 22px 46px rgba(0, 0, 0, 0.32);
    }

    .face-inside-left {
      background: var(--inside-bg);
      transform: rotateY(180deg) translate3d(0, 0, var(--half-t));
      border-radius: 14px 6px 6px 14px;
      color: var(--ink-dark);
      border: 1.5px solid var(--foil-muted);
      box-shadow: 0 18px 34px rgba(0, 0, 0, 0.22);
    }

    .face-inside-right {
      background: var(--inside-bg);
      transform: translate3d(0, 0, var(--half-t));
      color: var(--ink-dark);
      border: 1.5px solid var(--foil-muted);
      box-shadow: 0 18px 34px rgba(0, 0, 0, 0.22);
    }

    .face-back {
      background: var(--back-bg);
      transform: rotateY(180deg) translate3d(0, 0, var(--half-t));
      border-radius: 14px 6px 6px 14px;
      border: 1.5px solid var(--foil-muted);
      box-shadow: 0 22px 46px rgba(0, 0, 0, 0.32);
    }

    /* Solid 3D Gilt-Edge Slab Planes (2px cardstock thickness) */
    .slab-edge {
      position: absolute;
      pointer-events: none;
      backface-visibility: visible;
    }

    .edge-top {
      top: calc(var(--half-t) * -1);
      left: 3px;
      right: 10px;
      height: var(--card-t);
      background: var(--edge-top);
      transform: rotateX(90deg);
    }

    .edge-bottom {
      bottom: calc(var(--half-t) * -1);
      left: 3px;
      right: 10px;
      height: var(--card-t);
      background: var(--edge-bottom);
      transform: rotateX(-90deg);
    }

    .edge-right {
      top: 10px;
      bottom: 10px;
      right: calc(var(--half-t) * -1);
      width: var(--card-t);
      background: var(--edge-side);
      transform: rotateY(90deg);
    }

    .edge-spine {
      top: 3px;
      bottom: 3px;
      left: calc(var(--half-t) * -1);
      width: var(--card-t);
      background: var(--edge-spine);
      transform: rotateY(-90deg);
    }

    .crease-left {
      position: absolute;
      top: 0;
      bottom: 0;
      right: 0;
      width: 24px;
      background: linear-gradient(to left, rgba(0, 0, 0, 0.12), transparent);
      pointer-events: none;
    }

    .crease-right {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      width: 24px;
      background: linear-gradient(to right, rgba(0, 0, 0, 0.12), transparent);
      pointer-events: none;
    }

    .foil-text {
      background: var(--foil-grad);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .inner-frame {
      position: absolute;
      inset: 12px;
      border: 1px solid var(--foil-muted);
      border-radius: 4px 10px 10px 4px;
      pointer-events: none;
    }

    .inner-frame-left {
      position: absolute;
      inset: 12px;
      border: 1px solid var(--foil-muted);
      border-radius: 10px 4px 4px 10px;
      pointer-events: none;
      opacity: 0.7;
    }

    .inner-frame-right {
      position: absolute;
      inset: 12px;
      border: 1px solid var(--foil-muted);
      border-radius: 4px 10px 10px 4px;
      pointer-events: none;
      opacity: 0.7;
    }

    .ribbon-strip {
      position: absolute;
      top: 0;
      right: 26px;
      width: 14px;
      height: 54px;
      background: var(--ribbon-color);
      clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 82%, 0 100%);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
    }

    /* Smooth scrollable message container (up to 1000 words) */
    .message-scroll {
      overflow-y: auto;
      overscroll-behavior: contain;
      -webkit-overflow-scrolling: touch;
      touch-action: pan-y;
      user-select: text;
      scrollbar-width: thin;
      scrollbar-color: rgba(168, 128, 34, 0.55) transparent;
    }

    .message-scroll::-webkit-scrollbar {
      width: 4px;
    }

    .message-scroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .message-scroll::-webkit-scrollbar-thumb {
      background-color: rgba(168, 128, 34, 0.55);
      border-radius: 999px;
    }

    input[type="range"].zoom-slider {
      -webkit-appearance: none;
      appearance: none;
      height: 4px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.24);
      outline: none;
    }

    input[type="range"].zoom-slider::-webkit-slider-thumb {
      -webkit-appearance: none;
      appearance: none;
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: #e6c66a;
      border: 2px solid #0f1714;
      cursor: pointer;
    }

    input[type="range"].zoom-slider::-moz-range-thumb {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: #e6c66a;
      border: 2px solid #0f1714;
      cursor: pointer;
    }

    .ctrl-bar {
      background: var(--panel-bg);
      border: 1px solid rgba(212, 175, 55, 0.38);
      box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28);
    }

    /* Slide-over Customize Drawer (no backdrop-filter blur for 60fps) */
    #custom-drawer {
      position: fixed;
      top: 0;
      right: 0;
      bottom: 0;
      width: min(94vw, 410px);
      background: #101514;
      border-left: 1px solid rgba(212, 175, 55, 0.4);
      box-shadow: -12px 0 36px rgba(0, 0, 0, 0.45);
      z-index: 60;
      transform: translateX(100%);
      transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
      display: flex;
      flex-direction: column;
    }

    #custom-drawer.is-open {
      transform: translateX(0);
    }

    #drawer-scrim {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: 55;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.28s ease;
    }

    #drawer-scrim.is-open {
      opacity: 1;
      pointer-events: auto;
    }

    /* Gmail Sample Preview Modal */
    #email-modal {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.6);
      z-index: 80;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }

    #email-modal.is-open {
      display: flex;
    }

    input[type="color"].swatch-picker {
      -webkit-appearance: none;
      appearance: none;
      width: 34px;
      height: 28px;
      border: 1px solid rgba(255, 255, 255, 0.28);
      border-radius: 6px;
      padding: 0;
      background: transparent;
      cursor: pointer;
    }

    input[type="color"].swatch-picker::-webkit-color-swatch-wrapper {
      padding: 2px;
    }

    input[type="color"].swatch-picker::-webkit-color-swatch {
      border: none;
      border-radius: 4px;
    }

    /* Smooth Hide/Show UI Toggle */
    .ui-toggleable {
      transition: opacity 0.28s ease, transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    body.ui-hidden .ui-toggleable {
      opacity: 0;
      pointer-events: none !important;
      transform: translateY(-6px) scale(0.95);
    }

    body.ui-hidden footer .ui-toggleable {
      transform: translateY(10px) scale(0.95);
    }

    #btn-hide-ui {
      width: 34px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 999px;
      color: #fae8b8;
      cursor: pointer;
    }

    #btn-hide-ui .icon-closed {
      display: none;
    }

    body.ui-hidden #btn-hide-ui .icon-open {
      display: none;
    }

    body.ui-hidden #btn-hide-ui .icon-closed {
      display: block;
    }

    /* Lightweight 60fps Christmas Fairy Lights (Front & Back Covers Only) */
    .xmas-lights {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 54px;
      pointer-events: none;
      z-index: 12;
      overflow: hidden;
    }

    .bulb {
      transform-origin: center;
      animation: xmas-twinkle 2.2s ease-in-out infinite;
    }

    .bulb-d1 { animation-delay: 0s; }
    .bulb-d2 { animation-delay: 0.45s; }
    .bulb-d3 { animation-delay: 0.9s; }
    .bulb-d4 { animation-delay: 1.35s; }
    .bulb-d5 { animation-delay: 1.8s; }

    @keyframes xmas-twinkle {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.38; }
    }
  </style>
</head>
<body data-theme="pine">

  <!-- Night Sky Backdrop (Moon & Twinkling Stars) -->
  <div id="night-sky" aria-hidden="true">
    <svg class="night-moon" viewBox="0 0 100 100" fill="none">
      <path d="M68 12A40 40 0 1 0 88 72A32 32 0 1 1 68 12Z" fill="#fae8b8"/>
    </svg>
  </div>

  <!-- High-FPS Multi-Color Fireworks Canvas -->
  <canvas id="fx-canvas" aria-hidden="true"></canvas>

  <!-- Compact Top Bar -->
  <header class="fixed top-0 left-0 right-0 z-30 flex flex-wrap items-center justify-between gap-2 px-3 sm:px-6 py-3 pointer-events-none">
    <div class="pointer-events-auto">
      <h1 class="font-display text-sm sm:text-base font-bold tracking-[0.14em]" style="color: var(--header-ink);">
        HOLIDAY 2027 &bull; 3D CARD
      </h1>
      <p class="text-[10px] sm:text-xs font-medium" style="color: var(--header-sub);">
        Drag 360&deg; &bull; Tap card to open &bull; Scroll inside message
      </p>
    </div>

    <div class="pointer-events-auto flex flex-wrap items-center gap-1.5 sm:gap-2">
<?php if (!$card): ?>
      <button type="button" id="btn-open-custom" class="ui-toggleable ctrl-bar px-3 py-1.5 rounded-full text-[11px] font-semibold text-[#fae8b8] hover:bg-white/15 active:scale-95 transition">
        Customize Card
      </button>
<?php endif; ?>
      <button type="button" id="btn-fireworks" class="ui-toggleable ctrl-bar px-3 py-1.5 rounded-full text-[11px] font-medium text-white hover:bg-white/15 active:scale-95 transition">
        Fireworks
      </button>
      <button type="button" id="btn-spin" class="ui-toggleable ctrl-bar px-3 py-1.5 rounded-full text-[11px] font-medium text-white hover:bg-white/15 active:scale-95 transition">
        Auto-Spin
      </button>
      <button type="button" id="btn-hide-ui" class="ctrl-bar hover:bg-white/15 active:scale-95 transition" title="Hide Controls" aria-label="Hide Controls" aria-pressed="false">
        <!-- Unique Diamond-Frame Sparkle Eye (Visible UI state) -->
        <svg class="icon-open" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 2.5L21.5 12L12 21.5L2.5 12L12 2.5Z" stroke="#d4af37" stroke-width="1.2" stroke-opacity="0.7"/>
          <path d="M6.2 12C7.8 9.4 9.8 8.2 12 8.2C14.2 8.2 16.2 9.4 17.8 12C16.2 14.6 14.2 15.8 12 15.8C9.8 15.8 7.8 14.6 6.2 12Z" stroke="#fae8b8" stroke-width="1.5"/>
          <circle cx="12" cy="12" r="2.1" fill="#fae8b8"/>
        </svg>
        <!-- Unique Diamond-Frame Closed Eye (Hidden UI state) -->
        <svg class="icon-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 2.5L21.5 12L12 21.5L2.5 12L12 2.5Z" stroke="#d4af37" stroke-width="1.2" stroke-opacity="0.85"/>
          <path d="M6.5 11.5C8.1 13.7 10 14.8 12 14.8C14 14.8 15.9 13.7 17.5 11.5" stroke="#fae8b8" stroke-width="1.5" stroke-linecap="round"/>
          <path d="M5.5 5.5L18.5 18.5" stroke="#fae8b8" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </button>
    </div>
  </header>

  <!-- 3D Card Stage -->
  <main id="stage" aria-label="Interactive 3D Christmas and New Year 2027 Gift Card">
    <div id="floor-shadow" aria-hidden="true"></div>

    <div id="camera-rig">
      <div id="card-assembly">

        <!-- RIGHT PANEL (Fixed base showing the voucher pass inside right) -->
        <div class="panel-right">
          <div class="slab-edge edge-top"></div>
          <div class="slab-edge edge-bottom"></div>
          <div class="slab-edge edge-right"></div>
          <div class="slab-edge edge-spine"></div>

          <!-- INSIDE RIGHT (Celebration Crest — Click to go Next) -->
          <div id="inside-right-face" class="card-face face-inside-right p-5 sm:p-6 text-center cursor-pointer" title="Tap to view next angle">
            <div class="inner-frame-right"></div>
            <div class="crease-right"></div>

            <div class="pt-3 relative z-10">
              <span class="font-display text-[10px] tracking-[0.24em] uppercase font-semibold" style="color: var(--accent-hex);">
                Holiday Blessing
              </span>
              <h3 class="font-display text-base sm:text-lg font-bold mt-1.5 tracking-[0.06em]" style="color: var(--ink-dark);">
                Cheers to a<br/>Bright 2027
              </h3>
            </div>

            <div class="my-auto relative z-10 flex flex-col items-center justify-center px-2">
              <svg width="88" height="88" viewBox="0 0 88 88" fill="none" aria-hidden="true">
                <circle cx="44" cy="44" r="36" stroke="#d4af37" stroke-width="1" stroke-opacity="0.7"/>
                <circle cx="44" cy="44" r="29" stroke="#d4af37" stroke-width="0.7" stroke-dasharray="3 4"/>
                <path d="M44 18L48.5 36.5L67 41L48.5 45.5L44 64L39.5 45.5L21 41L39.5 36.5L44 18Z" fill="#d4af37"/>
                <circle cx="44" cy="41" r="4.5" fill="#fff8e1"/>
              </svg>
              <p class="font-serif-body text-sm sm:text-[15px] mt-4 font-medium leading-relaxed" style="color: var(--ink-soft);">
                May your days be filled with peace, love, and unforgettable moments throughout the New Year.
              </p>
            </div>

            <div class="pb-1 text-[9px] tracking-[0.2em] uppercase opacity-70 relative z-10" style="color: var(--ink-soft);">
              Tap right page for Next &rarr;
            </div>
          </div>

          <!-- BACK COVER (Moved to Right Panel so it is ALWAYS visible when rotated!) -->
          <div class="card-face face-back p-6 text-center items-center justify-center">
            <div class="inner-frame"></div>

            <!-- Festive Twinkling Christmas Lights (Back) -->
            <svg class="xmas-lights" viewBox="0 0 310 54" fill="none" preserveAspectRatio="none" aria-hidden="true">
              <path d="M0 12 Q 52 28, 104 16 T 208 22 T 310 10" stroke="#2d3b34" stroke-width="1.6"/>
              <path d="M0 12 Q 52 28, 104 16 T 208 22 T 310 10" stroke="#d4af37" stroke-width="0.6" stroke-opacity="0.65"/>
              <g class="bulb bulb-d3">
                <circle cx="30" cy="18" r="7" fill="#ef4444" fill-opacity="0.28"/>
                <circle cx="30" cy="18" r="3.2" fill="#fca5a5"/>
              </g>
              <g class="bulb bulb-d1">
                <circle cx="66" cy="21" r="7" fill="#fef3c7" fill-opacity="0.32"/>
                <circle cx="66" cy="21" r="3.2" fill="#ffffff"/>
              </g>
              <g class="bulb bulb-d5">
                <circle cx="102" cy="16" r="7" fill="#fbbf24" fill-opacity="0.28"/>
                <circle cx="102" cy="16" r="3.2" fill="#fde68a"/>
              </g>
              <g class="bulb bulb-d2">
                <circle cx="138" cy="15" r="7" fill="#10b981" fill-opacity="0.28"/>
                <circle cx="138" cy="15" r="3.2" fill="#6ee7b7"/>
              </g>
              <g class="bulb bulb-d4">
                <circle cx="176" cy="19" r="7" fill="#ef4444" fill-opacity="0.28"/>
                <circle cx="176" cy="19" r="3.2" fill="#fca5a5"/>
              </g>
              <g class="bulb bulb-d1">
                <circle cx="212" cy="21" r="7" fill="#fbbf24" fill-opacity="0.28"/>
                <circle cx="212" cy="21" r="3.2" fill="#fde68a"/>
              </g>
              <g class="bulb bulb-d3">
                <circle cx="248" cy="17" r="7" fill="#fef3c7" fill-opacity="0.32"/>
                <circle cx="248" cy="17" r="3.2" fill="#ffffff"/>
              </g>
              <g class="bulb bulb-d5">
                <circle cx="282" cy="13" r="7" fill="#10b981" fill-opacity="0.28"/>
                <circle cx="282" cy="13" r="3.2" fill="#6ee7b7"/>
              </g>
            </svg>

            <div class="flex flex-col items-center justify-center gap-3 my-auto">
              <svg width="56" height="56" viewBox="0 0 56 56" fill="none" aria-hidden="true">
                <circle cx="28" cy="28" r="24" stroke="#d4af37" stroke-width="1.2" stroke-opacity="0.7"/>
                <circle cx="28" cy="28" r="19" stroke="#d4af37" stroke-width="0.8" stroke-dasharray="2 3"/>
                <path d="M28 13L30.8 24.2L42 27L30.8 29.8L28 41L25.2 29.8L14 27L25.2 24.2L28 13Z" fill="#e6c66a"/>
              </svg>
              <span class="font-display foil-text text-xs tracking-[0.26em] uppercase font-semibold">
                Season&rsquo;s Greetings
              </span>
              <span class="text-[10px] tracking-[0.28em] text-[#fae8b8]/70">
                HOLIDAY EDITION &bull; 2027
              </span>
            </div>
          </div>
        </div>

        <!-- LEFT / FRONT HINGED PANEL -->
        <div class="panel-left">
          <div class="slab-edge edge-top"></div>
          <div class="slab-edge edge-bottom"></div>
          <div class="slab-edge edge-right"></div>
          <div class="slab-edge edge-spine"></div>

          <!-- FRONT COVER -->
          <div class="card-face face-front p-5 sm:p-6 text-center">
            <div class="inner-frame"></div>
            <div class="ribbon-strip"></div>

            <!-- Festive Twinkling Christmas Lights (Front) -->
            <svg class="xmas-lights" viewBox="0 0 310 54" fill="none" preserveAspectRatio="none" aria-hidden="true">
              <path d="M0 10 Q 52 34, 104 16 T 208 20 T 310 12" stroke="#2d3b34" stroke-width="1.6"/>
              <path d="M0 10 Q 52 34, 104 16 T 208 20 T 310 12" stroke="#d4af37" stroke-width="0.6" stroke-opacity="0.65"/>
              <g class="bulb bulb-d1">
                <circle cx="26" cy="19" r="7" fill="#fbbf24" fill-opacity="0.28"/>
                <circle cx="26" cy="19" r="3.2" fill="#fde68a"/>
              </g>
              <g class="bulb bulb-d2">
                <circle cx="58" cy="24" r="7" fill="#ef4444" fill-opacity="0.28"/>
                <circle cx="58" cy="24" r="3.2" fill="#fca5a5"/>
              </g>
              <g class="bulb bulb-d3">
                <circle cx="92" cy="18" r="7" fill="#10b981" fill-opacity="0.28"/>
                <circle cx="92" cy="18" r="3.2" fill="#6ee7b7"/>
              </g>
              <g class="bulb bulb-d4">
                <circle cx="128" cy="14" r="7" fill="#fef3c7" fill-opacity="0.32"/>
                <circle cx="128" cy="14" r="3.2" fill="#ffffff"/>
              </g>
              <g class="bulb bulb-d5">
                <circle cx="164" cy="18" r="7" fill="#fbbf24" fill-opacity="0.28"/>
                <circle cx="164" cy="18" r="3.2" fill="#fde68a"/>
              </g>
              <g class="bulb bulb-d2">
                <circle cx="200" cy="20" r="7" fill="#ef4444" fill-opacity="0.28"/>
                <circle cx="200" cy="20" r="3.2" fill="#fca5a5"/>
              </g>
              <g class="bulb bulb-d4">
                <circle cx="236" cy="16" r="7" fill="#10b981" fill-opacity="0.28"/>
                <circle cx="236" cy="16" r="3.2" fill="#6ee7b7"/>
              </g>
              <g class="bulb bulb-d1">
                <circle cx="272" cy="13" r="7" fill="#fef3c7" fill-opacity="0.32"/>
                <circle cx="272" cy="13" r="3.2" fill="#ffffff"/>
              </g>
            </svg>

            <div class="pt-9 relative z-10 flex flex-col items-center">
              <span id="card-cover-subtitle" class="font-display text-[9px] tracking-[0.26em] uppercase text-[#fae8b8]/90">
                Season&rsquo;s Greetings
              </span>
              <h2 id="card-cover-title" class="font-display foil-text text-lg sm:text-xl font-bold mt-2 leading-snug tracking-[0.06em]">
                MERRY CHRISTMAS &amp; HAPPY NEW YEAR
              </h2>
            </div>

            <div class="my-auto flex flex-col items-center justify-center relative z-10">
              <svg width="82" height="82" viewBox="0 0 82 82" fill="none" aria-hidden="true">
                <circle cx="41" cy="41" r="35" stroke="#d4af37" stroke-width="1" stroke-opacity="0.65"/>
                <circle cx="41" cy="41" r="28" stroke="#d4af37" stroke-width="0.7" stroke-dasharray="3 4"/>
                <path d="M41 16L45 34L63 38L45 42L41 60L37 42L19 38L37 34L41 16Z" fill="#fae8b8"/>
                <circle cx="41" cy="38" r="4.5" fill="#d4af37"/>
              </svg>
              <span class="font-display text-xs tracking-[0.34em] text-[#fae8b8] font-semibold mt-2">
                2 0 2 7
              </span>
            </div>

            <div class="pb-1 relative z-10 flex flex-col items-center gap-1">
              <span id="card-cover-to" class="font-serif-body italic text-sm text-[#fae8b8]/95">
                For Someone Special
              </span>
              <span class="text-[9px] tracking-[0.22em] uppercase text-[#fae8b8]/60">
                Tap to Open
              </span>
            </div>
          </div>

          <!-- INSIDE LEFT (Scrollable 1000-word Message + Optional Attached Photo) -->
          <div class="card-face face-inside-left p-5 sm:p-6 text-left">
            <div class="inner-frame-left"></div>
            <div class="crease-left"></div>

            <div class="pt-1 pb-2 border-b border-black/10 relative z-10">
              <span id="card-left-heading" class="font-display text-xs sm:text-sm font-bold tracking-[0.12em] uppercase" style="color: var(--accent-hex);">
                Warmest Wishes
              </span>
              <p class="font-serif-body text-sm font-semibold mt-0.5" style="color: var(--ink-dark);">
                Dear <span id="card-recipient-inline">Someone Special</span>,
              </p>
            </div>

            <!-- Attached Photo Frame (hidden until user uploads an image) -->
            <div id="card-photo-wrap" class="hidden relative z-10 mt-2 rounded-lg overflow-hidden border border-[#d4af37]/50 shadow-sm shrink-0">
              <img id="card-photo-img" src="" alt="Attached holiday photo" class="w-full h-28 object-cover block" />
            </div>

            <div id="card-message-scroll" class="message-scroll flex-1 my-2.5 pr-1.5 relative z-10">
              <p id="card-message-body" class="font-serif-body text-[14px] sm:text-[15px] leading-relaxed whitespace-pre-line font-medium" style="color: var(--ink-dark);"></p>
            </div>

            <div class="pt-2 border-t border-black/10 relative z-10 flex items-center justify-between">
              <div>
                <span class="block text-[9px] uppercase tracking-[0.18em] opacity-70" style="color: var(--ink-soft);">With love,</span>
                <span id="card-sender-inline" class="font-serif-body italic text-sm font-bold" style="color: var(--ink-dark);">Your Secret Santa</span>
              </div>
              <span class="text-[9px] uppercase tracking-[0.14em] opacity-55" style="color: var(--ink-soft);">Scroll &uarr;&darr;</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- Floating Bottom Controls: Prev/Next Camera Focus + Dedicated Zoom Bar -->
  <footer class="fixed bottom-3 left-0 right-0 z-30 flex flex-col items-center gap-2 px-3 pointer-events-none">
    <!-- Row 1: Prev / Next Focus Navigation -->
    <div class="ui-toggleable ctrl-bar pointer-events-auto flex items-center gap-1 sm:gap-1.5 rounded-full px-2.5 py-1.5 text-white text-[11px] font-medium">
      <button type="button" id="btn-prev" class="px-2.5 py-1 rounded-full hover:bg-white/15 active:scale-95 transition" title="Previous View">&larr; Prev</button>
      <span id="view-label" class="px-2 py-0.5 text-[10px] tracking-[0.16em] uppercase text-[#fae8b8] font-semibold min-w-[82px] text-center">Front</span>
      <button type="button" id="btn-next" class="px-2.5 py-1 rounded-full hover:bg-white/15 active:scale-95 transition" title="Next View">Next &rarr;</button>
      <span class="w-px h-4 bg-white/20 mx-0.5"></span>
      <button type="button" id="btn-toggle-open" class="px-2.5 py-1 rounded-full bg-[#d4af37]/25 text-[#fae8b8] hover:bg-[#d4af37]/40 active:scale-95 transition">Open</button>
    </div>

    <!-- Left / Right scroll: lumalabas lang kapag lampas sa screen ang nakabukas na card -->
    <div id="pan-bar" class="hidden ui-toggleable ctrl-bar pointer-events-auto items-center gap-2 rounded-full px-3 py-2 text-[#fae8b8] text-sm w-[min(92vw,360px)]">
      <span aria-hidden="true">&larr;</span>
      <input type="range" id="pan-slider" class="zoom-slider flex-1" min="0" max="0" step="1" value="0" aria-label="Scroll card left or right" />
      <span aria-hidden="true">&rarr;</span>
    </div>

    <!-- Row 2: Dedicated Zoom Control Bar (50% - 220%) -->
    <div class="ui-toggleable ctrl-bar pointer-events-auto flex items-center gap-2 rounded-full px-3 py-1.5 text-white text-[11px]">
      <button type="button" id="btn-zoom-out" class="w-6 h-6 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 font-bold text-sm leading-none active:scale-95" aria-label="Zoom out">&minus;</button>
      <input type="range" id="zoom-slider" class="zoom-slider w-28 sm:w-44" min="50" max="220" step="1" value="100" aria-label="Zoom level" />
      <span id="zoom-readout" class="min-w-[38px] text-center text-[10px] font-semibold text-[#fae8b8]">100%</span>
      <button type="button" id="btn-zoom-in" class="w-6 h-6 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 font-bold text-sm leading-none active:scale-95" aria-label="Zoom in">+</button>
      <button type="button" id="btn-zoom-reset" class="ml-0.5 px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-white/20 text-[10px] uppercase tracking-wider active:scale-95">Reset</button>
    </div>
  </footer>

<?php if (!$card): ?>
  <!-- Scrim & Slide-Over Customize Drawer -->
  <div id="drawer-scrim"></div>
  <aside id="custom-drawer" aria-label="Customize Gift Card">
    <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/10 shrink-0">
      <div>
        <h2 class="font-display text-sm tracking-[0.16em] text-[#fae8b8] font-bold">CUSTOMIZE CARD</h2>
        <p class="text-[11px] text-white/60">Live preview updates on the 3D card</p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" id="btn-load-sample" class="px-2.5 py-1 rounded-full bg-white/10 hover:bg-white/20 text-[11px] text-[#fae8b8] font-medium transition">Load Sample</button>
        <button type="button" id="btn-close-custom" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white text-lg leading-none" aria-label="Close customize drawer">&times;</button>
      </div>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-5 text-white text-xs">
      <!-- SECTION 1: Theme & Custom Colors -->
      <section class="space-y-3">
        <h3 class="text-[10px] uppercase tracking-[0.2em] text-[#d4af37] font-semibold">1. Theme &amp; Custom Colors</h3>
        <div class="grid grid-cols-3 gap-2">
          <button type="button" data-set-theme="pine" class="px-2 py-2 rounded-lg border border-white/20 bg-[#0b241c] text-[10px] font-medium hover:border-[#d4af37]">Midnight Pine</button>
          <button type="button" data-set-theme="crimson" class="px-2 py-2 rounded-lg border border-white/20 bg-[#3c0d16] text-[10px] font-medium hover:border-[#d4af37]">Crimson Velvet</button>
          <button type="button" data-set-theme="obsidian" class="px-2 py-2 rounded-lg border border-white/20 bg-[#121318] text-[10px] font-medium hover:border-[#d4af37]">Obsidian Eve</button>
        </div>

        <div class="grid grid-cols-2 gap-3 bg-white/5 p-3 rounded-xl border border-white/10">
          <label class="flex items-center justify-between gap-2">
            <span class="text-white/80">Card Base</span>
            <input type="color" id="pick-card-base" class="swatch-picker" value="#0b241c" />
          </label>
          <label class="flex items-center justify-between gap-2">
            <span class="text-white/80">Foil / Accent</span>
            <input type="color" id="pick-foil" class="swatch-picker" value="#d4af37" />
          </label>
          <label class="flex items-center justify-between gap-2">
            <span class="text-white/80">Card Text</span>
            <input type="color" id="pick-text" class="swatch-picker" value="#16241e" />
          </label>
          <label class="flex items-center justify-between gap-2">
            <span class="text-white/80">Studio Bg</span>
            <input type="color" id="pick-studio" class="swatch-picker" value="#e7dfd0" />
          </label>
        </div>
      </section>

      <!-- SECTION 2: Content Customization (1000-word max) -->
      <section class="space-y-3 border-t border-white/10 pt-4">
        <h3 class="text-[10px] uppercase tracking-[0.2em] text-[#d4af37] font-semibold">2. Card Content</h3>

        <label class="block space-y-1">
          <span class="text-white/75">Front Cover Title</span>
          <input type="text" id="in-cover-title" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-[#d4af37]" value="MERRY CHRISTMAS &amp; HAPPY NEW YEAR" />
        </label>

        <label class="block space-y-1">
          <span class="text-white/75">Front Cover Subtitle</span>
          <input type="text" id="in-cover-subtitle" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-[#d4af37]" value="Season's Greetings" />
        </label>

        <div class="grid grid-cols-2 gap-2.5">
          <label class="block space-y-1">
            <span class="text-white/75">To (Recipient)</span>
            <input type="text" id="in-recipient" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-[#d4af37]" value="Someone Special" />
          </label>
          <label class="block space-y-1">
            <span class="text-white/75">From (Sender)</span>
            <input type="text" id="in-sender" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-[#d4af37]" value="Your Secret Santa" />
          </label>
        </div>

        <label class="block space-y-1">
          <span class="text-white/75">Left Page Heading</span>
          <input type="text" id="in-left-heading" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-[#d4af37]" value="Warmest Wishes" />
        </label>

        <label class="block space-y-1">
          <div class="flex items-center justify-between">
            <span class="text-white/75">Main Card Message</span>
            <span id="word-counter" class="text-[11px] font-semibold text-[#fae8b8]">0 / 1000 words</span>
          </div>
          <textarea id="in-message" rows="6" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white leading-relaxed focus:outline-none focus:border-[#d4af37] resize-y" placeholder="Write your Christmas &amp; New Year 2027 message (up to 1000 words)..."></textarea>
        </label>

        <!-- Attach Image Control (Displays on the back of the Front Page when open) -->
        <div class="space-y-2 pt-1">
          <div class="flex items-center justify-between">
            <span class="text-white/75">Attach Photo (Inside Left)</span>
            <button type="button" id="btn-remove-photo" class="hidden text-[10px] text-red-300 hover:text-red-200 underline">Remove</button>
          </div>
          <label class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg bg-white/10 border border-dashed border-[#d4af37]/50 hover:bg-white/15 cursor-pointer transition">
            <span class="text-[11px] text-[#fae8b8] font-medium">+ Choose Image</span>
            <input type="file" id="in-photo" accept="image/*" class="hidden" />
          </label>
          <p id="photo-status" class="text-[10px] text-white/50">No photo attached yet.</p>
        </div>
      </section>

      <!-- SECTION 3: Send via Gmail / Email -->
      <section class="space-y-3 border-t border-white/10 pt-4 pb-6">
        <h3 class="text-[10px] uppercase tracking-[0.2em] text-emerald-400 font-semibold">3. Send via Gmail / Email</h3>

        <label class="block space-y-1">
          <span class="text-white/75">Recipient Gmail / Email Address</span>
          <input type="email" id="in-email-to" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-emerald-400" placeholder="friend@gmail.com" />
        </label>

        <label class="block space-y-1">
          <span class="text-white/75">Email Subject</span>
          <input type="text" id="in-email-subject" class="w-full rounded-lg bg-white/10 border border-white/15 px-3 py-2 text-white focus:outline-none focus:border-emerald-400" value="You received a 3D Christmas &amp; New Year 2027 Gift Card!" />
        </label>

        <p id="email-feedback" class="hidden text-[11px] px-3 py-2 rounded-lg bg-white/10 text-[#fae8b8]"></p>

        <div class="grid grid-cols-1 gap-2 pt-1">
          <button type="button" id="btn-send" class="w-full py-3 rounded-xl bg-[#d4af37] hover:bg-[#e6c66a] text-[#0b241c] font-bold text-sm tracking-wide transition active:scale-[0.98] disabled:opacity-60">
            Send Card via Email
          </button>
          <button type="button" id="btn-mailto" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs tracking-wide transition active:scale-[0.98]">
            Open in Mail App
          </button>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" id="btn-copy-email" class="py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-medium text-[11px] transition active:scale-[0.98]">
              Copy Formatted Email
            </button>
            <button type="button" id="btn-preview-gmail" class="py-2 rounded-xl bg-[#d4af37]/25 hover:bg-[#d4af37]/40 text-[#fae8b8] font-medium text-[11px] transition active:scale-[0.98]">
              Preview Gmail Inbox
            </button>
          </div>
        </div>
      </section>
    </div>
  </aside>

  <!-- Realistic Gmail Inbox Sample Preview Modal -->
  <div id="email-modal" role="dialog" aria-modal="true" aria-label="Gmail Sample Preview">
    <div class="w-full max-w-lg rounded-2xl bg-white text-slate-900 shadow-2xl overflow-hidden flex flex-col max-h-[88vh]">
      <div class="flex items-center justify-between px-4 py-3 bg-slate-100 border-b border-slate-200">
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-full bg-red-400"></span>
          <span class="w-3 h-3 rounded-full bg-amber-400"></span>
          <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
          <span class="ml-2 text-xs font-semibold text-slate-600">Gmail Preview &mdash; Receiver Inbox</span>
        </div>
        <button type="button" id="btn-close-modal" class="w-7 h-7 rounded-full hover:bg-slate-200 text-slate-600 font-bold text-base leading-none">&times;</button>
      </div>

      <div class="px-5 py-4 border-b border-slate-200 space-y-1.5 text-xs">
        <h3 id="prev-subject" class="text-base font-bold text-slate-900"></h3>
        <p class="text-slate-600"><span class="font-semibold text-slate-800">From:</span> <span id="prev-from"></span></p>
        <p class="text-slate-600"><span class="font-semibold text-slate-800">To:</span> <span id="prev-to"></span></p>
      </div>

      <div class="p-5 overflow-y-auto space-y-4 bg-slate-50">
        <div class="rounded-xl p-5 text-center border" style="background: var(--cover-bg); border-color: var(--accent-hex);">
          <p id="prev-card-sub" class="text-[10px] tracking-[0.24em] uppercase text-[#fae8b8]/90"></p>
          <p id="prev-card-title" class="font-display text-lg font-bold foil-text mt-1"></p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm space-y-3">
          <p class="text-sm font-semibold text-slate-800">Dear <span id="prev-recipient"></span>,</p>
          <p class="text-sm text-slate-700"><strong id="prev-sender"></strong> sent you a 3D holiday card.</p>
          <p class="text-center pt-1"><span class="inline-block px-6 py-2.5 rounded-full text-[#0b241c] text-sm font-bold" style="background: var(--accent-hex);">View My Card</span></p>
        </div>
      </div>

      <div class="px-4 py-3 bg-white border-t border-slate-200 flex justify-end gap-2">
        <button type="button" id="btn-modal-copy" class="px-4 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-800">Copy Formatted Email</button>
        <button type="button" id="btn-modal-close" class="px-4 py-1.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white">Done</button>
      </div>
    </div>
  </div>

<?php endif; ?>
  <script>
    (function () {
      'use strict';

      // null sa customizer; sa view.php ay ang card na galing sa JSON.
      const CARD = <?= json_encode($card, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      let customColors = false;
      let photoData = '';
      const MAX_WORDS = 1000;
      const MIN_ZOOM = 0.5;
      const MAX_ZOOM = 2.2;
      const SAMPLE_MESSAGE =
        'As we celebrate the warmth of Christmas and step into the promise of 2027, I wanted to send you a heartfelt note filled with gratitude.\n\n' +
        'Thank you for bringing so much kindness, laughter, and encouragement into this past year. Every shared moment, conversation, and small victory has been brighter because of you.\n\n' +
        'May your holidays glow with peace, cozy gatherings, and unforgettable memories with the people you love most. And as the New Year begins, may 2027 open doors to good health, exciting adventures, and abundant blessings in everything you pursue.\n\n' +
        'Here is a special holiday gift pass to treat yourself to something wonderful this season. Cheers to a joyful Christmas and an extraordinary New Year ahead!';

      const VIEWS = [
        { name: 'Front',      open: false, rotX: -6, rotY: -14, panX: 0,    panY: -8, zoom: 1.0 },
        { name: 'Left Page',  open: true,  rotX: -2, rotY: 8,   panX: 140,  panY: -8, zoom: 1.18 },
        { name: 'Right Page', open: true,  rotX: -2, rotY: -8,  panX: -140, panY: -8, zoom: 1.18 },
        { name: 'Spread',     open: true,  rotX: -6, rotY: 0,   panX: 0,    panY: -8, zoom: 0.78 }
      ];

      function getPanScale() {
        return Math.min(1, window.innerWidth / 640);
      }

      /* DOM references */
      const stage = document.getElementById('stage');
      const cameraRig = document.getElementById('camera-rig');
      const cardAssembly = document.getElementById('card-assembly');
      const floorShadow = document.getElementById('floor-shadow');
      const viewLabel = document.getElementById('view-label');
      const btnPrev = document.getElementById('btn-prev');
      const btnNext = document.getElementById('btn-next');
      const btnToggleOpen = document.getElementById('btn-toggle-open');
      const btnSpin = document.getElementById('btn-spin');
      const btnFireworks = document.getElementById('btn-fireworks');
      const btnHideUI = document.getElementById('btn-hide-ui');
      const zoomSlider = document.getElementById('zoom-slider');
      const zoomReadout = document.getElementById('zoom-readout');
      const btnZoomOut = document.getElementById('btn-zoom-out');
      const btnZoomIn = document.getElementById('btn-zoom-in');
      const btnZoomReset = document.getElementById('btn-zoom-reset');
      const themeBtns = document.querySelectorAll('[data-set-theme]');
      const nightSky = document.getElementById('night-sky');
      const insideRightFace = document.getElementById('inside-right-face');

      const customDrawer = document.getElementById('custom-drawer');
      const drawerScrim = document.getElementById('drawer-scrim');
      const btnOpenCustom = document.getElementById('btn-open-custom');
      const btnCloseCustom = document.getElementById('btn-close-custom');
      const btnLoadSample = document.getElementById('btn-load-sample');

      const pickCardBase = document.getElementById('pick-card-base');
      const pickFoil = document.getElementById('pick-foil');
      const pickText = document.getElementById('pick-text');
      const pickStudio = document.getElementById('pick-studio');

      const inCoverTitle = document.getElementById('in-cover-title');
      const inCoverSubtitle = document.getElementById('in-cover-subtitle');
      const inRecipient = document.getElementById('in-recipient');
      const inSender = document.getElementById('in-sender');
      const inLeftHeading = document.getElementById('in-left-heading');
      const inMessage = document.getElementById('in-message');
      const wordCounter = document.getElementById('word-counter');

      const cardCoverTitle = document.getElementById('card-cover-title');
      const cardCoverSubtitle = document.getElementById('card-cover-subtitle');
      const cardCoverTo = document.getElementById('card-cover-to');
      const cardLeftHeading = document.getElementById('card-left-heading');
      const cardRecipientInline = document.getElementById('card-recipient-inline');
      const cardSenderInline = document.getElementById('card-sender-inline');
      const cardMessageBody = document.getElementById('card-message-body');
      const cardMessageScroll = document.getElementById('card-message-scroll');

      const inPhoto = document.getElementById('in-photo');
      const btnRemovePhoto = document.getElementById('btn-remove-photo');
      const photoStatus = document.getElementById('photo-status');
      const cardPhotoWrap = document.getElementById('card-photo-wrap');
      const cardPhotoImg = document.getElementById('card-photo-img');

      const inEmailTo = document.getElementById('in-email-to');
      const inEmailSubject = document.getElementById('in-email-subject');
      const emailFeedback = document.getElementById('email-feedback');
      const btnMailto = document.getElementById('btn-mailto');
      const btnSend = document.getElementById('btn-send');
      const btnCopyEmail = document.getElementById('btn-copy-email');
      const btnPreviewGmail = document.getElementById('btn-preview-gmail');

      const emailModal = document.getElementById('email-modal');
      const btnCloseModal = document.getElementById('btn-close-modal');
      const btnModalClose = document.getElementById('btn-modal-close');
      const btnModalCopy = document.getElementById('btn-modal-copy');

      const state = {
        rotX: -6,
        rotY: -14,
        velX: 0,
        velY: 0,
        panX: 0,
        panY: -8,
        targetRotX: null,
        targetRotY: null,
        targetPanX: null,
        targetPanY: null,
        zoom: 1,
        targetZoom: 1,
        isOpen: false,
        autoSpin: false,
        dragging: false,
        dragMoved: false,
        lastX: 0,
        lastY: 0,
        viewIndex: 0,
        rafId: null
      };

      const panBar = document.getElementById('pan-bar');
      const panSlider = document.getElementById('pan-slider');

      function isNarrow() {
        return window.innerWidth < 640;
      }

      function updatePanUI() {
        const limit = state.isOpen
          ? Math.round((cardAssembly.offsetWidth * 2 * state.targetZoom - window.innerWidth) / 2 + 12)
          : 0;
        const show = limit > 14;
        panBar.classList.toggle('hidden', !show);
        panBar.classList.toggle('flex', show);
        if (!show) return;
        panSlider.min = String(-limit);
        panSlider.max = String(limit);
        panSlider.value = String(Math.round(-state.panX));
      }

      function applyTransform() {
        updatePanUI();
        cameraRig.style.transform =
          'translate3d(' + state.panX.toFixed(2) + 'px, ' + state.panY.toFixed(2) + 'px, 0) ' +
          'scale(' + state.zoom.toFixed(3) + ') ' +
          'rotateX(' + state.rotX.toFixed(2) + 'deg) ' +
          'rotateY(' + state.rotY.toFixed(2) + 'deg)';
      }

      function updateZoomUI() {
        const pct = Math.round(state.targetZoom * 100);
        zoomSlider.value = String(pct);
        zoomReadout.textContent = pct + '%';
      }

      function setZoom(nextZoom) {
        state.targetZoom = Math.max(MIN_ZOOM, Math.min(MAX_ZOOM, nextZoom));
        updateZoomUI();
        scheduleLoop();
      }

      function setOpen(open, triggerFX) {
        if (state.isOpen === open) return;
        state.isOpen = open;
        cardAssembly.classList.toggle('is-open', open);
        btnToggleOpen.textContent = open ? 'Close' : 'Open';
        floorShadow.style.width = open ? 'calc(var(--card-w) * 1.95)' : 'calc(var(--card-w) * 1.18)';
        if (open && triggerFX) {
          launchFireworksShow(3);
        }
      }

      function focusView(index) {
        const len = VIEWS.length;
        state.viewIndex = (index + len) % len;
        const v = VIEWS[state.viewIndex];
        const scale = getPanScale();

        state.autoSpin = false;
        btnSpin.classList.remove('bg-white/25', 'text-[#fae8b8]');

        setOpen(v.open, true);
        viewLabel.textContent = v.name;

        state.velX = 0;
        state.velY = 0;
        state.targetRotX = v.rotX;
        state.targetRotY = v.rotY;
        state.targetPanX = v.panX * scale;
        state.targetPanY = v.panY;
        state.targetZoom = v.zoom;

        /* Mobile: isakto sa lapad ng screen at tuwid ang harap para mabasa */
        if (v.open && isNarrow()) {
          const w = cardAssembly.offsetWidth;
          const side = v.name === 'Left Page' ? 1 : (v.name === 'Right Page' ? -1 : 0);
          const fit = (window.innerWidth - 20) / (w * (side ? 1.04 : 2.04));
          state.targetZoom = Math.max(MIN_ZOOM, Math.min(v.zoom, fit));
          state.targetPanX = side * w * 0.5 * state.targetZoom;
          state.targetRotX = 0;
          state.targetRotY = 0;
        }
        updateZoomUI();
        scheduleLoop();
      }

      /* Word counting & strict 1000-word enforcement */
      function countWords(text) {
        const trimmed = text.trim();
        return trimmed ? trimmed.split(/\s+/).length : 0;
      }

      function enforceMaxWords(text) {
        const trimmed = text.trim();
        if (!trimmed) return '';
        const words = trimmed.split(/\s+/);
        return words.length <= MAX_WORDS ? text : words.slice(0, MAX_WORDS).join(' ');
      }

      function renderCard(d) {
        const recipient = d.recipient || 'Friend';
        cardCoverTitle.textContent = d.coverTitle || 'MERRY CHRISTMAS & HAPPY NEW YEAR';
        cardCoverSubtitle.textContent = d.coverSubtitle || "Season's Greetings";
        cardCoverTo.textContent = 'For ' + recipient;
        cardRecipientInline.textContent = recipient;
        cardSenderInline.textContent = d.sender || 'Someone Special';
        cardLeftHeading.textContent = d.leftHeading || 'Warmest Wishes';
        cardMessageBody.textContent = d.message || SAMPLE_MESSAGE;
      }

      function showPhoto(src) {
        photoData = src;
        if (src) cardPhotoImg.src = src;
        else cardPhotoImg.removeAttribute('src');
        cardPhotoWrap.classList.toggle('hidden', !src);
      }

      function readForm() {
        return {
          coverTitle: inCoverTitle.value.trim(),
          coverSubtitle: inCoverSubtitle.value.trim(),
          recipient: inRecipient.value.trim(),
          sender: inSender.value.trim(),
          leftHeading: inLeftHeading.value.trim(),
          message: inMessage.value.trim()
        };
      }

      function syncCardContent() {
        const limited = enforceMaxWords(inMessage.value);
        if (limited !== inMessage.value) {
          inMessage.value = limited;
        }
        const words = countWords(inMessage.value);
        wordCounter.textContent = words + ' / ' + MAX_WORDS + ' words';
        wordCounter.classList.toggle('text-amber-400', words >= 900 && words < MAX_WORDS);
        wordCounter.classList.toggle('text-red-400', words >= MAX_WORDS);
        renderCard(readForm());
      }

      /* Custom Color Helpers */
      function shiftHex(hex, amount) {
        const clean = hex.replace('#', '');
        if (clean.length !== 6) return hex;
        const num = parseInt(clean, 16);
        const r = Math.max(0, Math.min(255, ((num >> 16) & 255) + amount));
        const g = Math.max(0, Math.min(255, ((num >> 8) & 255) + amount));
        const b = Math.max(0, Math.min(255, (num & 255) + amount));
        return '#' + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
      }

      function applyCustomColors(c) {
        const root = document.documentElement.style;
        const base = c.base;
        const foil = c.foil;
        const textCol = c.text;
        const studio = c.studio;

        root.setProperty('--cover-bg', 'linear-gradient(145deg, ' + shiftHex(base, 18) + ' 0%, ' + base + ' 62%, ' + shiftHex(base, -22) + ' 100%)');
        root.setProperty('--back-bg', 'linear-gradient(145deg, ' + shiftHex(base, 12) + ' 0%, ' + shiftHex(base, -22) + ' 100%)');
        root.setProperty('--accent-hex', foil);
        root.setProperty('--foil-grad', 'linear-gradient(135deg, ' + shiftHex(foil, 45) + ' 0%, ' + foil + ' 40%, ' + shiftHex(foil, 65) + ' 58%, ' + shiftHex(foil, -38) + ' 85%)');
        root.setProperty('--foil-muted', foil + '8c');
        root.setProperty('--edge-top', 'linear-gradient(90deg, ' + shiftHex(foil, -35) + ' 0%, ' + shiftHex(foil, 48) + ' 50%, ' + shiftHex(foil, -35) + ' 100%)');
        root.setProperty('--edge-bottom', 'linear-gradient(90deg, ' + shiftHex(foil, -55) + ' 0%, ' + foil + ' 50%, ' + shiftHex(foil, -55) + ' 100%)');
        root.setProperty('--edge-side', 'linear-gradient(180deg, ' + shiftHex(foil, 45) + ' 0%, ' + foil + ' 40%, ' + shiftHex(foil, -42) + ' 75%, ' + shiftHex(foil, 25) + ' 100%)');
        root.setProperty('--edge-spine', 'linear-gradient(180deg, ' + foil + ' 0%, ' + shiftHex(foil, -38) + ' 50%, ' + foil + ' 100%)');
        root.setProperty('--ink-dark', textCol);
        root.setProperty('--ink-soft', shiftHex(textCol, 42));
        root.setProperty('--bg-studio', 'radial-gradient(circle at 50% 35%, ' + shiftHex(studio, 16) + ' 0%, ' + studio + ' 58%, ' + shiftHex(studio, -24) + ' 100%)');
      }

      function clearCustomInlineColors() {
        ['--cover-bg', '--back-bg', '--accent-hex', '--foil-grad', '--foil-muted', '--edge-top', '--edge-bottom', '--edge-side', '--edge-spine', '--ink-dark', '--ink-soft', '--bg-studio']
          .forEach(function (p) { document.documentElement.style.removeProperty(p); });
      }

      /* Safe Clipboard Copy */
      function copyTextSafe(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        let ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(ta);
        return ok;
      }

      function showEmailFeedback(msg, isError) {
        emailFeedback.textContent = msg;
        emailFeedback.classList.remove('hidden', 'text-red-300', 'text-emerald-300', 'text-[#fae8b8]');
        emailFeedback.classList.add(isError ? 'text-red-300' : 'text-emerald-300');
      }

      function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
      }

      function buildFormattedEmailText() {
        const to = inEmailTo.value.trim() || 'friend@gmail.com';
        const subject = inEmailSubject.value.trim() || 'Christmas & New Year 2027 Gift Card';
        const recipient = inRecipient.value.trim() || 'Friend';
        const sender = inSender.value.trim() || 'Someone Special';
        return (
          'To: ' + to + '\n' +
          'Subject: ' + subject + '\n\n' +
          '--- ' + (inCoverTitle.value.trim() || 'MERRY CHRISTMAS & HAPPY NEW YEAR 2027') + ' ---\n\n' +
          'Dear ' + recipient + ',\n\n' +
          (inMessage.value.trim() || SAMPLE_MESSAGE) + '\n\n' +
          'With love,\n' + sender
        );
      }

      function pickedColors() {
        return { base: pickCardBase.value, foil: pickFoil.value, text: pickText.value, studio: pickStudio.value };
      }

      /* Ipadala ang card: ise-save sa JSON ng send.php, tapos email na may View My Card */
      async function sendCard(sendKey) {
        const to = inEmailTo.value.trim();
        if (!isValidEmail(to)) {
          showEmailFeedback('Please enter a valid recipient email address first.', true);
          inEmailTo.focus();
          return;
        }
        const card = readForm();
        card.message = card.message || SAMPLE_MESSAGE;
        card.theme = document.body.getAttribute('data-theme');
        card.colors = customColors ? pickedColors() : null;
        card.photo = photoData;

        btnSend.disabled = true;
        btnSend.textContent = 'Sending...';
        let data = null;
        try {
          const res = await fetch('send.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ to: to, subject: inEmailSubject.value, sendKey: sendKey || '', card: card })
          });
          data = await res.json();
        } catch (err) {
          data = { ok: false, message: 'Could not reach send.php. Is Apache running?' };
        }
        btnSend.disabled = false;
        btnSend.textContent = 'Send Card via Email';

        if (data.needKey) {
          const key = window.prompt(sendKey ? 'Wrong send key. Try again:' : 'Enter the send key (config/app.php):');
          if (key) return sendCard(key.trim());
        }
        showEmailFeedback(data.message, !data.ok);
        if (data.ok) launchFireworksShow(3);
      }

      function openDrawer() {
        customDrawer.classList.add('is-open');
        drawerScrim.classList.add('is-open');
      }

      function closeDrawer() {
        customDrawer.classList.remove('is-open');
        drawerScrim.classList.remove('is-open');
      }

      function openGmailPreview() {
        document.getElementById('prev-subject').textContent = inEmailSubject.value.trim() || 'Christmas & New Year 2027 Gift Card';
        document.getElementById('prev-from').textContent = (inSender.value.trim() || 'Someone Special') + ' (Holiday Card)';
        document.getElementById('prev-to').textContent = inEmailTo.value.trim() || 'friend@gmail.com';
        document.getElementById('prev-card-sub').textContent = inCoverSubtitle.value.trim() || "Season's Greetings";
        document.getElementById('prev-card-title').textContent = inCoverTitle.value.trim() || 'MERRY CHRISTMAS & HAPPY NEW YEAR 2027';
        document.getElementById('prev-recipient').textContent = inRecipient.value.trim() || 'Friend';
        document.getElementById('prev-sender').textContent = inSender.value.trim() || 'Someone Special';
        emailModal.classList.add('is-open');
      }

      /* Generate Twinkling Night Sky Stars */
      function populateStars() {
        if (!nightSky) return;
        for (let i = 0; i < 65; i++) {
          const star = document.createElement('span');
          star.className = 'sky-star';
          const size = (1 + Math.random() * 2.2).toFixed(1);
          star.style.width = size + 'px';
          star.style.height = size + 'px';
          star.style.left = (Math.random() * 100).toFixed(2) + '%';
          star.style.top = (Math.random() * 88).toFixed(2) + '%';
          star.style.animationDelay = (Math.random() * 3.5).toFixed(2) + 's';
          star.style.animationDuration = (2.2 + Math.random() * 2.6).toFixed(2) + 's';
          nightSky.appendChild(star);
        }
      }

      /* High-FPS On-Demand Fireworks Canvas */
      const canvas = document.getElementById('fx-canvas');
      const ctx = canvas.getContext('2d');
      const particles = [];
      const FIREWORK_COLORS = ['#ffd700', '#fae8b8', '#ff4d6d', '#34d399', '#60a5fa', '#fb923c', '#ffffff'];

      function resizeCanvas() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(window.innerWidth * dpr);
        canvas.height = Math.floor(window.innerHeight * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }

      function createBurst(cx, cy, count) {
        const allowed = Math.max(0, 140 - particles.length);
        const n = Math.min(count, allowed);
        const primary = FIREWORK_COLORS[Math.floor(Math.random() * FIREWORK_COLORS.length)];
        for (let i = 0; i < n; i++) {
          const angle = (Math.PI * 2 * i) / n + (Math.random() - 0.5) * 0.22;
          const speed = 2.0 + Math.random() * 5.0;
          particles.push({
            x: cx, y: cy, px: cx, py: cy,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed - 0.9,
            r: 1.6 + Math.random() * 2.2,
            alpha: 1,
            decay: 0.015 + Math.random() * 0.014,
            color: i % 3 === 0 ? '#78350f' : (Math.random() < 0.6 ? primary : FIREWORK_COLORS[Math.floor(Math.random() * FIREWORK_COLORS.length)])
          });
        }
      }

      function launchFireworksShow(bursts) {
        const w = window.innerWidth;
        const h = window.innerHeight;
        for (let i = 0; i < bursts; i++) {
          setTimeout(function () {
            createBurst(w * (0.2 + Math.random() * 0.6), h * (0.18 + Math.random() * 0.36), 28);
            scheduleLoop();
          }, i * 240);
        }
      }

      function stepFireworks() {
        ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);
        if (particles.length === 0) return false;
        for (let i = particles.length - 1; i >= 0; i--) {
          const p = particles[i];
          p.px = p.x; p.py = p.y;
          p.x += p.vx; p.y += p.vy;
          p.vy += 0.065; p.vx *= 0.985;
          p.alpha -= p.decay;
          if (p.alpha <= 0.02) { particles.splice(i, 1); continue; }
          ctx.globalAlpha = p.alpha;
          ctx.strokeStyle = p.color;
          ctx.lineWidth = p.r;
          ctx.beginPath();
          ctx.moveTo(p.px, p.py);
          ctx.lineTo(p.x, p.y);
          ctx.stroke();
          ctx.fillStyle = p.color;
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.r * 0.55, 0, Math.PI * 2);
          ctx.fill();
        }
        ctx.globalAlpha = 1;
        return particles.length > 0;
      }

      function tick() {
        let active = false;

        if (state.autoSpin && !state.dragging) {
          state.rotY += 0.55;
          active = true;
        }

        if (state.targetRotX !== null && !state.dragging) {
          const dx = state.targetRotX - state.rotX;
          const dy = state.targetRotY - state.rotY;
          const px = state.targetPanX - state.panX;
          const py = state.targetPanY - state.panY;
          state.rotX += dx * 0.14;
          state.rotY += dy * 0.14;
          state.panX += px * 0.14;
          state.panY += py * 0.14;
          if (Math.abs(dx) < 0.08 && Math.abs(dy) < 0.08 && Math.abs(px) < 0.4 && Math.abs(py) < 0.4) {
            state.rotX = state.targetRotX;
            state.rotY = state.targetRotY;
            state.panX = state.targetPanX;
            state.panY = state.targetPanY;
            state.targetRotX = null;
          } else {
            active = true;
          }
        } else if (!state.dragging) {
          if (Math.abs(state.velX) > 0.04 || Math.abs(state.velY) > 0.04) {
            state.rotY += state.velX;
            state.rotX = Math.max(-75, Math.min(75, state.rotX + state.velY));
            state.velX *= 0.92;
            state.velY *= 0.92;
            active = true;
          }
        }

        const dz = state.targetZoom - state.zoom;
        if (Math.abs(dz) > 0.002) {
          state.zoom += dz * 0.18;
          active = true;
        } else {
          state.zoom = state.targetZoom;
        }

        applyTransform();
        if (stepFireworks()) active = true;

        if (active) {
          state.rafId = requestAnimationFrame(tick);
        } else {
          state.rafId = null;
        }
      }

      function scheduleLoop() {
        if (state.rafId === null) {
          state.rafId = requestAnimationFrame(tick);
        }
      }

      /* Isolate scroll inside the left card message */
      if (cardMessageScroll) {
        cardMessageScroll.addEventListener('wheel', function (e) { e.stopPropagation(); }, { passive: true });
        cardMessageScroll.addEventListener('pointerdown', function (e) { e.stopPropagation(); });
        cardMessageScroll.addEventListener('touchstart', function (e) { e.stopPropagation(); }, { passive: true });
        cardMessageScroll.addEventListener('touchmove', function (e) { e.stopPropagation(); }, { passive: true });
      }

      /* Card-Only 360-Degree Drag Rotation (Background stays fixed) */
      cardAssembly.addEventListener('pointerdown', function (e) {
        if (e.button !== 0 && e.pointerType === 'mouse') return;
        state.dragging = true;
        state.dragMoved = false;
        state.lastX = e.clientX;
        state.lastY = e.clientY;
        state.velX = 0;
        state.velY = 0;
        state.targetRotX = null;
        state.autoSpin = false;
        btnSpin.classList.remove('bg-white/25', 'text-[#fae8b8]');
        cardAssembly.classList.add('dragging');
        if (cardAssembly.setPointerCapture) {
          try { cardAssembly.setPointerCapture(e.pointerId); } catch (err) {}
        }
      });

      cardAssembly.addEventListener('pointermove', function (e) {
        if (!state.dragging) return;
        const dx = e.clientX - state.lastX;
        const dy = e.clientY - state.lastY;
        if (Math.abs(dx) > 2 || Math.abs(dy) > 2) {
          state.dragMoved = true;
        }
        state.lastX = e.clientX;
        state.lastY = e.clientY;
        state.velX = dx * 0.45;
        state.velY = -dy * 0.35;
        state.rotY += state.velX;
        state.rotX = Math.max(-75, Math.min(75, state.rotX + state.velY));
        scheduleLoop();
      });

      function endCardDrag(e) {
        if (!state.dragging) return;
        state.dragging = false;
        cardAssembly.classList.remove('dragging');
        if (!state.dragMoved) {
          const hitRightPage = e.target && e.target.closest && e.target.closest('#inside-right-face');
          if (state.isOpen && hitRightPage) {
            focusView(state.viewIndex + 1);
          } else if (!state.isOpen) {
            focusView(isNarrow() ? 1 : 3);
          }
        }
        scheduleLoop();
      }

      cardAssembly.addEventListener('pointerup', endCardDrag);
      cardAssembly.addEventListener('pointercancel', endCardDrag);

      /* Mouse Wheel Zoom */
      stage.addEventListener('wheel', function (e) {
        e.preventDefault();
        setZoom(state.targetZoom + (e.deltaY > 0 ? -0.1 : 0.1));
      }, { passive: false });

      /* Mobile Pinch-to-Zoom */
      let pinchDist = null;
      stage.addEventListener('touchstart', function (e) {
        if (e.touches.length === 2) {
          pinchDist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
        }
      }, { passive: true });
      stage.addEventListener('touchmove', function (e) {
        if (e.touches.length === 2 && pinchDist !== null) {
          const nextDist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
          setZoom(state.targetZoom + (nextDist - pinchDist) * 0.004);
          pinchDist = nextDist;
        }
      }, { passive: true });
      stage.addEventListener('touchend', function () { pinchDist = null; });

      /* Controls */
      btnPrev.addEventListener('click', function () { focusView(state.viewIndex - 1); });
      btnNext.addEventListener('click', function () { focusView(state.viewIndex + 1); });
      btnToggleOpen.addEventListener('click', function () { focusView(state.isOpen ? 0 : (isNarrow() ? 1 : 3)); });

      btnSpin.addEventListener('click', function () {
        state.autoSpin = !state.autoSpin;
        state.targetRotX = null;
        btnSpin.classList.toggle('bg-white/25', state.autoSpin);
        btnSpin.classList.toggle('text-[#fae8b8]', state.autoSpin);
        scheduleLoop();
      });

      btnFireworks.addEventListener('click', function () { launchFireworksShow(3); });

      btnHideUI.addEventListener('click', function () {
        const hidden = document.body.classList.toggle('ui-hidden');
        btnHideUI.setAttribute('aria-pressed', hidden ? 'true' : 'false');
        btnHideUI.setAttribute('aria-label', hidden ? 'Show Controls' : 'Hide Controls');
        btnHideUI.setAttribute('title', hidden ? 'Show Controls' : 'Hide Controls');
      });

      zoomSlider.addEventListener('input', function (e) { setZoom(parseFloat(e.target.value) / 100); });
      btnZoomOut.addEventListener('click', function () { setZoom(state.targetZoom - 0.15); });
      btnZoomIn.addEventListener('click', function () { setZoom(state.targetZoom + 0.15); });
      btnZoomReset.addEventListener('click', function () {
        state.targetPanX = 0;
        state.targetPanY = -8;
        state.targetRotX = -6;
        state.targetRotY = state.isOpen ? 0 : -14;
        setZoom(1.0);
      });

      if (!CARD) {
      btnSend.addEventListener('click', function () { sendCard(''); });
      btnOpenCustom.addEventListener('click', openDrawer);
      btnCloseCustom.addEventListener('click', closeDrawer);
      drawerScrim.addEventListener('click', closeDrawer);

      [inCoverTitle, inCoverSubtitle, inRecipient, inSender, inLeftHeading, inMessage].forEach(function (el) {
        el.addEventListener('input', syncCardContent);
      });

      /* Attach / Remove Image (pinapaliit muna para magaan ang JSON) */
      inPhoto.addEventListener('change', function (e) {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = function () {
          const scale = Math.min(1, 1000 / Math.max(img.width, img.height));
          const c = document.createElement('canvas');
          c.width = Math.round(img.width * scale);
          c.height = Math.round(img.height * scale);
          const g = c.getContext('2d');
          g.fillStyle = '#ffffff';
          g.fillRect(0, 0, c.width, c.height);
          g.drawImage(img, 0, 0, c.width, c.height);
          URL.revokeObjectURL(url);
          showPhoto(c.toDataURL('image/jpeg', 0.82));
          btnRemovePhoto.classList.remove('hidden');
          photoStatus.textContent = 'Attached: ' + file.name;
        };
        img.onerror = function () {
          URL.revokeObjectURL(url);
          photoStatus.textContent = 'That image could not be read.';
        };
        img.src = url;
      });

      btnRemovePhoto.addEventListener('click', function () {
        inPhoto.value = '';
        showPhoto('');
        btnRemovePhoto.classList.add('hidden');
        photoStatus.textContent = 'No photo attached yet.';
      });

      [pickCardBase, pickFoil, pickText, pickStudio].forEach(function (el) {
        el.addEventListener('input', function () {
          customColors = true;
          applyCustomColors(pickedColors());
        });
      });

      btnLoadSample.addEventListener('click', function () {
        inCoverTitle.value = 'MERRY CHRISTMAS & HAPPY NEW YEAR';
        inCoverSubtitle.value = "Season's Greetings • 2027";
        inRecipient.value = 'Alex & Family';
        inSender.value = 'Marco';
        inLeftHeading.value = 'Warmest Holiday Wishes';
        inMessage.value = SAMPLE_MESSAGE;
        inEmailTo.value = 'alex.family@gmail.com';
        inEmailSubject.value = 'Merry Christmas & Happy New Year 2027 — A Gift Card for You!';
        syncCardContent();
        showEmailFeedback('Sample card loaded! You can preview or edit anything.', false);
        focusView(1);
      });

      themeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const theme = btn.getAttribute('data-set-theme');
          clearCustomInlineColors();
          customColors = false;
          document.body.setAttribute('data-theme', theme);
          if (theme === 'pine') {
            pickCardBase.value = '#0b241c'; pickFoil.value = '#d4af37'; pickText.value = '#16241e'; pickStudio.value = '#0b1326';
          } else if (theme === 'crimson') {
            pickCardBase.value = '#3c0d16'; pickFoil.value = '#e0be86'; pickText.value = '#2c151a'; pickStudio.value = '#120b18';
          } else {
            pickCardBase.value = '#121318'; pickFoil.value = '#d4af37'; pickText.value = '#18181b'; pickStudio.value = '#0b1020';
          }
          launchFireworksShow(2);
        });
      });

      btnMailto.addEventListener('click', function () {
        const to = inEmailTo.value.trim();
        if (!isValidEmail(to)) {
          showEmailFeedback('Please enter a valid recipient Gmail/email address first.', true);
          inEmailTo.focus();
          return;
        }
        const subject = inEmailSubject.value.trim() || 'Christmas & New Year 2027 Gift Card';
        const recipient = inRecipient.value.trim() || 'Friend';
        const sender = inSender.value.trim() || 'Someone Special';
        const body =
          'Dear ' + recipient + ',\n\n' +
          (inMessage.value.trim() || SAMPLE_MESSAGE) + '\n\n' +
          'With love,\n' + sender;
        window.location.href = 'mailto:' + encodeURIComponent(to) + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
        showEmailFeedback('Opening your mail app to send to ' + to + '...', false);
      });

      btnCopyEmail.addEventListener('click', function () {
        copyTextSafe(buildFormattedEmailText());
        showEmailFeedback('Formatted email copied! Paste it straight into Gmail.', false);
      });

      btnModalCopy.addEventListener('click', function () {
        copyTextSafe(buildFormattedEmailText());
        btnModalCopy.textContent = 'Copied!';
        setTimeout(function () { btnModalCopy.textContent = 'Copy Formatted Email'; }, 1600);
      });

      btnPreviewGmail.addEventListener('click', openGmailPreview);
      btnCloseModal.addEventListener('click', function () { emailModal.classList.remove('is-open'); });
      btnModalClose.addEventListener('click', function () { emailModal.classList.remove('is-open'); });
      emailModal.addEventListener('click', function (e) {
        if (e.target === emailModal) emailModal.classList.remove('is-open');
      });

      }

      window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !CARD) {
          emailModal.classList.remove('is-open');
          closeDrawer();
        }
      });

      /* Initialize */
      populateStars();
      if (CARD) {
        document.body.setAttribute('data-theme', CARD.theme);
        if (CARD.colors) applyCustomColors(CARD.colors);
        renderCard(CARD);
        showPhoto(CARD.photo);
      } else {
        inMessage.value = SAMPLE_MESSAGE;
        syncCardContent();
      }
      window.addEventListener('resize', resizeCanvas);
      panSlider.addEventListener('input', function () {
        state.panX = state.targetPanX = -parseFloat(panSlider.value);
        state.velX = 0;
        state.velY = 0;
        applyTransform();
        scheduleLoop();
      });
      let lastWidth = window.innerWidth;
      window.addEventListener('resize', function () {
        if (window.innerWidth === lastWidth) return;
        lastWidth = window.innerWidth;
        if (state.isOpen) focusView(state.viewIndex);
      });
      resizeCanvas();
      applyTransform();
      updateZoomUI();
    })();
  </script>
</body>
</html>