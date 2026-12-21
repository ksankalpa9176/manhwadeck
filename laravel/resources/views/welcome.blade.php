<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>ManhwaTracker — Track every chapter</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ink: #0a090e;
            --board: #100f16;
            --surface: #1a1822;
            --line: rgba(255, 255, 255, 0.09);
            --line-hi: rgba(255, 255, 255, 0.18);
            --text: #f4f1eb;
            --muted: #b0acbb;
            --faint: #8d899a;
            --accent: #e11d48;
            --accent-hi: #f43f5e;
            --gold: #f5c451;
            --ok: #6ee7b7;
            --serif: 'Instrument Serif', Georgia, serif;
            --sans: 'Inter', system-ui, sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }

        body {
            background:
                radial-gradient(1100px 560px at 88% 980px, rgba(225, 29, 72, 0.08), transparent 62%),
                radial-gradient(900px 520px at 4% 1900px, rgba(99, 102, 241, 0.07), transparent 62%),
                var(--ink);
            color: var(--text);
            font-family: var(--sans);
            font-size: 15px;
            line-height: 1.5;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; }
        button { font-family: inherit; }
        :focus-visible { outline: 2px solid #fff; outline-offset: 2px; border-radius: 6px; }

        /* topbar (same look as feed) */
        .topbar {
            position: sticky; top: 0; z-index: 60;
            background: rgba(10, 9, 14, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--line);
        }

        .topbar-inner {
            max-width: 1480px; margin: 0 auto;
            padding: 0 24px; height: 66px;
            display: flex; align-items: center; gap: 16px;
        }

        .brand-link {
            display: inline-flex; align-items: center; gap: 10px;
            font-family: var(--serif); font-size: 22px; line-height: 1;
        }

        .brand-mark {
            width: 30px; height: 30px; border-radius: 9px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35);
            display: inline-flex; align-items: center; justify-content: center;
            font-style: italic; font-size: 19px;
        }

        .top-nav { display: flex; align-items: center; gap: 4px; margin-left: 12px; }

        .top-link {
            display: inline-flex; align-items: center; gap: 6px;
            min-height: 40px; padding: 0 14px; border-radius: 999px;
            font-size: 14px; font-weight: 500; color: var(--muted);
            transition: color 0.2s, background 0.2s;
        }

        .top-link:hover { color: var(--text); background: rgba(255, 255, 255, 0.08); }
        .top-link.admin { color: var(--gold); }

        .top-spacer { flex: 1; }
        .top-actions { display: flex; align-items: center; gap: 8px; }

        .top-btn {
            display: inline-flex; align-items: center; justify-content: center;
            height: 40px; padding: 0 18px; border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text); font-size: 14px; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
        }

        .top-btn:hover { background: rgba(255, 255, 255, 0.1); }
        .top-btn.primary { background: var(--accent); border-color: transparent; color: #fff; }
        .top-btn.primary:hover { background: var(--accent-hi); }

        /* hero */
        .hero-shell {
            container: hero / inline-size;
            max-width: 1480px; margin: 0 auto; padding: 0 24px;
        }

        .hero-board {
            position: relative; isolation: isolate; overflow: hidden;
            border-radius: 26px; background: var(--board);
            border: 1px solid var(--line);
            padding: 0 44px 52px; margin: 20px 0 60px;
        }

        .hero-board::before {
            content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
            background:
                radial-gradient(80% 55% at 52% 0%, rgba(225, 29, 72, 0.18), transparent 62%),
                radial-gradient(60% 50% at 92% 30%, rgba(99, 102, 241, 0.1), transparent 65%),
                linear-gradient(to top, var(--board) 0%, rgba(16, 15, 22, 0) 50%);
        }

        .ghost {
            position: absolute; left: 30%; top: 12%;
            white-space: nowrap; font-weight: 900;
            font-size: clamp(110px, 16cqw, 250px);
            line-height: 1; letter-spacing: -0.04em; text-transform: uppercase;
            color: transparent; -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.16);
            z-index: 0; pointer-events: none;
        }

        .hero-grid {
            position: relative; z-index: 1;
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            align-items: center;
            min-height: 600px;
            padding-top: 34px;
        }

        .hero-copy { grid-column: 1 / 6; grid-row: 1; }

        .hero-eyebrow {
            font-family: var(--serif); font-style: italic;
            font-size: 19px; color: var(--gold); margin-bottom: 18px;
            display: inline-flex; align-items: center; gap: 10px;
        }

        .hero-eyebrow::before { content: ""; width: 24px; height: 1px; background: var(--gold); }

        .hero-title {
            font-family: var(--serif); font-weight: 400;
            font-size: clamp(44px, 5.4vw, 78px); line-height: 0.98;
            letter-spacing: -0.025em; margin-bottom: 22px;
        }

        .hero-title em { font-style: italic; color: var(--accent-hi); }

        .hero-lead {
            font-size: 15px; line-height: 1.65; color: var(--muted);
            max-width: 460px; margin-bottom: 28px;
        }

        .hero-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .hero-cta {
            display: inline-flex; align-items: center; justify-content: center;
            height: 48px; padding: 0 24px; border-radius: 999px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 10px 28px rgba(225, 29, 72, 0.4);
            color: #fff; font-size: 15px; font-weight: 600;
            transition: background 0.2s, transform 0.2s;
        }

        .hero-cta:hover { background: var(--accent-hi); }

        .hero-cta-ghost {
            display: inline-flex; align-items: center; justify-content: center;
            height: 48px; padding: 0 22px; border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text); font-size: 15px; font-weight: 600;
            transition: background 0.2s;
        }

        .hero-cta-ghost:hover { background: rgba(255, 255, 255, 0.09); }

        .hero-facts {
            display: flex; flex-wrap: wrap; gap: 4px 22px;
            margin-top: 30px; padding-top: 18px;
            border-top: 1px solid var(--line);
            font-size: 13px; color: var(--muted); max-width: 460px;
        }

        .hero-facts strong { color: var(--text); font-weight: 600; }

        .hero-stage {
            grid-column: 4 / 10; grid-row: 1; position: relative;
            --cw: clamp(200px, 20cqw, 320px);
            --ch: calc(var(--cw) * 1.4);
            --dz: 62px; --dx: 24px;
            height: calc(var(--ch) + 80px);
            display: flex; align-items: center; justify-content: center;
            perspective: 1500px; perspective-origin: 50% 40%;
        }

        .scene-wrap { margin-inline-start: -30px; }

        .scene {
            position: relative; width: var(--cw); height: var(--ch);
            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 5deg)) rotateY(var(--ry, -18deg));
            transition: transform 0.45s var(--ease);
        }

        .edge {
            box-shadow:
                1px 1px 0 rgba(255, 255, 255, 0.3),
                2px 2px 0 rgba(255, 255, 255, 0.2),
                3px 3px 0 rgba(255, 255, 255, 0.13),
                4px 4px 0 rgba(255, 255, 255, 0.07);
        }

        .sheet {
            position: absolute; inset: -14px; border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: linear-gradient(150deg, rgba(255, 255, 255, 0.17), rgba(255, 255, 255, 0.025) 62%);
            animation: unfold 1.1s var(--ease) backwards;
        }

        .sheet-1 { transform: translate3d(var(--dx), 0, calc(var(--dz) * -1)); animation-delay: 0.1s; }
        .sheet-2 { transform: translate3d(calc(var(--dx) * 2), 0, calc(var(--dz) * -2)); animation-delay: 0.2s; opacity: 0.8; }
        .sheet-3 { transform: translate3d(calc(var(--dx) * 3), 0, calc(var(--dz) * -3)); animation-delay: 0.3s; opacity: 0.55; }

        @keyframes unfold { from { transform: translate3d(0, 0, 0); opacity: 0; } }

        .cover-frame {
            position: absolute; inset: 0; padding: 8px; border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.42);
            background: linear-gradient(150deg, rgba(255, 255, 255, 0.34), rgba(255, 255, 255, 0.08));
            transform-style: preserve-3d;
            box-shadow:
                1px 1px 0 rgba(255, 255, 255, 0.34),
                2px 2px 0 rgba(255, 255, 255, 0.24),
                3px 3px 0 rgba(255, 255, 255, 0.15),
                4px 4px 0 rgba(255, 255, 255, 0.08),
                0 50px 80px rgba(0, 0, 0, 0.6);
            animation: rise 1s var(--ease) backwards;
        }

        @keyframes rise { from { opacity: 0; transform: translate3d(0, 34px, -80px); } }

        .cover-frame::after {
            content: ""; position: absolute; inset: 0; border-radius: inherit;
            pointer-events: none;
            background: radial-gradient(circle at var(--gx, 22%) var(--gy, 8%), rgba(255, 255, 255, 0.3), transparent 46%);
        }

        .layers {
            position: relative; width: 100%; height: 100%;
            border-radius: 21px; overflow: hidden;
            background: var(--surface);
        }

        .layers img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .layers::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(to top, rgba(8, 7, 12, 0.55) 0%, rgba(8, 7, 12, 0) 40%);
        }

        .chip {
            position: absolute; right: -30px; bottom: 54px; z-index: 4;
            display: inline-block; padding: 8px 16px; border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.38);
            background: rgba(16, 15, 22, 0.66);
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            font-size: 14px; font-weight: 600; white-space: nowrap;
            transform: translateZ(70px);
        }

        .chip b {
            font-family: var(--serif); font-style: italic; font-weight: 400;
            font-size: 20px; color: var(--gold); margin-inline-start: 4px;
        }

        .hero-steps {
            grid-column: 10 / 13; grid-row: 1;
            position: relative; padding-inline-start: 12px;
            display: flex; flex-direction: column; gap: 10px;
        }

        .steps-title { font-size: 14px; font-weight: 600; color: var(--muted); margin-bottom: 4px; }

        .step {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 14px 16px; border-radius: 16px;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid var(--line);
            transition: border-color 0.2s, background 0.2s;
        }

        .step:hover { border-color: var(--line-hi); background: rgba(255, 255, 255, 0.06); }

        .step-num {
            font-family: var(--serif); font-style: italic;
            font-size: 22px; line-height: 1; color: var(--accent-hi);
            min-width: 26px;
        }

        .step-info strong { display: block; font-size: 13.5px; font-weight: 600; color: var(--text); margin-bottom: 3px; }
        .step-info span { font-size: 12.5px; color: var(--muted); line-height: 1.45; }

        /* sections */
        .section { max-width: 1480px; margin: 0 auto 60px; padding: 0 24px; }

        .section-bar {
            position: relative;
            display: flex; align-items: baseline; justify-content: space-between;
            gap: 16px; padding-bottom: 14px; margin-bottom: 24px;
            border-bottom: 1px solid var(--line);
        }

        .section-bar::after {
            content: ""; position: absolute; left: 0; bottom: -1px;
            width: 56px; height: 2px; background: var(--accent);
        }

        .section-title {
            font-family: var(--serif); font-weight: 400;
            font-size: 32px; line-height: 1.1; letter-spacing: -0.01em;
        }

        .section-meta { font-size: 13px; color: var(--muted); }

        .feature-row {
            display: grid;
            grid-template-columns: 0.6fr 1.4fr 1fr;
            gap: 32px; align-items: center;
            padding: 32px 0; border-bottom: 1px solid var(--line);
            min-height: 210px;
        }

        .feature-index {
            align-self: start; padding-top: 6px;
            color: var(--accent-hi);
            font-family: var(--serif); font-style: italic; font-size: 22px;
        }

        .feature-index span {
            display: block; margin-top: 8px;
            color: var(--faint); font-family: var(--sans);
            font-size: 10px; letter-spacing: 0.16em; font-style: normal;
        }

        .feature-copy h3 {
            font-family: var(--serif); font-weight: 400;
            font-size: clamp(24px, 2.6vw, 36px); line-height: 1.08;
            letter-spacing: -0.015em; margin-bottom: 12px;
        }

        .feature-copy p {
            font-size: 13.5px; line-height: 1.65;
            color: var(--muted); max-width: 400px;
        }

        .feature-visual {
            height: 160px; position: relative; overflow: hidden;
            border-radius: 14px; background: #1c1720;
            border: 1px solid var(--line);
        }

        .vis-library {
            display: flex; align-items: center; justify-content: center;
            gap: 10px; padding: 18px;
            background: linear-gradient(115deg, #241a24, #18141b);
        }

        .mini-cover {
            width: 74px; height: 110px; padding: 9px 7px;
            display: flex; align-items: flex-end;
            color: #fff; font-family: var(--serif);
            font-style: italic; font-size: 13px; line-height: 1.02;
            box-shadow: 8px 9px 18px rgba(0, 0, 0, 0.44);
            transform: rotate(-7deg);
            background: linear-gradient(150deg, #9d5664, #2c1d35);
            border-radius: 4px;
        }

        .mini-cover.b { height: 122px; transform: rotate(2deg); background: linear-gradient(150deg, #6b8290, #242b42); }
        .mini-cover.c { transform: rotate(8deg); background: linear-gradient(150deg, #b38a54, #422e36); }

        .vis-progress {
            display: grid; place-items: center;
            background: linear-gradient(120deg, #251b25, #17131a);
        }

        .progress-paper {
            width: 72%; padding: 16px 18px;
            background: #eee7dc; color: #30252a;
            box-shadow: 12px 12px 24px rgba(0, 0, 0, 0.33);
            transform: rotate(-2deg); border-radius: 4px;
        }

        .progress-paper span { font-size: 8px; letter-spacing: 0.16em; color: #8e6870; display: block; margin-bottom: 8px; text-transform: uppercase; }
        .progress-paper strong { font-family: var(--serif); font-weight: 400; font-size: 22px; display: block; }
        .progress-paper small { display: block; font-size: 9px; color: #75656a; margin-top: 8px; }

        .paper-line { height: 3px; background: #cfc3ba; margin-top: 12px; }
        .paper-line i { display: block; width: 72%; height: 100%; background: #b63a54; }

        .vis-updates { padding: 18px 22px; background: linear-gradient(110deg, #211923, #17131a); }

        .update-slip {
            width: 78%; padding: 12px 14px;
            background: #eee7dc; color: #33272c;
            box-shadow: 5px 7px 15px rgba(0, 0, 0, 0.33);
            transform: rotate(-2deg); border-radius: 4px;
        }

        .update-slip.second {
            position: absolute; left: 17%; top: 58px;
            transform: rotate(2deg); background: #d9d0c7;
        }

        .update-slip span { font-size: 8px; letter-spacing: 0.16em; color: #8e6870; display: block; margin-bottom: 8px; text-transform: uppercase; }
        .update-slip b { display: block; font-family: var(--serif); font-weight: 400; font-size: 16px; line-height: 1.05; }
        .update-slip small { display: block; margin-top: 7px; font-size: 8px; color: #75656a; }
        .update-slip i { font-style: normal; color: #9d2947; margin-left: 7px; }

        /* cta */
        .cta-section { max-width: 1480px; margin: 0 auto 60px; padding: 60px 24px 40px; }

        .cta-board {
            position: relative; border-radius: 26px;
            background: var(--board); border: 1px solid var(--line);
            padding: 48px 44px; overflow: hidden; text-align: center;
        }

        .cta-board::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background:
                radial-gradient(60% 60% at 50% 0%, rgba(225, 29, 72, 0.16), transparent 60%),
                radial-gradient(40% 40% at 50% 100%, rgba(245, 196, 81, 0.08), transparent 65%);
        }

        .cta-eyebrow {
            position: relative; font-family: var(--serif);
            font-style: italic; font-size: 19px; color: var(--gold);
            margin-bottom: 14px;
        }

        .cta-title {
            position: relative; font-family: var(--serif); font-weight: 400;
            font-size: clamp(34px, 4.4vw, 58px); line-height: 1.02;
            letter-spacing: -0.02em; margin-bottom: 16px;
        }

        .cta-title em { font-style: italic; color: var(--accent-hi); }

        .cta-sub {
            position: relative; font-size: 14.5px; color: var(--muted);
            max-width: 440px; margin: 0 auto 26px; line-height: 1.65;
        }

        .cta-actions {
            position: relative; display: flex; align-items: center;
            justify-content: center; gap: 10px; flex-wrap: wrap;
        }

        /* footer */
        .footer {
            max-width: 1480px; margin: 0 auto;
            padding: 24px 24px 48px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; border-top: 1px solid var(--line);
            color: var(--faint); font-size: 12px; flex-wrap: wrap;
        }

        .footer .brand-link { font-size: 18px; color: var(--text); }
        .footer .brand-mark { width: 24px; height: 24px; font-size: 15px; border-radius: 7px; }

        /* responsive */
        @container hero (max-width: 980px) {
            .hero-board { padding: 0 28px 34px; }
            .hero-grid { min-height: 0; row-gap: 22px; }
            .hero-copy { grid-column: 1 / 8; }
            .hero-stage { grid-column: 6 / 13; }
            .hero-steps { grid-column: 1 / -1; grid-row: 2; padding-inline-start: 0; }
        }

        @container hero (max-width: 760px) {
            .hero-grid { grid-template-columns: minmax(0, 1fr); row-gap: 0; padding-top: 14px; }
            .hero-copy, .hero-stage, .hero-steps { grid-column: 1; }
            .hero-stage { grid-row: 1; --cw: clamp(180px, 46cqw, 250px); --dz: 40px; --dx: 16px; height: calc(var(--ch) + 56px); }
            .hero-copy { grid-row: 2; margin-top: -34px; }
            .hero-steps { grid-row: 3; margin-top: 20px; }
            .scene-wrap { margin-inline-start: 0; }
            .hero-title { font-size: clamp(38px, 10vw, 56px); }
        }

        @container hero (max-width: 640px) {
            .hero-board { padding: 0 16px 24px; border-radius: 22px; }
            .hero-copy .hero-eyebrow { font-size: 17px; }
            .hero-cta, .hero-cta-ghost { height: 46px; font-size: 14px; }
        }

        @media (max-width: 900px) {
            .feature-row { grid-template-columns: 55px 1fr; gap: 20px; }
            .feature-visual { grid-column: 2; }
        }

        @media (max-width: 640px) {
            .topbar-inner { padding: 0 16px; height: 58px; }
            .top-nav { display: none; }
            .hero-shell { padding: 0 16px; }
            .section { padding: 0 16px; }
            .feature-row { grid-template-columns: 38px 1fr; gap: 12px; padding: 25px 0; }
            .feature-index { font-size: 16px; }
            .feature-index span { font-size: 8px; }
            .feature-visual { height: 140px; }
            .cta-board { padding: 34px 22px; border-radius: 20px; }
        }

        /* scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.7s var(--ease), transform 0.7s var(--ease);
        }

        .reveal.in-view {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal.d1 { transition-delay: 0.08s; }
        .reveal.d2 { transition-delay: 0.16s; }
        .reveal.d3 { transition-delay: 0.24s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition-duration: 0.01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ url('/') }}" class="brand-link" title="ManhwaTracker">
            <span class="brand-mark">M</span>
            <span>ManhwaTracker</span>
        </a>

        <nav class="top-nav">
            <a href="{{ url('/') }}" class="top-link">Latest</a>
            @auth
                <a href="{{ route('tracking.index') }}" class="top-link">My list</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="top-link admin">Admin</a>
                @endif
            @endauth
        </nav>

        <div class="top-spacer"></div>

        <div class="top-actions">
            @auth
                <a href="{{ url('/') }}" class="top-btn primary">Open feed</a>
            @else
                <a href="{{ route('login') }}" class="top-btn">Log in</a>
                <a href="{{ route('register') }}" class="top-btn primary">Join</a>
            @endauth
        </div>
    </div>
</header>

<section class="hero-shell">
    <div class="hero-board" id="heroBoard">
        <div class="ghost" aria-hidden="true">TRACK</div>

        <div class="hero-grid">
            <div class="hero-copy reveal">
                <div class="hero-eyebrow">Track every chapter</div>
                <h1 class="hero-title">A library that remembers <em>where you are.</em></h1>
                <p class="hero-lead">
                    Keep your manhwa in one list. Pick up where you left off, set your reading progress, and see when new chapters land on the series you follow.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('register') }}" class="hero-cta">Start tracking</a>
                    <a href="{{ url('/') }}" class="hero-cta-ghost">Browse feed</a>
                </div>
                <p class="hero-facts">
                    <span><strong>{{ $totalCount ?? 0 }}</strong> series catalogued</span>
                    <span><strong>Live</strong> chapter updates</span>
                </p>
            </div>

            <div class="hero-stage reveal d1" id="stage">
                <div class="scene-wrap">
                    <div class="scene" id="scene">
                        <div class="sheet sheet-3 edge"></div>
                        <div class="sheet sheet-2 edge"></div>
                        <div class="sheet sheet-1 edge"></div>

                        <div class="cover-frame">
                            <div class="layers">
                                @if(!empty($cover))
                                    <img src="{{ $cover }}" alt="Featured series cover" referrerpolicy="no-referrer">
                                @else
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--faint);font-size:13px;">No cover</div>
                                @endif
                            </div>
                        </div>

                        <span class="chip">
                            Chapter <b>{{ $chapter ?? '1' }}</b>
                        </span>
                    </div>
                </div>
            </div>

            <aside class="hero-steps reveal d2">
                <h2 class="steps-title">How it works</h2>

                <div class="step">
                    <span class="step-num">01</span>
                    <div class="step-info">
                        <strong>Find series</strong>
                        <span>Browse the feed or search by title. Every series is scraped live from the source.</span>
                    </div>
                </div>

                <div class="step">
                    <span class="step-num">02</span>
                    <div class="step-info">
                        <strong>Track &amp; set progress</strong>
                        <span>Click + on any cover. If you've already read some chapters, edit your progress in one step.</span>
                    </div>
                </div>

                <div class="step">
                    <span class="step-num">03</span>
                    <div class="step-info">
                        <strong>Get notified</strong>
                        <span>The bell shows new chapters on your list since you last checked. Never miss an update.</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-bar reveal">
        <h2 class="section-title">Built around reading</h2>
        <span class="section-meta">Three things it does well</span>
    </div>

    <article class="feature-row reveal">
        <div class="feature-index">01 <span>COLLECT</span></div>
        <div class="feature-copy">
            <h3>A single list for the series you follow.</h3>
            <p>Your favourites, your backlog, and the ones you mean to get back to. No scattered bookmarks or saved tabs.</p>
        </div>
        <div class="feature-visual vis-library" aria-hidden="true">
            <div class="mini-cover">THE<br>VILLAIN'S<br>FAMILY</div>
            <div class="mini-cover b">AFTER<br>THE END</div>
            <div class="mini-cover c">MOON<br>LIGHT</div>
        </div>
    </article>

    <article class="feature-row reveal d1">
        <div class="feature-index">02 <span>CONTINUE</span></div>
        <div class="feature-copy">
            <h3>Pick up where you left off.</h3>
            <p>Set your last-read chapter on any tracked series. A clear bar shows exactly how far along you are and how many chapters are still left.</p>
        </div>
        <div class="feature-visual vis-progress" aria-hidden="true">
            <div class="progress-paper">
                <span>LAST READ</span>
                <strong>Chapter 189</strong>
                <div class="paper-line"><i></i></div>
                <small>Becoming The Villain's Family</small>
            </div>
        </div>
    </article>

    <article class="feature-row reveal d2">
        <div class="feature-index">03 <span>FOLLOW</span></div>
        <div class="feature-copy">
            <h3>Let new chapters find you.</h3>
            <p>See what changed across the series you follow without opening every source just to check. The bell shows the count of unseen chapters since your last visit.</p>
        </div>
        <div class="feature-visual vis-updates" aria-hidden="true">
            <div class="update-slip">
                <span>NEW CHAPTER</span>
                <b>Becoming The Villain's Family</b>
                <small>Chapter update <i>Just in</i></small>
            </div>
            <div class="update-slip second">
                <span>NEW CHAPTER</span>
                <b>Your Highness, This Is Just a Novel</b>
                <small>Chapter update <i>Today</i></small>
            </div>
        </div>
    </article>
</section>

<section class="cta-section">
    <div class="cta-board reveal">
        <div class="cta-eyebrow">Ready when you are</div>
        <h2 class="cta-title">Start your reading list <em>today.</em></h2>
        <p class="cta-sub">
            Free to join. Track any series, set your progress, and get notified when new chapters drop.
        </p>
        <div class="cta-actions">
            <a href="{{ route('register') }}" class="hero-cta">Create account</a>
            <a href="{{ route('login') }}" class="hero-cta-ghost">Log in</a>
        </div>
    </div>
</section>

<footer class="footer">
    <a href="{{ url('/') }}" class="brand-link">
        <span class="brand-mark">M</span>
        <span>ManhwaTracker</span>
    </a>
    <span>Track every chapter.</span>
    <span>© {{ date('Y') }} ManhwaTracker</span>
</footer>

<script>
    // Scroll reveal
    (function () {
        const els = document.querySelectorAll('.reveal');
        if (!els.length) return;

        if (!('IntersectionObserver' in window)) {
            els.forEach(el => el.classList.add('in-view'));
            return;
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        els.forEach(el => io.observe(el));
    })();

    // 3D tilt on hero scene (mouse + touch)
    (function () {
        const board = document.getElementById('heroBoard');
        const scene = document.getElementById('scene');
        if (!board || !scene) return;

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fine   = window.matchMedia('(pointer: fine)').matches;

        const DEFAULT = { ry: -18, rx: 5, gx: 22, gy: 8 };

        function setTilt(ry, rx, gx, gy) {
            scene.style.setProperty('--ry', ry.toFixed(2) + 'deg');
            scene.style.setProperty('--rx', rx.toFixed(2) + 'deg');
            scene.style.setProperty('--gx', gx.toFixed(1) + '%');
            scene.style.setProperty('--gy', gy.toFixed(1) + '%');
        }

        function reset() { setTilt(DEFAULT.ry, DEFAULT.rx, DEFAULT.gx, DEFAULT.gy); }

        if (fine && !reduce) {
            board.addEventListener('pointermove', (e) => {
                if (e.pointerType === 'touch') return;
                const x = e.clientX / window.innerWidth - 0.5;
                const y = e.clientY / window.innerHeight - 0.5;
                setTilt(DEFAULT.ry + x * 14, DEFAULT.rx - y * 10, DEFAULT.gx + x * 70, DEFAULT.gy + y * 70);
            });
            board.addEventListener('pointerleave', reset);
        }

        let touchActive = false;
        let lastX = 0, lastY = 0;
        let rafId = null;

        function applyTouchTilt(clientX, clientY) {
            const rect = board.getBoundingClientRect();
            const x = (clientX - rect.left) / rect.width - 0.5;
            const y = (clientY - rect.top) / rect.height - 0.5;
            setTilt(DEFAULT.ry + x * 22, DEFAULT.rx - y * 14, DEFAULT.gx + x * 90, DEFAULT.gy + y * 90);
        }

        board.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'mouse') return;
            touchActive = true;
            lastX = e.clientX;
            lastY = e.clientY;
            applyTouchTilt(e.clientX, e.clientY);
        });

        board.addEventListener('pointermove', (e) => {
            if (!touchActive || e.pointerType === 'mouse') return;
            lastX = e.clientX;
            lastY = e.clientY;
            if (!rafId) {
                rafId = requestAnimationFrame(() => {
                    applyTouchTilt(lastX, lastY);
                    rafId = null;
                });
            }
        });

        const endTouch = () => { touchActive = false; reset(); };
        board.addEventListener('pointerup', endTouch);
        board.addEventListener('pointercancel', endTouch);
        board.addEventListener('pointerleave', endTouch);
    })();
</script>
</body>
</html>