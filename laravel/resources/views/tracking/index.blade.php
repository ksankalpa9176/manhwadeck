<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>My Reading List — ManhwaDeck</title>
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
            --warn: #f59e0b;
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
                radial-gradient(900px 520px at 4% 600px, rgba(99, 102, 241, 0.07), transparent 62%),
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

        .mp-page-num {
            padding: 0 10px;
        }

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

        .board-logo-img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        button {
            font-family: inherit;
        }

        :focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
            border-radius: 6px;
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
           BOARD SHELL
           ══════════════════════════════════════════ */
        .page-shell {
            container: board / inline-size;
            max-width: 1480px;
            margin: 16px auto 56px;
            padding: 0 16px;
        }

        .board {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            border-radius: 26px;
            background: var(--board);
            border: 1px solid var(--line);
            padding: 0 44px 48px;
        }

        .board::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(720px 380px at 78% 12%, rgba(225, 29, 72, 0.16), transparent 64%),
                radial-gradient(640px 320px at 12% 26%, rgba(245, 196, 81, 0.09), transparent 66%),
                linear-gradient(to top, var(--board) 0%, rgba(16, 15, 22, 0) 42%);
        }

        /* ── NAV ── */
        .board-nav {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            grid-template-areas: "logo links search auth";
            align-items: center;
            gap: 12px 16px;
            padding: 20px 0 18px;
            border-bottom: 1px solid var(--line);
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

        .board-link:hover {
            color: var(--text);
            background: rgba(255, 255, 255, 0.09);
        }

        .board-link.is-current {
            color: var(--text);
            background: rgba(255, 255, 255, 0.08);
        }

        .board-link.admin {
            color: var(--gold);
        }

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

        .bell-link {
            position: relative;
            padding: 0 10px;
            gap: 4px;
            color: var(--text);
        }

        .bell-link:hover {
            color: #fff;
        }

        .bell-link .bell-dot {
            position: absolute;
            top: 2px;
            right: 2px;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            font-size: 10px;
        }

        .board-search {
            grid-area: search;
            position: relative;
            min-width: 0;
        }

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

        .board-search input::placeholder {
            color: var(--faint);
        }

        .board-search input:focus {
            border-color: rgba(255, 255, 255, 0.42);
            background: rgba(255, 255, 255, 0.11);
        }

        .board-search svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--faint);
            pointer-events: none;
            z-index: 1;
        }

        .nav-auth {
            grid-area: auth;
            justify-self: end;
            display: flex;
            align-items: center;
            gap: 8px;
        }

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

        .board-btn:hover {
            background: rgba(255, 255, 255, 0.14);
        }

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

        .profile-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.35);
        }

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

        /* ══════════════════════════════════════════
           LIST HEADER + TABS
           ══════════════════════════════════════════ */
        .list-head {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            padding: 28px 0 20px;
        }

        .list-title-wrap {
            min-width: 0;
        }

        .list-eyebrow {
            font-family: var(--serif);
            font-style: italic;
            font-size: 18px;
            color: var(--gold);
            line-height: 1;
            margin-bottom: 6px;
        }

        .list-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: clamp(32px, 4cqw, 50px);
            line-height: 1;
            letter-spacing: -0.015em;
        }

        .tabs-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 40px;
            padding: 0 16px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.06);
            color: var(--muted);
            font-size: 13.5px;
            font-weight: 600;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }

        .tab:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--text);
        }

        .tab.active {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.4);
            color: var(--text);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }

        .tab .count {
            font-variant-numeric: tabular-nums;
            font-size: 12px;
            color: var(--faint);
        }

        .tab .count.hot {
            color: var(--accent-hi);
            font-weight: 700;
        }

        .clear-new-btn {
            height: 40px;
            padding: 0 16px;
            border-radius: 999px;
            border: 1px solid rgba(245, 196, 81, 0.35);
            background: rgba(245, 196, 81, 0.1);
            color: var(--gold);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin-left: auto;
            transition: background 0.2s;
        }

        .clear-new-btn:hover {
            background: rgba(245, 196, 81, 0.2);
        }

        .alert {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13.5px;
            background: rgba(20, 50, 30, 0.65);
            border: 1px solid rgba(110, 231, 183, 0.35);
            color: var(--ok);
            backdrop-filter: blur(10px);
        }

        .list-search {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 8px;
            margin-bottom: 26px;
            max-width: 460px;
        }

        .list-search input[type="search"] {
            flex: 1;
            height: 42px;
            padding: 0 16px 0 38px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: var(--text);
            font: inherit;
            font-size: 14px;
            outline: none;
        }

        .list-search input[type="search"]::placeholder {
            color: var(--faint);
        }

        .list-search input[type="search"]:focus {
            border-color: rgba(255, 255, 255, 0.42);
            background: rgba(255, 255, 255, 0.11);
        }

        .list-search .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--faint);
            pointer-events: none;
        }

        .list-search button {
            height: 42px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.09);
            color: var(--text);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .list-search button:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        /* ══════════════════════════════════════════
           GRID + EQUAL-HEIGHT CARDS
           ══════════════════════════════════════════ */
        .grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 190px), 1fr));
            gap: 28px 18px;
            align-items: stretch;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: 100%;
        }

        .poster {
            position: relative;
            transition: transform 0.45s var(--ease), filter 0.45s ease;
        }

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
            .card:hover .poster {
                transform: perspective(900px) rotateX(3deg) rotateY(-6deg) translateY(-7px) scale(1.02);
            }

            .card:hover .cover {
                border-color: rgba(255, 255, 255, 0.4);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 30px 50px rgba(0, 0, 0, 0.6), 0 12px 40px rgba(225, 29, 72, 0.28);
            }

            .card:hover .cover img {
                transform: scale(1.06);
            }

            .card:hover .card-title {
                color: var(--accent-hi);
            }
        }

        .badge-new {
            position: absolute;
            left: 8px;
            top: 8px;
            z-index: 2;
            padding: 2px 9px;
            border-radius: 8px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .badge-behind {
            position: absolute;
            right: 8px;
            top: 8px;
            z-index: 2;
            padding: 2px 9px;
            border-radius: 8px;
            border: 1px solid rgba(245, 196, 81, 0.45);
            background: rgba(16, 15, 22, 0.75);
            color: var(--gold);
            font-size: 11px;
            font-weight: 600;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .fav-form {
            position: absolute;
            right: 8px;
            bottom: 8px;
            z-index: 3;
        }

        .fav {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(10, 9, 14, 0.58);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #fff;
            font-size: 16px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, border-color 0.2s, color 0.2s;
        }

        .fav:hover {
            background: rgba(10, 9, 14, 0.8);
        }

        .fav.on {
            background: rgba(245, 196, 81, 0.2);
            border-color: rgba(245, 196, 81, 0.65);
            color: var(--gold);
        }

        .chapter-pill {
            position: absolute;
            left: 8px;
            bottom: 8px;
            z-index: 2;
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

        .card-ago {
            margin-top: 3px;
            font-size: 12.5px;
            color: var(--faint);
            min-height: 1.2em;
        }

        /* pinned progress bar */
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

        .pbar-status {
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pbar-status.ok {
            color: var(--ok);
        }

        .pbar-status.dim {
            color: var(--accent-hi);
        }

        .pbar-status.mute {
            color: var(--faint);
            font-weight: 500;
        }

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
            padding: 0;
        }

        .pbar-edit:hover {
            color: var(--text);
            background: rgba(255, 255, 255, 0.09);
        }

        /* pinned action buttons */
        .actions {
            display: flex;
            gap: 6px;
            margin-top: 12px;
        }

        .actions a,
        .actions button {
            flex: 1;
            height: 34px;
            padding: 0 8px;
            border-radius: 10px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.06);
            color: var(--text);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            transition: background 0.2s, border-color 0.2s;
        }

        .actions a:hover,
        .actions button:hover {
            background: rgba(255, 255, 255, 0.13);
        }

        .actions a.primary {
            background: var(--accent);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 18px rgba(225, 29, 72, 0.3);
        }

        .actions a.primary:hover {
            background: var(--accent-hi);
        }

        .actions button.danger {
            flex: 0 0 36px;
            padding: 0;
            background: rgba(225, 29, 72, 0.12);
            border-color: rgba(225, 29, 72, 0.35);
            color: #fda4af;
        }

        .actions button.danger:hover {
            background: rgba(225, 29, 72, 0.25);
            border-color: rgba(225, 29, 72, 0.6);
        }

        .actions form {
            flex: 1;
            display: flex;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 64px 24px;
            text-align: center;
            border: 1px dashed var(--line-hi);
            border-radius: 18px;
            color: var(--muted);
            background: rgba(255, 255, 255, 0.02);
        }

        .empty-state strong {
            display: block;
            font-family: var(--serif);
            font-weight: 400;
            font-size: 26px;
            color: var(--text);
            margin-bottom: 8px;
        }

        .empty-state a {
            color: var(--accent-hi);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .pagination-wrap {
            margin-top: 44px;
            display: flex;
            justify-content: center;
        }

        /* ══════════════════════════════════════════
           PROGRESS MODAL
           ══════════════════════════════════════════ */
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

        .progress-modal.is-open {
            display: flex;
        }

        .progress-modal-card {
            width: 100%;
            max-width: 400px;
            border-radius: 22px;
            padding: 26px;
            background: linear-gradient(150deg, rgba(40, 38, 52, 0.94), rgba(20, 19, 28, 0.96));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 30px 80px rgba(0, 0, 0, 0.8);
        }

        .progress-modal-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: 26px;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .progress-modal-sub {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 18px;
        }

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

        .progress-input:focus {
            border-color: var(--accent);
        }

        .progress-hint {
            font-size: 12.5px;
            color: var(--faint);
            margin-bottom: 18px;
        }

        .progress-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .progress-btn-ghost,
        .progress-btn-primary {
            height: 44px;
            padding: 0 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .progress-btn-ghost {
            border: 1px solid var(--line-hi);
            background: transparent;
            color: var(--text);
        }

        .progress-btn-ghost:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .progress-btn-primary {
            border: 0;
            background: var(--accent);
            color: #fff;
        }

        .progress-btn-primary:hover {
            background: var(--accent-hi);
        }

        /* ══════════════════════════════════════════
           UNSAFE / ADULT BLUR (still trackable)
           ══════════════════════════════════════════ */
        .card.is-unsafe .cover img {
            filter: blur(12px) saturate(0.6);
            transform: scale(1.05);
        }

        .card.is-unsafe .poster::after {
            content: "18+";
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--serif);
            font-size: 28px;
            font-weight: 700;
            color: #fda4af;
            background: rgba(10, 9, 14, 0.58);
            border-radius: 14px;
            z-index: 4;
            pointer-events: none;
        }

        @container board (max-width: 640px) {
            .board {
                padding: 0 16px 28px;
                border-radius: 22px;
            }

            .board-nav {
                grid-template-columns: minmax(0, 1fr) auto;
                grid-template-areas: "logo auth" "search links";
                padding-top: 16px;
            }

            .board-links {
                padding-inline-start: 0;
            }

            .board-search input {
                width: 100%;
            }

            .board-btn {
                padding: 0 14px;
            }
        }

        @media (min-width: 700px) {
            .page-shell {
                padding: 0 20px;
                margin-top: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <section class="page-shell">
        <div class="board">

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

                        <a href="{{ route('tracking.index') }}" class="board-link is-current">My list</a>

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
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search titles"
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
                    @endauth
                </div>
            </nav>

            <div class="list-head">
                <div class="list-title-wrap">
                    <p class="list-eyebrow">Your library</p>
                    <h1 class="list-title">My Reading List</h1>
                </div>
            </div>

            <div class="tabs-row" style="margin-bottom: 22px;">
                <a href="{{ route('tracking.index') }}" class="tab {{ $filter === 'all' ? 'active' : '' }}">
                    All <span class="count">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ route('tracking.index', ['filter' => 'new']) }}"
                    class="tab {{ $filter === 'new' ? 'active' : '' }}">
                    New chapters <span class="count {{ $counts['new'] > 0 ? 'hot' : '' }}">{{ $counts['new'] }}</span>
                </a>
                <a href="{{ route('tracking.index', ['filter' => 'favorites']) }}"
                    class="tab {{ $filter === 'favorites' ? 'active' : '' }}">
                    ★ Favorites <span class="count">{{ $counts['favorites'] }}</span>
                </a>

                @if ($counts['new'] > 0)
                    <form method="post" action="{{ route('tracking.clearNew') }}">
                        @csrf
                        <button type="submit" class="clear-new-btn">Clear all new</button>
                    </form>
                @endif
            </div>

            @if (session('ok'))
                <div class="alert">✓ {{ session('ok') }}</div>
            @endif

            <form method="get" action="{{ route('tracking.index') }}" class="list-search">
                <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" name="q" value="{{ $q }}" placeholder="Search my list..."
                    aria-label="Search my list">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <button type="submit">Search</button>
            </form>

            <div class="grid">
                @forelse($tracked as $t)
                    @php
                        $m = $t->manhwa;
                        $fmtCh = fn($v) => $v !== null ? rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') : null;

                        $latestCh = (float) ($m->latest_chapter ?? 0);
                        $readCh = (float) ($t->last_read_chapter ?? 0);
                        $percent = $latestCh > 0 ? min(100, round(($readCh / $latestCh) * 100)) : 0;
                        $behind = $t->chapters_behind ?? max(0, (int) floor($latestCh - $readCh));
                        $isUnsafe = $m && !($m->is_safe ?? true);
                    @endphp

                    <article class="card {{ $isUnsafe ? 'is-unsafe' : '' }}">
                        <div class="poster">
                            <a href="{{ $m && $m->series_url ? route('tracking.open', $m) : '#' }}" target="_blank"
                                rel="noopener" class="cover" tabindex="-1" aria-hidden="true">
                                @if ($m && $m->cover_url)
                                    <img src="{{ $m->cover_url }}" alt="" loading="lazy"
                                        referrerpolicy="no-referrer" onerror="this.style.display='none';">
                                @else
                                    <div
                                        style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--faint);font-size:13px;">
                                        No cover</div>
                                @endif

                                @if ($t->has_unseen_chapter)
                                    <span class="badge-new">NEW</span>
                                @endif

                                @if ($behind > 0)
                                    <span class="badge-behind">{{ $behind }} behind</span>
                                @endif

                                @if ($m && $m->latest_chapter)
                                    <span class="chapter-pill">Ch. {{ $fmtCh($m->latest_chapter) }}</span>
                                @endif
                            </a>

                            @if ($m)
                                <form method="post" action="{{ route('tracking.favorite', $m) }}" class="fav-form">
                                    @csrf
                                    <button type="submit" class="fav {{ $t->is_favorite ? 'on' : '' }}"
                                        aria-label="Toggle favorite">
                                        {{ $t->is_favorite ? '★' : '☆' }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        <a href="{{ $m && $m->series_url ? route('tracking.open', $m) : '#' }}" target="_blank"
                            rel="noopener" class="card-title">
                            {{ $m->title }}
                        </a>
                        <div class="card-ago">{{ $m->ago }}</div>

                        @if ($m && $m->latest_chapter)
                            <div class="pbar">
                                <div class="pbar-row">
                                    <span>Ch.
                                        <strong>{{ $fmtCh($readCh) ?: '0' }}</strong>/{{ $fmtCh($latestCh) }}</span>
                                    <div class="pbar-track">
                                        <div class="pbar-fill" style="width: {{ $percent }}%;"></div>
                                    </div>
                                    @if ($behind > 0)
                                        <span class="pbar-status dim">{{ $behind }} left</span>
                                    @else
                                        <span class="pbar-status ok">✓</span>
                                    @endif
                                    @if ($m)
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
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="actions">
                            @if ($m && $m->series_url)
                                <a href="{{ route('tracking.open', $m) }}" target="_blank" rel="noopener"
                                    class="primary">Open</a>
                            @endif

                            @if ($m && $m->latest_chapter)
                                <form method="post" action="{{ route('tracking.markRead', $m) }}">
                                    @csrf
                                    <input type="hidden" name="chapter" value="{{ $m->latest_chapter }}">
                                    <button type="submit">✓ Read</button>
                                </form>
                            @endif

                            @if ($m)
                                <form method="post" action="{{ route('tracking.untrack', $m) }}"
                                    onsubmit="return confirm('Stop tracking?')" style="flex:0 0 36px;">
                                    @csrf @method('delete')
                                    <button type="submit" class="danger"
                                        aria-label="Stop tracking {{ $m->title }}">×</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        @if ($filter === 'new')
                            <strong>All caught up!</strong>
                            No new chapters on your list right now.
                        @elseif($filter === 'favorites')
                            <strong>No favorites yet</strong>
                            Star a series to pin it here.
                        @else
                            <strong>Your list is empty</strong>
                            You're not tracking any series yet.
                            <br>
                            <a href="{{ route('feed') }}">Browse the feed</a> to track series.
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="pagination-wrap">
                {{ $tracked->links() }}
            </div>

        </div>
    </section>

    {{-- ── READING PROGRESS MODAL ── --}}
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

    <script>
        // ── Reading-progress modal ──
        (function () {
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
    </script>

</body>

</html>