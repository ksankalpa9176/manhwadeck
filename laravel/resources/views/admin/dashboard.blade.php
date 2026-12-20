<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Admin Dashboard — ManhwaDeck</title>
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
            padding: 0 44px 52px;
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

        /* ── NAV (matches Feed / My List) ── */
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

        .board-logo-mark {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-style: italic;
            font-size: 19px;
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
        }

        /* ── HEADER ── */
        .admin-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            padding: 28px 0 20px;
            position: relative;
            z-index: 1;
        }

        .admin-eyebrow {
            font-family: var(--serif);
            font-style: italic;
            font-size: 18px;
            color: var(--gold);
            line-height: 1;
            margin-bottom: 6px;
        }

        .admin-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: clamp(32px, 4cqw, 50px);
            line-height: 1;
            letter-spacing: -0.015em;
        }

        /* ── SUB-NAV TABS ── */
        .admin-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .admin-tab {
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
            transition: background 0.2s, color 0.2s;
        }

        .admin-tab:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--text);
        }

        .admin-tab.active {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.4);
            color: var(--text);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }

        .admin-tab.gold {
            color: var(--gold);
            border-color: rgba(245, 196, 81, 0.35);
        }

        /* ── CLI HINT BAR ── */
        .cli-hint {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 18px;
            margin-bottom: 24px;
            font-size: 13.5px;
            color: var(--muted);
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--line-hi);
        }

        .cli-hint code {
            background: rgba(10, 9, 14, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 3px 8px;
            border-radius: 8px;
            color: #7cc4ff;
            font-size: 12.5px;
        }

        .cli-hint .run-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(110, 231, 183, 0.12);
            border: 1px solid rgba(110, 231, 183, 0.35);
            color: var(--ok);
            font-size: 12px;
            font-weight: 600;
        }

        /* ── STATS GRID ── */
        .stats-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            padding: 20px 22px;
            border-radius: 20px;
            transition: transform 0.35s var(--ease);
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-family: var(--serif);
            font-size: 38px;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .stat-value.ok {
            color: var(--ok);
        }

        .stat-value.warn {
            color: var(--gold);
        }

        .stat-value.err {
            color: var(--accent-hi);
        }

        .stat-sub {
            font-size: 12px;
            color: var(--faint);
            margin-top: 6px;
        }

        /* ── ANALYTICS / CHARTS ROW ── */
        .charts-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 16px;
            margin-bottom: 28px;
        }

        @container board (max-width: 920px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            padding: 22px 24px;
            border-radius: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .chart-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: 22px;
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .chart-sub {
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .donut-wrap {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .donut-svg {
            width: 136px;
            height: 136px;
            flex-shrink: 0;
            transform: rotate(-90deg);
        }

        .donut-legend {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 13px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-dot.ok {
            background: var(--ok);
        }

        .legend-dot.gold {
            background: var(--gold);
        }

        .legend-dot.err {
            background: var(--accent-hi);
        }

        /* Horizontal bar breakdown for recent scrape run */
        .run-bars {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 8px;
        }

        .run-bar-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .run-bar-head {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: var(--text);
        }

        .run-bar-head span:last-child {
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        .run-bar-track {
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .run-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.6s var(--ease);
        }

        .run-bar-fill.inserted {
            background: linear-gradient(90deg, #10b981, #6ee7b7);
        }

        .run-bar-fill.updated {
            background: linear-gradient(90deg, var(--accent), var(--accent-hi));
        }

        .run-bar-fill.skipped {
            background: linear-gradient(90deg, #64748b, #94a3b8);
        }

        /* ── SECTION BAR ── */
        .section-bar {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 12px;
            margin: 28px 0 18px;
            border-bottom: 1px solid var(--line);
        }

        .section-bar::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 52px;
            height: 2px;
            background: var(--accent);
        }

        .section-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: 26px;
            line-height: 1.1;
        }

        .section-meta {
            font-size: 13px;
            color: var(--muted);
        }

        /* ── TABLES ── */
        .table-wrap {
            position: relative;
            z-index: 1;
            overflow-x: auto;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.025);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead th {
            text-align: left;
            padding: 13px 16px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.035);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.06);
            color: var(--muted);
        }

        .pill.ok {
            border-color: rgba(110, 231, 183, 0.35);
            background: rgba(110, 231, 183, 0.1);
            color: var(--ok);
        }

        .pill.warn {
            border-color: rgba(245, 196, 81, 0.35);
            background: rgba(245, 196, 81, 0.1);
            color: var(--gold);
        }

        .pill.err {
            border-color: rgba(225, 29, 72, 0.4);
            background: rgba(225, 29, 72, 0.12);
            color: #fda4af;
        }

        .code-pill {
            background: rgba(10, 9, 14, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 2px 8px;
            border-radius: 7px;
            color: #7cc4ff;
            font-size: 12px;
        }

        .chapter-num {
            font-variant-numeric: tabular-nums;
            font-weight: 600;
            color: var(--gold);
        }

        .muted {
            color: var(--muted);
        }

        .faint {
            color: var(--faint);
        }

        @container board (max-width: 700px) {
            .board {
                padding: 0 16px 28px;
                border-radius: 22px;
            }

            .board-nav {
                grid-template-columns: minmax(0, 1fr) auto;
                grid-template-areas: "logo auth" "links links";
                padding-top: 16px;
            }

            .board-links {
                padding-inline-start: 0;
            }
        }

        @media (min-width: 700px) {
            .page-shell {
                padding: 0 20px;
                margin-top: 18px;
            }
        }
    </style>
</head>

<body>

    @php
        $total = max(1, (int) ($totalSeries ?? 1));
        $scraped = (int) ($scrapedCount ?? 0);
        $manual = (int) ($manualCount ?? 0);
        $broken = (int) ($brokenCovers ?? 0);

        // Donut SVG math
        $r = 50;
        $c = 2 * M_PI * $r;
        $scrapedPct = min(100, ($scraped / $total) * 100);
        $manualPct = min(100, ($manual / $total) * 100);
        $brokenPct = min(100, ($broken / $total) * 100);

        $scrapedLen = ($scrapedPct / 100) * $c;
        $manualLen = ($manualPct / 100) * $c;
        $brokenLen = ($brokenPct / 100) * $c;

        // Latest run for bar breakdown
        $lastRun = $recentLogs->first() ?? null;
        $runInserted = $lastRun ? (int) $lastRun->inserted : 0;
        $runUpdated = $lastRun ? (int) $lastRun->updated : 0;
        $runSkipped = $lastRun ? (int) $lastRun->skipped : 0;
        $runTotal = max(1, $runInserted + $runUpdated + $runSkipped);
    @endphp

    <section class="page-shell">
        <div class="board">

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
                                <span class="bell-dot">{{ $unseenCount > 99 ? '99+' : $unseenCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('tracking.index') }}" class="board-link">My list</a>
                        <a href="{{ route('admin.dashboard') }}" class="board-link admin is-current">Admin</a>
                    @endauth
                </div>

                <div></div>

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

            {{-- HEADER --}}
            <div class="admin-head">
                <div>
                    <p class="admin-eyebrow">Control room</p>
                    <h1 class="admin-title">Admin Dashboard</h1>
                </div>
                <div class="faint" style="font-size:13px;">{{ auth()->user()->email }}</div>
            </div>

            {{-- ADMIN SUB-NAV TABS --}}
            <div class="admin-tabs">
                <a href="{{ route('admin.dashboard') }}" class="admin-tab active">Dashboard</a>
                <a href="{{ route('admin.logs') }}" class="admin-tab">Scrape Logs</a>
                <a href="{{ route('admin.sites.index') }}" class="admin-tab">Sites</a>
                <a href="{{ route('feed') }}" target="_blank" class="admin-tab gold">Feed →</a>
            </div>

            {{-- CLI HINT --}}
            <div class="cli-hint">
                <div>
                    <strong>Pipeline status:</strong>
                    Last ingest from <span
                        style="color:var(--ok);font-weight:600;">{{ $siteStats->first()['site']->name ?? 'arenascan' }}</span>
                    was {{ $recentLogs->first()?->started_ago ?? 'never' }}.
                    Automated scraping runs daily via GitHub Actions.
                </div>
                <span class="run-pill">● Scraper ready</span>
            </div>

            {{-- STATS CARDS --}}
            <div class="stats-grid">
                <div class="stat-card glass">
                    <div class="stat-label">Total series</div>
                    <div class="stat-value">{{ $totalSeries }}</div>
                    <div class="stat-sub">Catalog size</div>
                </div>
                <div class="stat-card glass">
                    <div class="stat-label">Scraped</div>
                    <div class="stat-value ok">{{ $scrapedCount }}</div>
                    <div class="stat-sub">{{ round($scrapedPct) }}% of catalog</div>
                </div>
                <div class="stat-card glass">
                    <div class="stat-label">Manual entries</div>
                    <div class="stat-value warn">{{ $manualCount }}</div>
                    <div class="stat-sub">{{ round($manualPct) }}% of catalog</div>
                </div>
                <div class="stat-card glass">
                    <div class="stat-label">Missing covers</div>
                    <div class="stat-value {{ $brokenCovers > 0 ? 'err' : 'ok' }}">{{ $brokenCovers }}</div>
                    <div class="stat-sub">{{ $brokenCovers > 0 ? 'Needs attention' : 'All covers present' }}</div>
                </div>
            </div>

            {{-- ANALYTICS / CHARTS ROW --}}
            <div class="charts-grid">

                {{-- Donut Chart: Catalog Composition --}}
                <div class="chart-card glass">
                    <div>
                        <h2 class="chart-title">Catalog composition</h2>
                        <p class="chart-sub">Breakdown of scraped vs manual vs missing covers</p>
                    </div>

                    <div class="donut-wrap">
                        <svg class="donut-svg" viewBox="0 0 120 120" aria-hidden="true">
                            <circle cx="60" cy="60" r="{{ $r }}" fill="none"
                                stroke="rgba(255,255,255,0.08)" stroke-width="14"></circle>

                            {{-- Scraped --}}
                            <circle cx="60" cy="60" r="{{ $r }}" fill="none"
                                stroke="#6ee7b7" stroke-width="14"
                                stroke-dasharray="{{ $scrapedLen }} {{ $c }}" stroke-dashoffset="0">
                            </circle>

                            {{-- Manual --}}
                            <circle cx="60" cy="60" r="{{ $r }}" fill="none"
                                stroke="#f5c451" stroke-width="14"
                                stroke-dasharray="{{ $manualLen }} {{ $c }}"
                                stroke-dashoffset="-{{ $scrapedLen }}"></circle>

                            {{-- Missing covers --}}
                            <circle cx="60" cy="60" r="{{ $r }}" fill="none"
                                stroke="#f43f5e" stroke-width="14"
                                stroke-dasharray="{{ $brokenLen }} {{ $c }}"
                                stroke-dashoffset="-{{ $scrapedLen + $manualLen }}"></circle>
                        </svg>

                        <div class="donut-legend">
                            <div class="legend-row">
                                <span class="legend-dot ok"></span>
                                <span><strong>{{ $scrapedCount }}</strong> scraped ({{ round($scrapedPct) }}%)</span>
                            </div>
                            <div class="legend-row">
                                <span class="legend-dot gold"></span>
                                <span><strong>{{ $manualCount }}</strong> manual ({{ round($manualPct) }}%)</span>
                            </div>
                            <div class="legend-row">
                                <span class="legend-dot err"></span>
                                <span><strong>{{ $brokenCovers }}</strong> missing covers</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Latest Run Breakdown Bars --}}
                <div class="chart-card glass">
                    <div>
                        <h2 class="chart-title">Latest scrape breakdown</h2>
                        <p class="chart-sub">
                            @if ($lastRun)
                                Last run on <strong>{{ $lastRun->site }}</strong> · {{ $lastRun->duration }} ·
                                trigger: {{ $lastRun->trigger }}
                            @else
                                No scrape runs recorded yet
                            @endif
                        </p>
                    </div>

                    <div class="run-bars">
                        <div class="run-bar-row">
                            <div class="run-bar-head">
                                <span>Inserted (new series)</span>
                                <span>{{ $runInserted }} / {{ $runTotal }}</span>
                            </div>
                            <div class="run-bar-track">
                                <div class="run-bar-fill inserted"
                                    style="width: {{ round(($runInserted / $runTotal) * 100) }}%;"></div>
                            </div>
                        </div>

                        <div class="run-bar-row">
                            <div class="run-bar-head">
                                <span>Updated (existing series)</span>
                                <span>{{ $runUpdated }} / {{ $runTotal }}</span>
                            </div>
                            <div class="run-bar-track">
                                <div class="run-bar-fill updated"
                                    style="width: {{ round(($runUpdated / $runTotal) * 100) }}%;"></div>
                            </div>
                        </div>

                        <div class="run-bar-row">
                            <div class="run-bar-head">
                                <span>Skipped</span>
                                <span>{{ $runSkipped }} / {{ $runTotal }}</span>
                            </div>
                            <div class="run-bar-track">
                                <div class="run-bar-fill skipped"
                                    style="width: {{ round(($runSkipped / $runTotal) * 100) }}%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- SITES TABLE --}}
            <div class="section-bar">
                <h2 class="section-title">Sites</h2>
                <span class="section-meta">{{ $siteStats->count() ?? 0 }} configured</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Site</th>
                            <th>Table</th>
                            <th>Status</th>
                            <th>Series</th>
                            <th>Last scraped</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siteStats as $s)
                            <tr>
                                <td><strong>{{ $s['site']->name }}</strong></td>
                                <td><span class="code-pill">{{ $s['site']->table_name }}</span></td>
                                <td>
                                    <span class="pill {{ $s['site']->enabled ? 'ok' : 'err' }}">
                                        ● {{ $s['site']->enabled ? 'enabled' : 'disabled' }}
                                    </span>
                                </td>
                                <td><strong>{{ $s['series_count'] }}</strong></td>
                                <td>
                                    @if ($s['last_scraped_at'])
                                        {{ \Carbon\Carbon::createFromTimestamp($s['last_scraped_at'], 'UTC')->diffForHumans() }}
                                    @else
                                        <span class="faint">never</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- RECENT RUNS TABLE --}}
            <div class="section-bar">
                <h2 class="section-title">Recent runs</h2>
                <span class="section-meta">{{ $recentLogs->count() }} shown</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>Site</th>
                            <th>Status</th>
                            <th>Inserted</th>
                            <th>Updated</th>
                            <th>Skipped</th>
                            <th>Duration</th>
                            <th>Trigger</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogs as $log)
                            <tr>
                                <td>{{ $log->started_ago }}</td>
                                <td><strong>{{ $log->site }}</strong></td>
                                <td>
                                    <span class="pill {{ $log->status === 'ok' ? 'ok' : 'err' }}">
                                        {{ strtoupper($log->status) }}
                                    </span>
                                </td>
                                <td><strong style="color:var(--ok);">+{{ $log->inserted }}</strong></td>
                                <td><strong style="color:var(--accent-hi);">~{{ $log->updated }}</strong></td>
                                <td class="muted">{{ $log->skipped }}</td>
                                <td class="muted">{{ $log->duration }}</td>
                                <td><span class="pill">{{ $log->trigger }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="muted" style="text-align:center; padding:32px;">
                                    No runs yet. Run <code>php artisan scrape:site arenascan</code> in terminal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- LATEST CATALOG ENTRIES --}}
            <div class="section-bar">
                <h2 class="section-title">Latest catalog entries</h2>
                <span class="section-meta">Last 20 scraped</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Chapter</th>
                            <th>Published</th>
                            <th>Source</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestCatalog as $m)
                            <tr>
                                <td><strong>{{ $m->title }}</strong></td>
                                <td><span class="chapter-num">Ch. {{ $m->latest_chapter }}</span></td>
                                <td class="muted">{{ $m->ago }}</td>
                                <td><span class="pill">{{ $m->source }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted" style="text-align:center; padding:32px;">
                                    No catalog data yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </section>

</body>

</html>
