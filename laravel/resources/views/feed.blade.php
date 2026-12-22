<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>ManhwaDeck</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=Instrument+Serif:ital@0;1&display=swap"
        rel="stylesheet">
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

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
            padding-bottom: 64px;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ══════════════════════════════════════════
           V8 GUEST INTRO
           ══════════════════════════════════════════ */
        .flow {
            position: relative;
            height: 560vh;
            z-index: 5;
            --ph: 100vh;
        }

        .stage {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
            background:
                radial-gradient(900px 600px at 84% 58%, rgba(225, 29, 72, .10), transparent 65%),
                radial-gradient(800px 520px at 6% 78%, rgba(99, 102, 241, .09), transparent 65%),
                var(--ink);
        }

        .bgword {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            font-weight: 900;
            font-size: clamp(100px, 20vw, 300px);
            letter-spacing: -.04em;
            color: transparent;
            -webkit-text-stroke: 1.5px rgba(255, 255, 255, .08);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }

        .bgword span {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: opacity .5s;
        }

        .bgword span.on { opacity: 1; }

        .copy {
            position: absolute;
            left: clamp(24px, 6vw, 96px);
            top: 50%;
            transform: translateY(-48%);
            width: min(46%, 600px);
            z-index: 4;
            display: grid;
        }

        .sc {
            grid-area: 1 / 1;
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .5s, transform .7s var(--ease);
            pointer-events: none;
        }

        .sc.on {
            opacity: 1;
            transform: none;
            pointer-events: auto;
        }

        .copy .eyebrow {
            font-family: var(--serif);
            font-style: italic;
            font-size: 20px;
            color: var(--gold);
            margin-bottom: 6px;
        }

        .copy h1,
        .copy h2 {
            font-family: var(--serif);
            font-weight: 400;
            line-height: 1;
            letter-spacing: -.015em;
            font-size: clamp(44px, 6.4vw, 92px);
            margin-bottom: 18px;
        }

        .copy .sub {
            font-size: 16px;
            line-height: 1.55;
            color: var(--muted);
            max-width: 480px;
            margin-bottom: 28px;
        }

        .copy .cta-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .copy .stats {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin: 0 0 26px;
        }

        .copy .stat {
            padding: 14px 18px;
            border-radius: 18px;
            min-width: 120px;
            background: linear-gradient(150deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .03));
            border: 1px solid var(--line-hi);
        }

        .copy .stat .num {
            font-family: var(--serif);
            font-size: 34px;
            line-height: 1;
        }

        .copy .stat .lbl {
            font-size: 11.5px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-top: 6px;
        }

        .world {
            position: absolute;
            inset: 0;
            z-index: 2;
            perspective: 1500px;
            pointer-events: none;
        }

        .anchor {
            position: absolute;
            left: 66%;
            top: calc(var(--ph) * .53);
            width: 0;
            height: 0;
            transform-style: preserve-3d;
        }

        .hero {
            position: absolute;
            left: 0;
            top: 0;
            height: var(--ph);
            aspect-ratio: 864 / 1152;
            margin: calc(var(--ph) * -.5) 0 0 calc(var(--ph) * 864 / 1152 / -2);
            transform-style: preserve-3d;
            transition: transform .25s linear;
        }

        .hero img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 30px 40px rgba(0, 0, 0, .6));
        }

        .ring {
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 0;
            transform-style: preserve-3d;
            transform: translateY(calc(var(--ph) * .15)) rotateX(-12deg);
            transition: transform .25s linear;
        }

        .fc {
            --w: clamp(96px, 11vw, 170px);
            position: absolute;
            left: 0;
            top: 0;
            width: var(--w);
            aspect-ratio: 2 / 3;
            margin: calc(var(--w) * -.75) 0 0 calc(var(--w) / -2);
            padding: 6px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, .4);
            background: linear-gradient(150deg, rgba(255, 255, 255, .3), rgba(255, 255, 255, .07));
            box-shadow: 0 40px 70px rgba(0, 0, 0, .6);
            opacity: 0;
            will-change: transform, opacity;
            transform-style: preserve-3d;
            transition: opacity .6s ease;
        }

        .fc .art {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 14px;
            overflow: hidden;
            background: #1b1f3a;
        }

        .fc .art img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .fc .art::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(8, 7, 12, .8) 0%, rgba(8, 7, 12, 0) 55%);
        }

        .fc .meta {
            position: absolute;
            left: 10px;
            right: 10px;
            bottom: 10px;
            z-index: 2;
        }

        .fc b {
            display: block;
            font-family: var(--serif);
            font-weight: 400;
            font-size: clamp(13px, 1.3vw, 19px);
            line-height: 1.05;
            text-shadow: 0 2px 10px rgba(0, 0, 0, .8);
        }

        .mini {
            position: absolute;
            right: clamp(20px, 3vw, 44px);
            bottom: 76px;
            width: min(280px, 24vw);
            z-index: 6;
            display: grid;
            gap: 12px;
        }

        .mc {
            padding: 16px 18px;
            border-radius: 20px;
            background: linear-gradient(150deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .03));
            border: 1px solid var(--line-hi);
            box-shadow: 0 24px 50px rgba(0, 0, 0, .5);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .mc h3 { font-size: 14px; font-weight: 600; }
        .mc p { font-size: 12.5px; color: var(--muted); margin-top: 3px; }

        .dots {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            align-items: center;
            z-index: 7;
        }

        .dot {
            width: 6px;
            height: 6px;
            border: 0;
            padding: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, .25);
            cursor: pointer;
            transition: width .3s, background .3s;
        }

        .dot.on {
            width: 22px;
            background: var(--text);
        }

        .hint {
            position: absolute;
            bottom: 24px;
            left: clamp(24px, 6vw, 96px);
            font-size: 12.5px;
            color: var(--faint);
            letter-spacing: .08em;
            text-transform: uppercase;
            z-index: 6;
        }

        .copy .hero-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 52px;
            padding: 0 28px;
            border-radius: 999px;
            background: var(--accent);
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 12px 30px rgba(225, 29, 72, .45);
        }

        .copy .skip-link {
            display: inline-block;
            margin-top: 16px;
            font-size: 13px;
            color: var(--faint);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        @media (max-width: 860px) {
            .copy { top: 78px; transform: none; width: calc(100% - 40px); }
            .copy h1, .copy h2 { font-size: clamp(36px, 10.5vw, 54px); margin-bottom: 12px; }
            .copy .sub { font-size: 14px; margin-bottom: 16px; }
            .copy .eyebrow { font-size: 17px; }
            .copy .stats { display: none; }
            .mini, .hint { display: none; }
            .anchor { left: 50%; top: calc(var(--ph) * .69); }
            .hero {
                height: calc(var(--ph) * .62);
                margin: calc(var(--ph) * -.31) 0 0 calc(var(--ph) * .62 * 864 / 1152 / -2);
            }
        }

        /* ══════════════════════════════════════════
           PAGINATION
           ══════════════════════════════════════════ */
        .mp-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 38px;
            flex-wrap: wrap;
        }

        .mp-page-numbers {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--line);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .mp-page-btn,
        .mp-page-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--muted);
            border: 1px solid transparent;
            transition: all 0.2s var(--ease);
        }

        .mp-page-num { padding: 0 10px; }

        .mp-page-btn:hover,
        .mp-page-num:hover {
            color: var(--text);
            background: rgba(255, 255, 255, 0.09);
            border-color: var(--line-hi);
        }

        .mp-page-num.is-active {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 8px 20px rgba(225, 29, 72, 0.35);
        }

        .mp-page-btn.is-disabled {
            opacity: 0.35;
            cursor: not-allowed;
            pointer-events: none;
        }

        .mp-page-dots {
            color: var(--faint);
            padding: 0 6px;
            font-size: 13px;
        }

        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; }
        button { font-family: inherit; }

        :focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
            border-radius: 6px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        .glass {
            position: relative;
            background: linear-gradient(150deg, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0.04));
            backdrop-filter: blur(22px) saturate(1.5);
            -webkit-backdrop-filter: blur(22px) saturate(1.5);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.22),
                0 24px 50px rgba(0, 0, 0, 0.4);
        }

        .glass::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.06) 38%, rgba(255, 255, 255, 0.02) 62%, rgba(255, 255, 255, 0.26));
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
            pointer-events: none;
        }

        /* ══════════════════════════════════════════
           HERO (Feed)
           ══════════════════════════════════════════ */
        .hero-shell {
            container: hero / inline-size;
            max-width: 1480px;
            margin: 16px auto 56px;
            padding: 0 16px;
        }

        .hero-board {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            border-radius: 26px;
            background: var(--board);
            border: 1px solid var(--line);
            padding: 0 44px 52px;
        }

        .hero-backdrop {
            position: absolute;
            inset: -10% -6% 0 -6%;
            z-index: -2;
            width: 112%;
            height: 110%;
            max-width: none;
            object-fit: cover;
            filter: blur(52px) saturate(1.7);
            opacity: 0.7;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .hero-board::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(to top, var(--board) 0%, rgba(16, 15, 22, 0) 38%),
                linear-gradient(90deg, rgba(10, 9, 14, 0.6) 0%, rgba(10, 9, 14, 0.15) 60%, rgba(10, 9, 14, 0.3) 100%);
        }

        .ghosts {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .ghost {
            position: absolute;
            left: 34%;
            top: 17%;
            white-space: nowrap;
            font-weight: 900;
            font-size: clamp(110px, 17cqw, 270px);
            line-height: 1;
            letter-spacing: -0.04em;
            text-transform: uppercase;
            color: transparent;
            -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.2);
            opacity: 0;
            transform: translateX(60px);
            transition: opacity 0.7s ease, transform 1.1s var(--ease);
        }

        .ghost.is-on { opacity: 1; transform: none; }

        .board-nav,
        .hero-grid { position: relative; z-index: 1; }

        .board-nav {
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            grid-template-areas: "logo links search auth";
            align-items: center;
            gap: 12px 16px;
            padding: 20px 0 6px;
        }

        .board-logo {
            grid-area: logo;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--serif);
            font-size: 22px;
            line-height: 1;
        }

        .board-logo-img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .board-links {
            grid-area: links;
            display: flex;
            align-items: center;
            gap: 4px;
            padding-inline-start: 16px;
        }

        .board-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 40px;
            padding: 0 12px;
            border-radius: 999px;
            white-space: nowrap;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            transition: color 0.2s, background 0.2s;
        }

        .board-link:hover { color: var(--text); background: rgba(255, 255, 255, 0.09); }
        .board-link.is-current { color: var(--text); }
        .board-link.admin { color: var(--gold); }

        .bell-dot {
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--accent);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .bell-link { position: relative; padding: 0 10px; gap: 4px; color: var(--text); }
        .bell-link:hover { color: #fff; }
        .bell-link .bell-dot {
            position: absolute;
            top: 2px;
            right: 2px;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            font-size: 10px;
        }

        .board-search { grid-area: search; position: relative; min-width: 0; }

        .board-search input {
            width: 220px;
            max-width: 100%;
            height: 40px;
            padding: 0 14px 0 38px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: var(--text);
            font: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .board-search input::placeholder { color: var(--faint); }
        .board-search input:focus { border-color: rgba(255, 255, 255, 0.42); background: rgba(255, 255, 255, 0.11); }

        .board-search svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--faint);
            pointer-events: none;
            z-index: 1;
        }

        .nav-auth { grid-area: auth; justify-self: end; display: flex; align-items: center; gap: 8px; }

        .board-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .board-btn:hover { background: rgba(255, 255, 255, 0.14); }
        .board-btn.primary { background: var(--accent); border-color: transparent; color: #fff; }
        .board-btn.primary:hover { background: var(--accent-hi); }

        .profile-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            transition: background 0.2s, border-color 0.2s;
        }

        .profile-btn:hover { background: rgba(255, 255, 255, 0.15); border-color: rgba(255, 255, 255, 0.35); }

        .profile-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--accent);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            align-items: center;
            min-height: 580px;
            padding-top: 24px;
        }

        .hero-copy { grid-column: 1 / 6; grid-row: 1; position: relative; z-index: 3; }
        .hero-stage { grid-column: 4 / 10; grid-row: 1; position: relative; z-index: 1; }
        .hero-rail { grid-column: 10 / 13; grid-row: 1; position: relative; z-index: 2; padding-inline-start: 12px; }

        .stack { display: grid; }

        .stack>[data-i] {
            grid-area: 1 / 1;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease, transform 0.8s var(--ease);
        }

        .stack>[data-i].is-on { opacity: 1; pointer-events: auto; }

        .info {
            max-width: 520px;
            padding: 30px 30px 24px;
            border-radius: 26px;
        }

        .slide { transform: translateY(14px); }
        .slide.is-on { transform: none; }

        .slide-meta {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
            font-size: 14px;
            color: var(--muted);
        }

        .slide-ch {
            font-family: var(--serif);
            font-style: italic;
            font-size: 24px;
            line-height: 1;
            color: var(--gold);
        }

        .slide-ago { padding-inline-start: 14px; border-inline-start: 1px solid var(--line-hi); }

        .slide-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: clamp(32px, 4.4cqw, 60px);
            line-height: 1;
            letter-spacing: -0.015em;
            text-wrap: balance;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .slide-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            padding: 0 24px;
            border-radius: 999px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 10px 28px rgba(225, 29, 72, 0.4);
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.2s, transform 0.2s;
        }

        .hero-cta:hover { background: var(--accent-hi); }
        .hero-cta:active { transform: scale(0.98); }

        .hero-facts {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 22px;
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            font-size: 13px;
            color: var(--muted);
        }

        .hero-facts strong { color: var(--text); font-weight: 600; font-variant-numeric: tabular-nums; }

        .hero-empty { font-family: var(--serif); font-size: 36px; line-height: 1.05; }
        .hero-empty p { font-family: var(--sans); font-size: 15px; color: var(--muted); margin-top: 10px; }

        .hero-stage {
            --cw: clamp(190px, 19cqw, 300px);
            --ch: calc(var(--cw) * 1.4);
            --dz: 62px;
            --dx: 24px;
            height: calc(var(--ch) + 80px);
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1500px;
            perspective-origin: 50% 40%;
        }

        .scene-wrap { margin-inline-start: -30px; }

        .scene {
            position: relative;
            width: var(--cw);
            height: var(--ch);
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
            position: absolute;
            inset: -14px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: linear-gradient(150deg, rgba(255, 255, 255, 0.17), rgba(255, 255, 255, 0.025) 62%);
            animation: unfold 1.1s var(--ease) backwards;
        }

        .sheet-1 { transform: translate3d(var(--dx), 0, calc(var(--dz) * -1)); animation-delay: 0.1s; }
        .sheet-2 { transform: translate3d(calc(var(--dx) * 2), 0, calc(var(--dz) * -2)); animation-delay: 0.2s; opacity: 0.8; }
        .sheet-3 { transform: translate3d(calc(var(--dx) * 3), 0, calc(var(--dz) * -3)); animation-delay: 0.3s; opacity: 0.55; }

        @keyframes unfold { from { transform: translate3d(0, 0, 0); opacity: 0; } }

        .cover-frame {
            position: absolute;
            inset: 0;
            padding: 8px;
            border-radius: 28px;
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
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: radial-gradient(circle at var(--gx, 22%) var(--gy, 8%), rgba(255, 255, 255, 0.3), transparent 46%);
        }

        .layers {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 21px;
            overflow: hidden;
            background: var(--surface);
        }

        .layers>[data-i] {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: translateX(34px) scale(1.04);
            transition: opacity 0.6s ease, transform 1s var(--ease);
        }

        .layers>[data-i].is-on { opacity: 1; transform: none; }
        .layers img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .layers>[data-i]::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: linear-gradient(to top, rgba(8, 7, 12, 0.5) 0%, rgba(8, 7, 12, 0) 36%);
        }

        .cover-link { position: absolute; inset: 0; z-index: 2; display: block; }
        .cover-link:focus-visible { outline-offset: -4px; border-radius: 21px; }

        .deck-track { position: absolute; top: 10px; right: 10px; z-index: 5; }

        .deck-track-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 0;
            background: none;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .deck-track-btn span {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(10, 9, 14, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.32);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, border-color 0.2s;
        }

        .deck-track-btn:hover span,
        .deck-track-btn.is-tracked span { background: var(--accent); border-color: var(--accent); }

        .chips { position: absolute; right: -30px; bottom: 54px; transform: translateZ(70px); pointer-events: none; }
        .chips>[data-i] { transform: translateX(16px); }
        .chips>[data-i].is-on { transform: none; }

        .chip {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.38);
            background: rgba(16, 15, 22, 0.66);
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .chip b { font-family: var(--serif); font-style: italic; font-weight: 400; font-size: 20px; color: var(--gold); margin-inline-start: 4px; }

        .placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--faint);
            font-size: 13px;
        }

        .rail-title { font-size: 14px; font-weight: 600; color: var(--muted); margin-bottom: 12px; }
        .rail { display: flex; flex-direction: column; gap: 12px; }
        .mini { border-radius: 20px; padding: 10px; }
        .mitem { position: relative; display: flex; align-items: center; gap: 13px; min-height: 84px; padding-inline-end: 38px; }

        .mini-thumb {
            width: 52px;
            height: 72px;
            border-radius: 10px;
            overflow: hidden;
            background: var(--surface);
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.22);
        }

        .mini-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .mini-info { min-width: 0; }

        .mini-title {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .mini-sub { margin-top: 2px; font-size: 12.5px; color: var(--muted); }

        .mini-go {
            position: absolute;
            inset: -4px;
            z-index: 1;
            border: 0;
            background: none;
            border-radius: 16px;
            cursor: pointer;
        }

        .mini-go:hover { background: rgba(255, 255, 255, 0.06); }
        .mini-track { position: absolute; top: -4px; right: -6px; z-index: 2; }

        .mini-track-btn {
            width: 44px;
            height: 44px;
            border: 0;
            background: none;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .mini-track-btn span {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(10, 9, 14, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, border-color 0.2s;
        }

        .mini-track-btn:hover span,
        .mini-track-btn.is-tracked span { background: var(--accent); border-color: var(--accent); }

        .hero-controls { display: flex; align-items: center; gap: 8px; margin-top: 18px; }

        .hero-arrow {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .hero-arrow:hover { background: rgba(255, 255, 255, 0.16); }
        .hero-dots { display: flex; margin-inline-start: 4px; }

        .hero-dot {
            position: relative;
            width: 22px;
            height: 44px;
            border: 0;
            background: none;
            cursor: pointer;
        }

        .hero-dot::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.34);
            transform: translate(-50%, -50%);
            transition: width 0.3s var(--ease), background 0.3s;
        }

        .hero-dot.is-active::before { width: 22px; background: var(--text); }
        .hero-count { margin-inline-start: 4px; font-size: 13px; color: var(--muted); font-variant-numeric: tabular-nums; }

        @container hero (max-width: 980px) {
            .hero-board { padding: 0 28px 34px; }
            .hero-grid { min-height: 0; row-gap: 22px; }
            .hero-copy { grid-column: 1 / 8; }
            .hero-stage { grid-column: 6 / 13; }
            .hero-rail { grid-column: 1 / -1; grid-row: 2; padding-inline-start: 0; }
            .rail { flex-direction: row; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding-bottom: 2px; }
            .rail::-webkit-scrollbar { display: none; }
            .mini { flex: 0 0 min(320px, 80%); scroll-snap-align: start; }
            .ghost { left: 44%; }
        }

        @container hero (max-width: 760px) {
            .hero-grid { grid-template-columns: minmax(0, 1fr); row-gap: 0; padding-top: 14px; }
            .hero-copy, .hero-stage, .hero-rail { grid-column: 1; }
            .hero-stage { grid-row: 1; --cw: clamp(180px, 46cqw, 250px); --dz: 40px; --dx: 16px; height: calc(var(--ch) + 56px); }
            .hero-copy { grid-row: 2; margin-top: -34px; }
            .hero-rail { grid-row: 3; margin-top: 20px; }
            .scene-wrap { margin-inline-start: 0; }
            .info { max-width: none; padding: 22px 20px 18px; border-radius: 22px; }
            .slide-title { font-size: clamp(30px, 8.4cqw, 48px); margin-bottom: 18px; }
            .chips { right: -14px; bottom: 40px; }
            .ghost { left: 8%; top: 20%; font-size: clamp(90px, 34cqw, 190px); }
        }

        @container hero (max-width: 640px) {
            .hero-board { padding: 0 16px 24px; border-radius: 22px; }
            .board-nav { grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "logo auth" "search links"; padding-top: 16px; }
            .board-links { padding-inline-start: 0; }
            .board-search input { width: 100%; }
            .board-btn { padding: 0 14px; }
            .slide-meta { margin-bottom: 8px; }
            .slide-ch { font-size: 22px; }
            .hero-cta { height: 46px; }
            .hero-facts { margin-top: 16px; padding-top: 12px; }
            .mini { flex-basis: 84%; padding: 8px; }
            .mitem { min-height: 64px; gap: 11px; }
            .mini-thumb { width: 38px; height: 54px; border-radius: 7px; }
            .mini-title { font-size: 13.5px; }
            .mini-sub { font-size: 12px; margin-top: 1px; }
            .hero-controls { margin-top: 12px; }
        }

        /* ══════════════════════════════════════════
           CONTENT BELOW
           ══════════════════════════════════════════ */
        .container { max-width: 1480px; margin: 0 auto; padding: 0 16px; }
        .section { margin-bottom: 56px; }

        .section-bar {
            position: relative;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 14px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--line);
        }

        .section-bar::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 56px;
            height: 2px;
            background: var(--accent);
        }

        .section-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: 32px;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }

        .section-meta { font-size: 13px; color: var(--muted); }

        .rank-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
            gap: 14px;
        }

        .rank-row {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border-radius: 20px;
        }

        .rank-num {
            position: absolute;
            right: 10px;
            bottom: -22px;
            z-index: 0;
            font-weight: 900;
            font-size: 104px;
            line-height: 1;
            letter-spacing: -0.05em;
            color: transparent;
            -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.13);
            pointer-events: none;
            font-variant-numeric: tabular-nums;
        }

        .rank-row:nth-child(-n+3) .rank-num { -webkit-text-stroke-color: rgba(245, 196, 81, 0.55); }
        .rank-row:nth-child(-n+3) .rank-thumb { width: 60px; height: 84px; }

        .rank-thumb,
        .rank-info,
        .rank-row form { position: relative; z-index: 1; }

        .rank-thumb {
            width: 52px;
            height: 72px;
            border-radius: 10px;
            overflow: hidden;
            background: var(--surface);
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
        }

        .rank-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .rank-info { min-width: 0; flex: 1; }

        .rank-title {
            font-size: 14.5px;
            font-weight: 600;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .rank-title:hover { color: var(--accent-hi); }
        .rank-meta { font-size: 12.5px; color: var(--muted); margin-top: 2px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 156px), 1fr));
            gap: 26px 14px;
            align-items: stretch;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: 100%;
        }

        .poster { position: relative; transition: transform 0.45s var(--ease), filter 0.45s ease; }

        .cover {
            position: relative;
            display: block;
            aspect-ratio: 3 / 4.2;
            overflow: hidden;
            border-radius: 14px;
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 14px 30px rgba(0, 0, 0, 0.45);
            transition: box-shadow 0.45s ease, border-color 0.45s;
        }

        .cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.7s var(--ease);
        }

        .cover::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                linear-gradient(to top, rgba(8, 7, 12, 0.72) 0%, rgba(8, 7, 12, 0) 38%),
                linear-gradient(135deg, rgba(255, 255, 255, 0.14), transparent 34%);
        }

        @media (hover: hover) {
            .card:hover .poster { transform: perspective(900px) rotateX(3deg) rotateY(-6deg) translateY(-7px) scale(1.02); }
            .card:hover .cover {
                border-color: rgba(255, 255, 255, 0.4);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 30px 50px rgba(0, 0, 0, 0.6), 0 12px 40px rgba(225, 29, 72, 0.28);
            }
            .card:hover .cover img { transform: scale(1.06); }
            .card:hover .card-title { color: var(--accent-hi); }
        }

        .chapter-pill {
            position: absolute;
            left: 8px;
            bottom: 8px;
            z-index: 1;
            padding: 3px 9px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-size: 12px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .badge-fresh {
            position: absolute;
            left: 8px;
            top: 8px;
            z-index: 1;
            padding: 2px 9px;
            border-radius: 8px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }

        .track-form { position: absolute; top: 6px; right: 6px; z-index: 3; }

        .track-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 0;
            background: transparent;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .track-btn span {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.34);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, border-color 0.2s;
        }

        .track-off:hover span { background: var(--accent); border-color: var(--accent); }
        .track-on span { background: var(--accent); border-color: var(--accent); }
        .rank-row .track-btn { flex-shrink: 0; }
        .rank-row .track-btn span { background: rgba(255, 255, 255, 0.1); }
        .rank-row .track-off:hover span { background: var(--accent); }

        .card-title {
            margin-top: 12px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.35;
            min-height: calc(1.35em * 2);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }

        .card-ago { margin-top: 3px; font-size: 12.5px; color: var(--faint); min-height: 1.2em; }

        .empty-state {
            grid-column: 1 / -1;
            padding: 64px 24px;
            text-align: center;
            border: 1px dashed var(--line-hi);
            border-radius: 16px;
            color: var(--muted);
        }

        .empty-state strong { display: block; color: var(--text); font-size: 16px; margin-bottom: 6px; }
        .empty-state a { display: inline-block; margin-top: 14px; color: var(--text); text-decoration: underline; text-underline-offset: 3px; }
        .default-pagination { margin-top: 44px; display: flex; justify-content: center; }

        .pbar {
            margin-top: auto;
            padding-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-height: 32px;
        }

        .pbar-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
            font-variant-numeric: tabular-nums;
            min-height: 18px;
        }

        .pbar-track {
            flex: 1;
            height: 4px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
            position: relative;
        }

        .pbar-fill {
            position: absolute;
            inset: 0 auto 0 0;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--accent), var(--accent-hi));
            transition: width 0.4s var(--ease);
        }

        .pbar-status { font-size: 11px; font-weight: 600; white-space: nowrap; }
        .pbar-status.ok { color: var(--ok); }
        .pbar-status.dim { color: var(--accent-hi); }
        .pbar-status.mute { color: var(--faint); font-weight: 500; }

        .pbar-edit {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            border-radius: 6px;
            border: 0;
            background: transparent;
            color: var(--faint);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s, background 0.2s;
            font-size: 11px;
            padding: 0;
        }

        .pbar-edit:hover { color: var(--text); background: rgba(255, 255, 255, 0.09); }
        .pbar--row { margin-top: 6px; gap: 4px; }
        .pbar--row .pbar-row { font-size: 11.5px; }

        .progress-modal {
            position: fixed;
            inset: 0;
            z-index: 200;
            background: rgba(4, 4, 7, 0.74);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .progress-modal.is-open { display: flex; }

        .progress-modal-card {
            width: 100%;
            max-width: 400px;
            border-radius: 22px;
            padding: 26px;
            background: linear-gradient(150deg, rgba(40, 38, 52, 0.94), rgba(20, 19, 28, 0.96));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 30px 80px rgba(0, 0, 0, 0.8);
        }

        .progress-modal-title { font-family: var(--serif); font-weight: 400; font-size: 26px; line-height: 1.1; margin-bottom: 6px; }
        .progress-modal-sub { font-size: 14px; color: var(--muted); margin-bottom: 18px; }

        .progress-input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.06);
            color: var(--text);
            font-size: 16px;
            font-family: inherit;
            outline: none;
            margin-bottom: 6px;
        }

        .progress-input:focus { border-color: var(--accent); }
        .progress-hint { font-size: 12.5px; color: var(--faint); margin-bottom: 18px; }
        .progress-modal-actions { display: flex; justify-content: flex-end; gap: 8px; }

        .progress-btn-ghost,
        .progress-btn-primary {
            height: 44px;
            padding: 0 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .progress-btn-ghost { border: 1px solid var(--line-hi); background: transparent; color: var(--text); }
        .progress-btn-ghost:hover { background: rgba(255, 255, 255, 0.08); }
        .progress-btn-primary { border: 0; background: var(--accent); color: #fff; }
        .progress-btn-primary:hover { background: var(--accent-hi); }

        .visit-toast {
            position: fixed;
            left: 50%;
            bottom: 22px;
            transform: translateX(-50%);
            z-index: 150;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 999px;
            font-size: 13.5px;
            background: linear-gradient(150deg, rgba(40, 38, 52, 0.97), rgba(18, 17, 26, 0.98));
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            white-space: nowrap;
            max-width: calc(100vw - 32px);
        }

        .visit-toast a { color: var(--accent-hi); font-weight: 600; }
        .visit-toast button {
            border: 0;
            background: none;
            color: var(--muted);
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            padding: 0 2px;
        }

        @media (min-width: 700px) {
            .container { padding: 0 24px; }
            .hero-shell { padding: 0 20px; margin-top: 18px; }
            .grid { grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 32px 20px; align-items: stretch; }
            .section-title { font-size: 38px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition-duration: 0.01ms !important; }
        }
    </style>

<style id="manhwadeck-motion-v2">
/* =========================================================
   MANHWADECK FEED MOTION — V2
   Progressive enhancement: content remains visible without JS.
   ========================================================= */
:root {
    --motion-fast: 180ms;
    --motion-base: 420ms;
    --motion-slow: 760ms;
    --motion-ease: cubic-bezier(.22, 1, .36, 1);
}
html { scroll-padding-top: 24px; }
body { isolation: isolate; }

/* A quiet scroll-progress indicator, not a loading bar. */
#md-scroll-progress {
    position: fixed;
    inset: 0 auto auto 0;
    width: 100%;
    height: 2px;
    z-index: 999;
    pointer-events: none;
    transform: scaleX(0);
    transform-origin: left center;
    background: linear-gradient(90deg, var(--accent), var(--gold));
    box-shadow: 0 0 14px rgba(225,29,72,.35);
    will-change: transform;
}

/* Feed board gets a little depth without turning into a floating dashboard. */
.hero-board {
    transform: translateZ(0);
    transition: border-color .5s ease, box-shadow .7s var(--motion-ease);
}
.hero-board::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    opacity: 0;
    background: radial-gradient(
        620px circle at var(--pointer-x, 50%) var(--pointer-y, 35%),
        rgba(255,255,255,.075), transparent 58%
    );
    transition: opacity .45s ease;
}
@media (hover:hover) and (pointer:fine) {
    .hero-board:hover::after { opacity: 1; }
}
.board-nav, .hero-grid { z-index: 2; }
.ghost { will-change: transform, opacity; }

/* A more physical cover stack: subtle idle movement + crisp state changes. */
.scene {
    transform: rotateX(var(--rx, 5deg)) rotateY(var(--ry, -18deg)) translateZ(0);
    transform-origin: 50% 55%;
    will-change: transform;
}
.hero-stage.is-floating .scene {
    animation: md-cover-float 6.8s ease-in-out infinite;
}
@keyframes md-cover-float {
    0%, 100% { translate: 0 0; }
    50% { translate: 0 -9px; }
}
.sheet { transition: transform .8s var(--motion-ease), opacity .8s ease; }
.cover-frame { transform: translateZ(1px); }
.layers>[data-i] {
    will-change: opacity, transform;
    backface-visibility: hidden;
}
.layers>[data-i].is-on {
    animation: md-cover-arrive .9s var(--motion-ease) both;
}
@keyframes md-cover-arrive {
    from { filter: saturate(.7); }
    to { filter: saturate(1); }
}
.chip { transition: transform .45s var(--motion-ease), background .3s ease; }
.chips>[data-i].is-on .chip { animation: md-chip-in .55s var(--motion-ease) both; }
@keyframes md-chip-in {
    from { opacity: 0; transform: translate3d(12px, 8px, 0) scale(.96); }
    to { opacity: 1; transform: none; }
}

/* Hero copy and cover switch as one composed scene. */
.slide.is-on {
    animation: md-copy-in .72s var(--motion-ease) both;
}
@keyframes md-copy-in {
    from { opacity: 0; transform: translate3d(0, 18px, 0); filter: blur(4px); }
    to { opacity: 1; transform: none; filter: blur(0); }
}
.hero-backdrop { will-change: opacity, transform; }
.hero-rail .mini {
    transition: transform .5s var(--motion-ease), border-color .35s ease, background .35s ease;
}
@media (hover:hover) {
    .hero-rail .mini:hover {
        transform: translateY(-4px);
        border-color: rgba(255,255,255,.28);
    }
}

/* Scroll reveal: activated only after the observer is ready. */
.md-motion-ready [data-reveal] {
    opacity: 0;
    transform: translate3d(0, 24px, 0);
    filter: blur(3px);
    transition:
        opacity .72s ease,
        transform .9s var(--motion-ease),
        filter .72s ease;
    transition-delay: var(--reveal-delay, 0ms);
    will-change: opacity, transform;
}
.md-motion-ready [data-reveal].is-revealed {
    opacity: 1;
    transform: none;
    filter: none;
}
.md-motion-ready [data-reveal="card"] {
    transform: translate3d(0, 30px, 0) scale(.975);
}
.md-motion-ready [data-reveal="card"].is-revealed {
    transform: none;
}
.md-motion-ready [data-reveal="rank"] {
    transform: translate3d(-18px, 10px, 0);
}
.md-motion-ready [data-reveal="rank"].is-revealed {
    transform: none;
}

/* Poster response is restrained and springy rather than a large generic zoom. */
.poster {
    transform-origin: 50% 65%;
    will-change: transform;
}
@media (hover:hover) and (pointer:fine) {
    .card:hover .poster {
        transform: perspective(1000px) rotateX(2deg) rotateY(-3deg) translate3d(0,-6px,0);
    }
    .card:hover .cover img { transform: scale(1.045); }
}
.cover img { backface-visibility: hidden; }
.track-btn span, .deck-track-btn span, .mini-track-btn span {
    transition: transform .35s var(--motion-ease), background .2s ease, border-color .2s ease;
}
.track-btn:active span, .deck-track-btn:active span, .mini-track-btn:active span {
    transform: scale(.88);
}

/* Section headings get a short underline sweep on reveal. */
.section-bar::after {
    transform: scaleX(.35);
    transform-origin: left center;
    transition: transform .8s var(--motion-ease);
}
.section-bar.is-revealed::after { transform: scaleX(1); }

/* Modals and toast use the same motion language. */
.progress-modal.is-open { animation: md-overlay-in .22s ease both; }
.progress-modal-card {
    animation: md-modal-in .48s var(--motion-ease) both;
}
@keyframes md-overlay-in { from { opacity: 0; } to { opacity: 1; } }
@keyframes md-modal-in {
    from { opacity: 0; transform: translateY(18px) scale(.97); }
    to { opacity: 1; transform: none; }
}
.visit-toast {
    animation: md-toast-in .65s var(--motion-ease) both;
}
@keyframes md-toast-in {
    from { opacity: 0; transform: translate(-50%, 18px) scale(.98); }
    to { opacity: 1; transform: translate(-50%, 0) scale(1); }
}

/* Mobile: keep movement smaller and avoid scroll-jank. */
@media (max-width: 760px) {
    .hero-stage.is-floating .scene { animation-duration: 8s; }
    .md-motion-ready [data-reveal] { transform: translate3d(0,16px,0); filter: none; }
    .md-motion-ready [data-reveal="card"] { transform: translate3d(0,20px,0) scale(.985); }
}
@media (prefers-reduced-motion: reduce) {
    #md-scroll-progress { display: none; }
    .hero-stage.is-floating .scene,
    .layers>[data-i].is-on,
    .chips>[data-i].is-on .chip,
    .slide.is-on,
    .visit-toast,
    .progress-modal,
    .progress-modal-card { animation: none !important; }
    .md-motion-ready [data-reveal],
    .md-motion-ready [data-reveal="card"],
    .md-motion-ready [data-reveal="rank"] {
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
        transition: none !important;
    }
}
</style>

</head>

<body>

    {{-- ══════════════════════════════════════════════════════════════
         V8 GUEST INTRO — only guests see this. Logged-in users skip.
         Character image: public/images/intro-character.webp
         ══════════════════════════════════════════════════════════════ --}}
    @guest
        @php
            $introCards = [
                ['img' => 'https://arenascan.com/wp-content/uploads/2025/06/Becoming-The-Villains-Family.jpg', 'title' => 'Becoming The Villain’s Family'],
                ['img' => 'https://arenascan.com/wp-content/uploads/2025/07/750146c1-09f7-437e-9f25-079b7c3deab4.jpg', 'title' => 'Another Typical Fantasy Romance'],
                ['img' => 'https://arenascan.com/wp-content/uploads/2025/09/9bb73a0c-c8e4-464b-aae6-23fe5444d998.webp', 'title' => 'Your Highness, This Is Just a Novel'],
                ['img' => 'https://arenascan.com/wp-content/uploads/2025/06/Becoming-The-Villains-Family.jpg', 'title' => 'The Wind Mage'],
            ];
        @endphp

        <section class="flow" id="flow" aria-label="Introduction to ManhwaDeck">
            <div class="stage" id="stage" data-scene="0">
                <div class="bgword" aria-hidden="true" id="bgword">
                    <span class="on" data-bg="0">MANHWADECK</span>
                    <span data-bg="1">TRACK</span>
                    <span data-bg="2">ALERTS</span>
                    <span data-bg="3">STATS</span>
                    <span data-bg="4">JOIN</span>
                </div>

                <div class="copy" id="copy">
                    <div class="sc on" data-sc="0">
                        <p class="eyebrow">Track · Read · Never miss</p>
                        <h1>Your manhwa deck,<br>always up to date.</h1>
                        <p class="sub">A reading list, progress tracker, and new-chapter alerts — built for readers who follow dozens of series.</p>
                    </div>

                    <div class="sc" data-sc="1">
                        <p class="eyebrow">Your library</p>
                        <h2>Track every series in one deck.</h2>
                        <p class="sub">Reading list · progress · favorites — all in one place.</p>
                    </div>

                    <div class="sc" data-sc="2">
                        <p class="eyebrow">Automated</p>
                        <h2>New chapters, automatically.</h2>
                        <p class="sub">A Python scraper runs on GitHub Actions and posts updates to a protected API.</p>
                    </div>

                    <div class="sc" data-sc="3">
                        <p class="eyebrow">Built for readers</p>
                        <h2>276 series. Tracked automatically.</h2>
                        <div class="stats">
                            <div class="stat"><div class="num">276</div><div class="lbl">Series in catalog</div></div>
                            <div class="stat"><div class="num" style="color:var(--ok)">100%</div><div class="lbl">Auto-scraped</div></div>
                            <div class="stat"><div class="num" style="color:var(--gold)">6h</div><div class="lbl">Update schedule</div></div>
                        </div>
                        <p class="sub">Laravel · Python · Neon Postgres · GitHub Actions · protected REST API.</p>
                    </div>

                    <div class="sc" data-sc="4">
                        <p class="eyebrow">Ready when you are</p>
                        <h2>Build your deck.</h2>
                        <p class="sub">Join free, track your first series, and get notified when a new chapter drops.</p>
                        <div class="cta-row">
                            <a href="{{ route('register') }}" class="hero-cta">Join ManhwaDeck</a>
                            <a href="{{ route('login') }}" class="board-btn" style="height:52px;padding:0 26px;">Log in</a>
                        </div>
                        <a href="#feedAnchor" class="skip-link">Skip intro and browse the feed ↓</a>
                    </div>
                </div>

                <div class="world">
                    <div class="anchor">
                        <div class="hero" id="hero">
                            <img src="{{ asset('images/intro-character.webp') }}"
                                 alt="Manhwa character"
                                 onerror="this.style.opacity='0'">
                        </div>
                        <div class="ring" id="ring">
                            @foreach ($introCards as $idx => $card)
                                <div class="fc" data-i="{{ $idx }}">
                                    <div class="art">
                                        <img src="{{ $card['img'] }}" alt="" referrerpolicy="no-referrer">
                                        <div class="meta"><b>{{ $card['title'] }}</b></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mini" aria-hidden="true">
                    <div class="mc">
                        <h3>Becoming The Villain’s Family</h3>
                        <p>Chapter 189 · 11 hours ago</p>
                    </div>
                    <div class="mc">
                        <h3>Your Highness, This Is Just a Novel</h3>
                        <p>Chapter 33 · 11 hours ago</p>
                    </div>
                </div>

                <p class="hint">Scroll ↓</p>
                <div class="dots" id="dots" role="group" aria-label="Intro steps"></div>
            </div>
        </section>
    @endguest

    {{-- ── VISIT / LOGIN NOTIFICATION TOAST ── --}}
    @auth
        @php $visitUnseen = auth()->user()->unseenChapterCount(); @endphp
        @if ($visitUnseen > 0)
            <div class="visit-toast glass" id="visitToast" role="status">
                <span>
                    You have <strong>{{ $visitUnseen }}</strong>
                    {{ $visitUnseen === 1 ? 'new chapter' : 'new chapters' }} on your list.
                </span>
                <a href="{{ route('tracking.index', ['filter' => 'new']) }}">View</a>
                <button type="button" id="visitToastClose" aria-label="Dismiss">×</button>
            </div>
        @endif
    @endauth

    @php
        $first = $newTitles->first() ?? null;
        $stack = $newTitles->take(6)->values();
        $count = $stack->count();

        $fmtCh = fn($v) => $v !== null ? rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') : null;

        $userTrackingMap = [];
        if (auth()->check()) {
            $ids = $manhwas->pluck('id')->all();
            $rows = \App\Models\UserTracking::where('user_id', auth()->id())->whereIn('manhwa_id', $ids)->get();
            foreach ($rows as $r) {
                $userTrackingMap[$r->manhwa_id] = $r;
            }
        }

        $heroTrackMap = [];
        if (auth()->check()) {
            $heroIds = $stack->pluck('id')->all();
            if (!empty($heroIds)) {
                $heroRows = \App\Models\UserTracking::where('user_id', auth()->id())
                    ->whereIn('manhwa_id', $heroIds)
                    ->get();
                foreach ($heroRows as $r) {
                    $heroTrackMap[$r->manhwa_id] = $r;
                }
            }
        }
    @endphp

    <div id="feedAnchor"></div>

    <section class="hero-shell">
        <div class="hero-board" id="heroBoard">

            @if ($first && $first->cover_url)
                <img class="hero-backdrop" id="heroBackdrop" src="{{ $first->cover_url }}" alt=""
                    aria-hidden="true" referrerpolicy="no-referrer">
            @endif

            @if ($count > 0)
                <div class="ghosts stack" aria-hidden="true" data-slot="0">
                    @foreach ($stack as $i => $m)
                        <span class="ghost {{ $i === 0 ? 'is-on' : '' }}"
                            data-i="{{ $i }}">{{ $m->title }}</span>
                    @endforeach
                </div>
            @endif

            {{-- NAV --}}
            <nav class="board-nav" aria-label="Main">
                <a href="{{ route('feed') }}" class="board-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="ManhwaDeck" class="board-logo-img">
                    <span>ManhwaDeck</span>
                </a>

                <div class="board-links">
                    @auth
                        @php $unseenCount = auth()->user()->unseenChapterCount(); @endphp

                        <a href="{{ route('tracking.index', ['filter' => 'new']) }}" class="board-link bell-link"
                            aria-label="New chapter notifications{{ $unseenCount > 0 ? ' (' . $unseenCount . ' unread)' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                            @if ($unseenCount > 0)
                                <span class="bell-dot" aria-label="{{ $unseenCount }} unread chapters">
                                    {{ $unseenCount > 99 ? '99+' : $unseenCount }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('tracking.index') }}" class="board-link">My list</a>

                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="board-link admin">Admin</a>
                        @endif
                    @endauth
                </div>

                <form method="get" action="{{ route('feed') }}" class="board-search" role="search">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Search titles"
                        aria-label="Search titles">
                </form>

                <div class="nav-auth">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="profile-btn" title="Profile" aria-label="Profile">
                            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </a>

                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="board-btn">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="board-btn">Log in</a>
                        <a href="{{ route('register') }}" class="board-btn primary">Join</a>
                    @endauth
                </div>
            </nav>

            <h1 class="sr-only">New series</h1>

            <div class="hero-grid">

                <div class="hero-copy">
                    <div class="info glass">
                        <div class="stack" data-slot="0" id="slides">
                            @foreach ($stack as $i => $m)
                                @php
                                    $ch = $fmtCh($m->latest_chapter);
                                @endphp
                                <article class="slide {{ $i === 0 ? 'is-on' : '' }}" data-i="{{ $i }}"
                                    @if ($i > 0) inert @endif>
                                    <p class="slide-meta">
                                        @if ($ch)
                                            <span class="slide-ch">Chapter {{ $ch }}</span>
                                        @endif
                                        <span class="slide-ago">{{ $m->ago }}</span>
                                    </p>

                                    <h2 class="slide-title">{{ $m->title }}</h2>

                                    <div class="slide-actions">
                                        <a href="{{ $m->series_url ?: '#' }}" target="_blank" rel="noopener"
                                            class="hero-cta">
                                            {{ $ch ? 'Read chapter ' . $ch : 'Start reading' }}
                                        </a>
                                    </div>
                                </article>
                            @endforeach

                            @if ($stack->isEmpty())
                                <div class="hero-empty">
                                    No new series yet
                                    <p>New titles will show up here as soon as they are published.</p>
                                </div>
                            @endif
                        </div>

                        <p class="hero-facts">
                            <span><strong>{{ $newTitles->count() }}</strong> series</span>
                        </p>
                    </div>
                </div>

                @if ($count > 0)
                    <div class="hero-stage" id="stage">
                        <div class="scene-wrap">
                            <div class="scene" id="scene">
                                <div class="sheet sheet-3 edge"></div>
                                <div class="sheet sheet-2 edge"></div>
                                <div class="sheet sheet-1 edge"></div>

                                <div class="cover-frame">
                                    <div class="layers" data-slot="0">
                                        @foreach ($stack as $i => $m)
                                            @php
                                                $isHeroTracked = isset($heroTrackMap[$m->id]);
                                            @endphp
                                            <div class="{{ $i === 0 ? 'is-on' : '' }}" data-i="{{ $i }}"
                                                @if ($i > 0) inert @endif>
                                                @if ($m->cover_url)
                                                    <img src="{{ $m->cover_url }}" alt=""
                                                        referrerpolicy="no-referrer"
                                                        @if ($i > 0) loading="lazy" @endif>
                                                @else
                                                    <div class="placeholder">No cover</div>
                                                @endif

                                                @auth
                                                    <div class="deck-track" onclick="event.stopPropagation();">
                                                        @if ($isHeroTracked)
                                                            <form method="post"
                                                                action="{{ route('tracking.untrack', $m) }}">
                                                                @csrf @method('delete')
                                                                <button type="submit" class="deck-track-btn is-tracked"
                                                                    aria-label="Stop tracking {{ $m->title }}">
                                                                    <span><svg width="14" height="14"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2.5"
                                                                            aria-hidden="true">
                                                                            <path d="M5 12.5l4.5 4.5L19 7.5" />
                                                                        </svg></span>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form method="post"
                                                                action="{{ route('tracking.track', $m) }}">
                                                                @csrf
                                                                <button type="submit" class="deck-track-btn"
                                                                    aria-label="Track {{ $m->title }}">
                                                                    <span><svg width="14" height="14"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2.5"
                                                                            aria-hidden="true">
                                                                            <path d="M12 5v14M5 12h14" />
                                                                        </svg></span>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @endauth

                                                <a class="cover-link" href="{{ $m->series_url ?: '#' }}"
                                                    target="_blank" rel="noopener"
                                                    aria-label="Open {{ $m->title }}"></a>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="chips stack" data-slot="0" aria-hidden="true">
                                        @foreach ($stack as $i => $m)
                                            @php $ch = $fmtCh($m->latest_chapter); @endphp
                                            <div class="{{ $i === 0 ? 'is-on' : '' }}" data-i="{{ $i }}">
                                                <span class="chip">
                                                    @if ($ch)
                                                        Chapter <b>{{ $ch }}</b>
                                                    @else
                                                        New series
                                                    @endif
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($count > 1)
                    <aside class="hero-rail">
                        <h2 class="rail-title">Up next</h2>
                        <div class="rail">
                            @foreach ([1, 2] as $slot)
                                @if ($slot < $count)
                                    <div class="mini glass">
                                        <div class="stack" data-slot="{{ $slot }}">
                                            @foreach ($stack as $i => $m)
                                                @php
                                                    $on = $i === $slot;
                                                    $isHeroTracked = isset($heroTrackMap[$m->id]);
                                                @endphp
                                                <div class="mitem {{ $on ? 'is-on' : '' }}"
                                                    data-i="{{ $i }}"
                                                    @if (!$on) inert @endif>
                                                    <div class="mini-thumb">
                                                        @if ($m->cover_url)
                                                            <img src="{{ $m->cover_url }}" alt=""
                                                                referrerpolicy="no-referrer"
                                                                @if (!$on) loading="lazy" @endif>
                                                        @endif
                                                    </div>
                                                    <div class="mini-info">
                                                        <div class="mini-title">{{ $m->title }}</div>
                                                        <div class="mini-sub">{{ $m->ago }}</div>
                                                    </div>

                                                    <button type="button" class="mini-go"
                                                        data-go="{{ $i }}"
                                                        aria-label="Show {{ $m->title }}"></button>

                                                    @auth
                                                        <div class="mini-track">
                                                            @if ($isHeroTracked)
                                                                <form method="post"
                                                                    action="{{ route('tracking.untrack', $m) }}">
                                                                    @csrf @method('delete')
                                                                    <button type="submit"
                                                                        class="mini-track-btn is-tracked"
                                                                        aria-label="Stop tracking {{ $m->title }}">
                                                                        <span><svg width="13" height="13"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2.5"
                                                                                aria-hidden="true">
                                                                                <path d="M5 12.5l4.5 4.5L19 7.5" />
                                                                            </svg></span>
                                                                    </button>
                                                                </form>
                                                            @else
                                                                <form method="post"
                                                                    action="{{ route('tracking.track', $m) }}">
                                                                    @csrf
                                                                    <button type="submit" class="mini-track-btn"
                                                                        aria-label="Track {{ $m->title }}">
                                                                        <span><svg width="13" height="13"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2.5"
                                                                                aria-hidden="true">
                                                                                <path d="M12 5v14M5 12h14" />
                                                                            </svg></span>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    @endauth
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="hero-controls">
                            <button type="button" class="hero-arrow" id="heroPrev" aria-label="Previous series">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M15 18l-6-6 6-6" />
                                </svg>
                            </button>
                            <button type="button" class="hero-arrow" id="heroNext" aria-label="Next series">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M9 18l6-6-6-6" />
                                </svg>
                            </button>
                            <div class="hero-dots" id="heroDots">
                                @foreach ($stack as $idx => $m)
                                    <button type="button" class="hero-dot {{ $idx === 0 ? 'is-active' : '' }}"
                                        data-dot="{{ $idx }}"
                                        aria-label="Show {{ $m->title }}"></button>
                                @endforeach
                            </div>
                            <span class="hero-count"><span id="heroNow">1</span> / {{ $count }}</span>
                        </div>
                    </aside>
                @endif

            </div>
        </div>
    </section>

    <main class="container">

        {{-- ── MOST TRACKED ── --}}
        @if (isset($popular) && $popular->isNotEmpty())
            <section class="section" aria-labelledby="popular-h">
                <div class="section-bar">
                    <h2 class="section-title" id="popular-h">Most tracked</h2>
                    <span class="section-meta">{{ $popular->count() }} titles</span>
                </div>

                <div class="rank-list">
                    @foreach ($popular as $idx => $m)
                        @php
                            $trackingRow = $userTrackingMap[$m->id] ?? null;
                        @endphp
                        <div class="rank-row glass">
                            <div class="rank-num" aria-hidden="true">{{ $idx + 1 }}</div>

                            <a href="{{ $m->series_url ?: '#' }}" target="_blank" rel="noopener" class="rank-thumb"
                                tabindex="-1" aria-hidden="true">
                                @if ($m->cover_url)
                                    <img src="{{ $m->cover_url }}" alt="" loading="lazy"
                                        referrerpolicy="no-referrer" onerror="this.style.display='none';">
                                @endif
                            </a>

                            <div class="rank-info">
                                <a href="{{ $m->series_url ?: '#' }}" target="_blank" rel="noopener"
                                    class="rank-title">
                                    {{ $m->title }}
                                </a>
                                <div class="rank-meta">{{ $m->trackers_count }} tracking</div>

                                @if ($trackingRow)
                                    @php
                                        $latestCh = (float) ($m->latest_chapter ?? 0);
                                        $readCh = (float) ($trackingRow->last_read_chapter ?? 0);
                                        $percent = $latestCh > 0 ? min(100, round(($readCh / $latestCh) * 100)) : 0;
                                        $behind = max(0, (int) floor($latestCh - $readCh));
                                    @endphp
                                    <div class="pbar pbar--row">
                                        <div class="pbar-row">
                                            <span>Ch.
                                                <strong>{{ $fmtCh($readCh) ?: '0' }}</strong>/{{ $fmtCh($latestCh) }}</span>
                                            <div class="pbar-track">
                                                <div class="pbar-fill" style="width: {{ $percent }}%;"></div>
                                            </div>
                                            @if ($behind > 0)
                                                <span class="pbar-status dim">{{ $behind }} left</span>
                                            @elseif($latestCh > 0)
                                                <span class="pbar-status ok">✓</span>
                                            @endif
                                            <button type="button" class="pbar-edit" data-progress-open
                                                data-manhwa="{{ $m->id }}" data-title="{{ e($m->title) }}"
                                                data-latest="{{ $latestCh }}" data-read="{{ $readCh }}"
                                                title="Edit reading progress"
                                                aria-label="Edit reading progress for {{ $m->title }}">
                                                <svg width="12" height="12" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @auth
                                @if (!$trackingRow)
                                    <form method="post" action="{{ route('tracking.track', $m) }}">
                                        @csrf
                                        <button type="submit" class="track-btn track-off"
                                            aria-label="Track {{ $m->title }}">
                                            <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                    <path d="M12 5v14M5 12h14" />
                                                </svg></span>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ── LATEST UPDATES ── --}}
        <section class="section" aria-labelledby="latest-h">
            <div class="section-bar">
                <h2 class="section-title" id="latest-h">Latest updates</h2>
                <span class="section-meta">Page {{ $manhwas->currentPage() }}</span>
            </div>

            <div class="grid">
                @forelse($manhwas as $m)
                    @php
                        $isFresh = $m->published_at && $m->published_at >= now()->timestamp - 86400;
                        $chapterFormatted = $fmtCh($m->latest_chapter);
                        $trackingRow = $userTrackingMap[$m->id] ?? null;
                    @endphp

                    <article class="card">
                        <div class="poster">
                            <a href="{{ $m->series_url ?: '#' }}" target="_blank" rel="noopener" class="cover"
                                tabindex="-1" aria-hidden="true">
                                @if ($m->cover_url)
                                    <img src="{{ $m->cover_url }}" alt="" loading="lazy"
                                        referrerpolicy="no-referrer"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="placeholder" style="display:none;">No cover</div>
                                @else
                                    <div class="placeholder">No cover</div>
                                @endif

                                @if ($isFresh)
                                    <span class="badge-fresh">New</span>
                                @endif

                                @if ($chapterFormatted)
                                    <span class="chapter-pill">Ch. {{ $chapterFormatted }}</span>
                                @endif
                            </a>

                            @auth
                                <div class="track-form">
                                    @if ($trackingRow)
                                        <form method="post" action="{{ route('tracking.untrack', $m) }}">
                                            @csrf @method('delete')
                                            <button type="submit" class="track-btn track-on"
                                                aria-label="Stop tracking {{ $m->title }}">
                                                <span><svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.5"
                                                        aria-hidden="true">
                                                        <path d="M5 12.5l4.5 4.5L19 7.5" />
                                                    </svg></span>
                                            </button>
                                        </form>
                                    @else
                                        <form method="post" action="{{ route('tracking.track', $m) }}">
                                            @csrf
                                            <button type="submit" class="track-btn track-off"
                                                aria-label="Track {{ $m->title }}">
                                                <span><svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.5"
                                                        aria-hidden="true">
                                                        <path d="M12 5v14M5 12h14" />
                                                    </svg></span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endauth
                        </div>

                        <a href="{{ $m->series_url ?: '#' }}" target="_blank" rel="noopener" class="card-title">
                            {{ $m->title }}
                        </a>
                        <div class="card-ago">{{ $m->ago }}</div>

                        @auth
                            @if ($trackingRow)
                                @php
                                    $latestCh = (float) ($m->latest_chapter ?? 0);
                                    $readCh = (float) ($trackingRow->last_read_chapter ?? 0);
                                    $percent = $latestCh > 0 ? min(100, round(($readCh / $latestCh) * 100)) : 0;
                                    $behind = max(0, (int) floor($latestCh - $readCh));
                                @endphp
                                <div class="pbar">
                                    <div class="pbar-row">
                                        <span>Ch.
                                            <strong>{{ $fmtCh($readCh) ?: '0' }}</strong>/{{ $fmtCh($latestCh) ?: '?' }}</span>
                                        <div class="pbar-track">
                                            <div class="pbar-fill" style="width: {{ $percent }}%;"></div>
                                        </div>
                                        @if ($behind > 0)
                                            <span class="pbar-status dim">{{ $behind }} left</span>
                                        @elseif($latestCh > 0)
                                            <span class="pbar-status ok">✓</span>
                                        @else
                                            <span class="pbar-status mute">—</span>
                                        @endif
                                        <button type="button" class="pbar-edit" data-progress-open
                                            data-manhwa="{{ $m->id }}" data-title="{{ e($m->title) }}"
                                            data-latest="{{ $latestCh }}" data-read="{{ $readCh }}"
                                            title="Edit reading progress"
                                            aria-label="Edit reading progress for {{ $m->title }}">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </article>
                @empty
                    <div class="empty-state">
                        <strong>No series found{{ $q !== '' ? ' for "' . $q . '"' : '' }}</strong>
                        @if ($q !== '')
                            Check the spelling or try a shorter title.
                            <br><a href="{{ route('feed') }}">Clear search</a>
                        @else
                            New chapters will show up here as soon as they are published.
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="default-pagination">
                {{ $manhwas->withQueryString()->links() }}
            </div>
        </section>

    </main>

    {{-- Progress modal --}}
    @auth
        <div class="progress-modal" id="progressModal" aria-hidden="true">
            <form class="progress-modal-card glass" method="post" action="" id="progressForm" role="dialog"
                aria-modal="true" aria-labelledby="progressTitle">
                @csrf
                <h3 class="progress-modal-title" id="progressTitle">Update reading progress</h3>
                <p class="progress-modal-sub" id="progressModalSub"></p>

                <input type="number" step="0.5" min="0" max="9999" class="progress-input"
                    name="chapter" id="progressInput" aria-label="Chapters read" placeholder="Chapters read">

                <p class="progress-hint" id="progressHint"></p>

                <div class="progress-modal-actions">
                    <button type="button" class="progress-btn-ghost" id="progressCancel">Cancel</button>
                    <button type="submit" class="progress-btn-primary">Save progress</button>
                </div>
            </form>
        </div>
    @endauth

    @if ($count > 1)
        @php
            $titlesJson = $stack
                ->map(function ($m) {
                    return [
                        'title' => $m->title,
                        'cover' => $m->cover_url,
                    ];
                })
                ->values();
        @endphp
    @endif

    <script>
        // ── Hero carousel + pointer/touch 3D tilt ──
        (function() {
            const board = document.getElementById('heroBoard');
            const scene = document.getElementById('scene');
            if (!board || !scene) return;

            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const fine = window.matchMedia('(pointer: fine)').matches;

            const DEFAULT = { ry: -18, rx: 5, gx: 22, gy: 8 };

            function setTilt(ry, rx, gx, gy) {
                scene.style.setProperty('--ry', ry.toFixed(2) + 'deg');
                scene.style.setProperty('--rx', rx.toFixed(2) + 'deg');
                scene.style.setProperty('--gx', gx.toFixed(1) + '%');
                scene.style.setProperty('--gy', gy.toFixed(1) + '%');
            }

            function resetTilt() {
                setTilt(DEFAULT.ry, DEFAULT.rx, DEFAULT.gx, DEFAULT.gy);
            }

            if (fine && !reduce) {
                board.addEventListener('pointermove', (e) => {
                    if (e.pointerType === 'touch') return;
                    const x = e.clientX / window.innerWidth - 0.5;
                    const y = e.clientY / window.innerHeight - 0.5;
                    setTilt(
                        DEFAULT.ry + x * 14,
                        DEFAULT.rx - y * 10,
                        DEFAULT.gx + x * 70,
                        DEFAULT.gy + y * 70
                    );
                });
                board.addEventListener('pointerleave', (e) => {
                    if (e.pointerType === 'touch') return;
                    resetTilt();
                });
            }

            const stage = document.querySelector('#heroBoard .hero-stage');
            let touchActive = false;
            let startX = null, startY = null;
            let lastX = 0, lastY = 0;
            let rafId = null;
            let swiped = false;

            function applyTouchTilt(clientX, clientY) {
                const rect = board.getBoundingClientRect();
                const x = (clientX - rect.left) / rect.width - 0.5;
                const y = (clientY - rect.top) / rect.height - 0.5;
                setTilt(
                    DEFAULT.ry + x * 22,
                    DEFAULT.rx - y * 14,
                    DEFAULT.gx + x * 90,
                    DEFAULT.gy + y * 90
                );
            }

            function onPointerDown(e) {
                if (e.pointerType === 'mouse') return;
                touchActive = true;
                swiped = false;
                startX = e.clientX;
                startY = e.clientY;
                lastX = e.clientX;
                lastY = e.clientY;
                applyTouchTilt(e.clientX, e.clientY);
            }

            function onPointerMove(e) {
                if (!touchActive || e.pointerType === 'mouse') return;
                lastX = e.clientX;
                lastY = e.clientY;

                const dx = Math.abs(e.clientX - startX);
                const dy = Math.abs(e.clientY - startY);
                if (dx < 6 && dy < 6) return;

                if (dx > dy && stage) {
                    e.preventDefault();
                }

                if (!rafId) {
                    rafId = requestAnimationFrame(() => {
                        applyTouchTilt(lastX, lastY);
                        rafId = null;
                    });
                }
            }

            function onPointerUp(e) {
                if (!touchActive || e.pointerType === 'mouse') return;
                touchActive = false;

                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                    swiped = true;
                    board.dispatchEvent(new CustomEvent('hero:swipe', {
                        detail: { dir: dx < 0 ? 1 : -1 }
                    }));
                    setTimeout(() => { swiped = false; }, 80);
                }

                resetTilt();
            }

            function onPointerCancel() {
                touchActive = false;
                resetTilt();
            }

            board.addEventListener('pointerdown', onPointerDown, { passive: true });
            board.addEventListener('pointermove', onPointerMove, { passive: false });
            board.addEventListener('pointerup', onPointerUp);
            board.addEventListener('pointercancel', onPointerCancel);
            board.addEventListener('pointerleave', onPointerCancel);

            board._isSwiping = () => swiped;

            @if ($count > 1)
                const data = @json($titlesJson);
                const holders = Array.from(document.querySelectorAll('[data-slot]'));
                const n = data.length;
                if (!data || n < 2) return;

                const backdrop = document.getElementById('heroBackdrop');
                const dots = Array.from(document.querySelectorAll('.hero-dot'));
                const now = document.getElementById('heroNow');
                const prev = document.getElementById('heroPrev');
                const next = document.getElementById('heroNext');

                let active = 0;
                let timer = null;
                const DELAY = 6000;

                function setOn(el, on) {
                    el.classList.toggle('is-on', on);
                    el.toggleAttribute('inert', !on);
                }

                function render() {
                    holders.forEach((h) => {
                        const idx = (active + parseInt(h.dataset.slot, 10)) % n;
                        Array.from(h.children).forEach((it) => {
                            if (it.dataset.i === undefined) return;
                            setOn(it, parseInt(it.dataset.i, 10) === idx);
                        });
                    });

                    const cover = data[active].cover;
                    if (backdrop && cover) {
                        backdrop.style.opacity = '0';
                        setTimeout(() => { backdrop.src = cover; backdrop.style.opacity = ''; }, 280);
                    }

                    dots.forEach((d, idx) => {
                        const on = idx === active;
                        d.classList.toggle('is-active', on);
                        if (on) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current');
                    });

                    if (now) now.textContent = String(active + 1);
                }

                function goTo(i) { active = (i + n) % n; render(); }
                function stopAuto() { if (timer) { clearInterval(timer); timer = null; } }
                function startAuto() { stopAuto(); if (reduce) return; timer = setInterval(() => goTo(active + 1), DELAY); }

                board.addEventListener('hero:swipe', (e) => {
                    goTo(active + (e.detail.dir || 1));
                    startAuto();
                });

                document.querySelectorAll('[data-go]').forEach((b) => {
                    b.addEventListener('click', () => { goTo(parseInt(b.dataset.go, 10)); startAuto(); });
                });

                dots.forEach((d, i) => d.addEventListener('click', () => { goTo(i); startAuto(); }));
                if (prev) prev.addEventListener('click', () => { goTo(active - 1); startAuto(); });
                if (next) next.addEventListener('click', () => { goTo(active + 1); startAuto(); });

                board.querySelectorAll('.cover-link').forEach((link) => {
                    link.addEventListener('click', (e) => {
                        if (board._isSwiping && board._isSwiping()) {
                            e.preventDefault();
                        }
                    });
                });

                board.addEventListener('pointerenter', (e) => {
                    if (e.pointerType === 'mouse') stopAuto();
                });
                board.addEventListener('pointerleave', (e) => {
                    if (e.pointerType === 'mouse') startAuto();
                });
                board.addEventListener('focusin', stopAuto);
                board.addEventListener('focusout', startAuto);

                startAuto();
            @endif
        })();

        // ── Reading-progress modal ──
        (function() {
            const modal = document.getElementById('progressModal');
            const form = document.getElementById('progressForm');
            const sub = document.getElementById('progressModalSub');
            const input = document.getElementById('progressInput');
            const hint = document.getElementById('progressHint');
            const cancel = document.getElementById('progressCancel');
            if (!modal || !form) return;

            let opener = null;

            document.querySelectorAll('[data-progress-open]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    opener = btn;
                    const id = btn.dataset.manhwa;
                    const title = btn.dataset.title || '';
                    const latest = parseFloat(btn.dataset.latest || '0');
                    const read = parseFloat(btn.dataset.read || '0');

                    sub.textContent = title;
                    input.value = read || '';
                    input.max = latest || 9999;
                    hint.textContent = latest > 0
                        ? `Latest chapter is ${latest}. You can set anything from 0 to ${latest}.`
                        : 'Enter the number of chapters you have read.';

                    form.action = '{{ route('tracking.setProgress', ['manhwa' => '__ID__']) }}'.replace('__ID__', id);
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    setTimeout(() => input.focus(), 60);
                });
            });

            function close() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                if (opener) { opener.focus(); opener = null; }
            }

            cancel?.addEventListener('click', close);
            modal?.addEventListener('click', (e) => { if (e.target === modal) close(); });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
            });
        })();

        // ── Visit / login notification toast ──
        (function() {
            const toast = document.getElementById('visitToast');
            const close = document.getElementById('visitToastClose');
            if (!toast || !close) return;

            close.addEventListener('click', () => toast.remove());
            setTimeout(() => { if (toast.isConnected) toast.remove(); }, 8000);
        })();
    </script>

    {{-- ── V8 GUEST INTRO JS ── --}}
    @guest
        <script>
            (function () {
                const flow = document.getElementById('flow');
                const stageEl = document.getElementById('stage');
                const copy = document.getElementById('copy');
                const bgword = document.getElementById('bgword');
                const ring = document.getElementById('ring');
                const hero = document.getElementById('hero');
                const dots = document.getElementById('dots');
                if (!flow || !stageEl || !ring) return;

                const scs = Array.from(copy.querySelectorAll('.sc'));
                const bgSpans = Array.from(bgword.querySelectorAll('span'));
                const fcs = Array.from(ring.querySelectorAll('.fc'));
                const steps = 5;

                // Create dots
                for (let i = 0; i < steps; i++) {
                    const b = document.createElement('button');
                    b.className = 'dot' + (i === 0 ? ' on' : '');
                    b.type = 'button';
                    b.setAttribute('aria-label', 'Intro step ' + (i + 1));
                    b.addEventListener('click', () => {
                        const target = flow.offsetTop + (flow.offsetHeight - window.innerHeight) * (i / (steps - 1));
                        window.scrollTo({ top: target, behavior: 'smooth' });
                    });
                    dots.appendChild(b);
                }
                const dotEls = Array.from(dots.querySelectorAll('.dot'));

                // Orbiting card positions around the character
                const cardPos = [
                    { x: -240, y: -120, z: 60,  ry: -18, delay: 0 },
                    { x:  240, y: -140, z: 30,  ry:  18, delay: 0.15 },
                    { x: -210, y:  140, z: 80,  ry: -10, delay: 0.3 },
                    { x:  230, y:  150, z: 50,  ry:  12, delay: 0.45 },
                ];

                function setScene(i) {
                    stageEl.dataset.scene = String(i);
                    scs.forEach((el) => el.classList.toggle('on', parseInt(el.dataset.sc, 10) === i));
                    bgSpans.forEach((el) => el.classList.toggle('on', parseInt(el.dataset.bg, 10) === i));
                    dotEls.forEach((d, idx) => d.classList.toggle('on', idx === i));
                }

                function update() {
                    const rect = flow.getBoundingClientRect();
                    const total = flow.offsetHeight - window.innerHeight;
                    const scrolled = Math.min(Math.max(-rect.top, 0), total);
                    const progress = total > 0 ? scrolled / total : 0;

                    const stage = Math.min(steps - 1, Math.floor(progress * steps));
                    setScene(stage);

                    if (hero) {
                        hero.style.transform =
                            `translate3d(0, ${progress * 80}px, ${progress * -140}px) rotateY(${progress * 12}deg)`;
                    }

                    if (ring) {
                        ring.style.transform =
                            `translateY(calc(var(--ph) * .15)) rotateX(-12deg) rotateY(${progress * 40}deg)`;
                    }

                    fcs.forEach((fc, idx) => {
                        const p = cardPos[idx % cardPos.length];
                        const appear = Math.min(1, Math.max(0, 0.35 + progress * 2 - p.delay));
                        fc.style.opacity = String(appear);
                        fc.style.transform =
                            `translate3d(${p.x + progress * 40}px, ${p.y}px, ${p.z}px) rotateY(${p.ry}deg) scale(${0.85 + appear * 0.15})`;
                    });
                }

                window.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
                window.addEventListener('resize', update);
                update();
            })();
        </script>
    @endguest


<script id="manhwadeck-motion-v2-js">
(function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const board = document.getElementById('heroBoard');
    const stage = document.getElementById('stage');

    // Progress line follows the document, not the intro's internal scroll timeline.
    const progress = document.createElement('div');
    progress.id = 'md-scroll-progress';
    progress.setAttribute('aria-hidden', 'true');
    document.body.appendChild(progress);

    let scrollTicking = false;
    function updateScrollProgress() {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const value = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
        progress.style.transform = `scaleX(${value})`;
        scrollTicking = false;
    }
    window.addEventListener('scroll', () => {
        if (!scrollTicking) {
            scrollTicking = true;
            requestAnimationFrame(updateScrollProgress);
        }
    }, { passive: true });
    window.addEventListener('resize', updateScrollProgress, { passive: true });
    updateScrollProgress();

    // Reveal content in small groups, with staggered timing.
    const revealTargets = [
        ...document.querySelectorAll('.section-bar, .rank-row, .grid .card, .empty-state, .default-pagination')
    ];
    revealTargets.forEach((el, index) => {
        const kind = el.matches('.card') ? 'card' : el.matches('.rank-row') ? 'rank' : 'block';
        el.dataset.reveal = kind;
        el.style.setProperty('--reveal-delay', `${Math.min(index % 6, 5) * 55}ms`);
    });

    if (!reduceMotion && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('md-motion-ready');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -45px 0px'
        });
        revealTargets.forEach((el) => observer.observe(el));
    } else {
        revealTargets.forEach((el) => el.classList.add('is-revealed'));
    }

    // Gentle idle float for the 3D book. Pause it when the board is off-screen.
    if (stage && !reduceMotion && 'IntersectionObserver' in window) {
        const floatObserver = new IntersectionObserver(([entry]) => {
            stage.classList.toggle('is-floating', entry.isIntersecting);
        }, { threshold: 0.15 });
        floatObserver.observe(stage);
    }

    // Pointer light adds depth to the board and follows the existing 3D tilt.
    if (board && finePointer && !reduceMotion) {
        let pointerFrame = 0;
        board.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') return;
            if (pointerFrame) cancelAnimationFrame(pointerFrame);
            pointerFrame = requestAnimationFrame(() => {
                const rect = board.getBoundingClientRect();
                const x = ((event.clientX - rect.left) / rect.width) * 100;
                const y = ((event.clientY - rect.top) / rect.height) * 100;
                board.style.setProperty('--pointer-x', `${x}%`);
                board.style.setProperty('--pointer-y', `${y}%`);
                pointerFrame = 0;
            });
        });
        board.addEventListener('pointerleave', () => {
            board.style.setProperty('--pointer-x', '50%');
            board.style.setProperty('--pointer-y', '35%');
        });
    }

    // Pause non-essential transitions while the tab is hidden.
    document.addEventListener('visibilitychange', () => {
        if (!stage) return;
        stage.style.setProperty('--motion-paused', document.hidden ? '1' : '0');
    });
})();
</script>

</body>

</html>