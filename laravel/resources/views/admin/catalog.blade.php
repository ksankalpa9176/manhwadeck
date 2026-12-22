<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Catalog Moderation — ManhwaDeck Admin</title>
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

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        button,
        select,
        input {
            font-family: inherit;
        }

        :focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
            border-radius: 6px;
        }

        .board-logo-img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .page-shell {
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

        .admin-head {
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
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1;
            letter-spacing: -0.015em;
        }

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
        }

        .admin-tab:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--text);
        }

        .admin-tab.active {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.4);
            color: var(--text);
        }

        .admin-tab.gold {
            color: var(--gold);
            border-color: rgba(245, 196, 81, 0.35);
        }

        /* ── FILTER BARS & DROPDOWNS ── */
        .mod-section-label {
            position: relative;
            z-index: 1;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin: 0 0 8px;
        }

        .filter-row {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
            align-items: center;
        }

        .filter-tab {
            height: 36px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.05);
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }

        .filter-tab:hover {
            background: rgba(255, 255, 255, 0.11);
            color: var(--text);
        }

        .filter-tab.active {
            background: rgba(255, 255, 255, 0.14);
            color: var(--text);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .filter-tab .count {
            font-size: 11.5px;
            color: var(--faint);
            font-variant-numeric: tabular-nums;
        }

        .filter-tab.active .count {
            color: var(--text);
        }

        .filter-tab.unsafe-tab.active {
            border-color: rgba(225, 29, 72, 0.5);
            color: #fda4af;
            background: rgba(225, 29, 72, 0.14);
        }

        .filter-tab.safe-tab.active {
            border-color: rgba(110, 231, 183, 0.5);
            color: var(--ok);
            background: rgba(110, 231, 183, 0.12);
        }

        /* Toolbar with dropdowns */
        .mod-form {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--line);
        }

        .mod-field {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .mod-field label {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        .mod-select {
            height: 38px;
            min-width: 170px;
            padding: 0 34px 0 14px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background-color: rgba(16, 15, 22, 0.92);
            color: var(--text);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23b0acbb' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .mod-select:hover {
            border-color: rgba(255, 255, 255, 0.35);
        }

        .mod-select:focus {
            border-color: var(--accent);
        }

        .mod-select option {
            background: #14121b;
            color: var(--text);
        }

        .mod-search {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        .mod-search input {
            width: 220px;
            height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.07);
            color: var(--text);
            font: inherit;
            font-size: 13.5px;
            outline: none;
        }

        .mod-search input::placeholder {
            color: var(--faint);
        }

        .mod-search button {
            height: 38px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.09);
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .mod-reset {
            height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: transparent;
            color: var(--muted);
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .mod-reset:hover {
            color: var(--text);
            background: rgba(255, 255, 255, 0.08);
        }

        .flash {
            position: relative;
            z-index: 1;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-size: 13.5px;
            background: rgba(20, 50, 30, 0.65);
            border: 1px solid rgba(110, 231, 183, 0.35);
            color: var(--ok);
        }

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

        .thumb {
            width: 42px;
            height: 58px;
            border-radius: 8px;
            object-fit: cover;
            display: block;
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.15);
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
            white-space: nowrap;
        }

        .pill.ok {
            border-color: rgba(110, 231, 183, 0.35);
            background: rgba(110, 231, 183, 0.1);
            color: var(--ok);
        }

        .pill.err {
            border-color: rgba(225, 29, 72, 0.4);
            background: rgba(225, 29, 72, 0.12);
            color: #fda4af;
        }

        .pill.gold {
            border-color: rgba(245, 196, 81, 0.35);
            background: rgba(245, 196, 81, 0.1);
            color: var(--gold);
        }

        .toggle-btn {
            height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.07);
            color: var(--text);
            transition: background 0.2s, border-color 0.2s;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .toggle-btn.to-adult {
            border-color: rgba(225, 29, 72, 0.45);
            color: #fda4af;
            background: rgba(225, 29, 72, 0.1);
        }

        .toggle-btn.to-safe {
            border-color: rgba(110, 231, 183, 0.45);
            color: var(--ok);
            background: rgba(110, 231, 183, 0.1);
        }

        .muted {
            color: var(--muted);
        }

        .faint {
            color: var(--faint);
        }

        .default-pagination {
    margin-top: 32px;
    display: flex;
    justify-content: center;
    position: relative;
    z-index: 1;
}

.default-pagination nav,
.default-pagination nav > div,
.default-pagination ul {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 6px;
    list-style: none;
}

.default-pagination a,
.default-pagination span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    padding: 0 13px;
    border-radius: 999px;
    border: 1px solid var(--line-hi);
    background: rgba(255, 255, 255, 0.06);
    color: var(--muted);
    font-size: 13.5px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
    transition: background 0.2s, color 0.2s, border-color 0.2s;
}

.default-pagination a:hover {
    background: rgba(255, 255, 255, 0.14);
    color: var(--text);
}

.default-pagination .active span,
.default-pagination [aria-current="page"] {
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.45);
    color: var(--text);
}

.default-pagination .disabled span,
.default-pagination [aria-disabled="true"] {
    opacity: 0.4;
    cursor: not-allowed;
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

            .mod-search {
                margin-left: 0;
                width: 100%;
            }

            .mod-search input {
                flex: 1;
                width: auto;
            }

            .mod-field {
                width: 100%;
            }

            .mod-select {
                width: 100%;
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
                            aria-label="New chapter notifications">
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
                        <a href="{{ route('admin.dashboard') }}" class="board-link admin">Admin</a>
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

            <div class="admin-head">
                <p class="admin-eyebrow">Content Moderation</p>
                <h1 class="admin-title">Catalog Moderation</h1>
            </div>

            <div class="admin-tabs">
                <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                <a href="{{ route('admin.catalog') }}" class="admin-tab active">Catalog Moderation</a>
                <a href="{{ route('admin.logs') }}" class="admin-tab">Scrape Logs</a>
                <a href="{{ route('admin.sites.index') }}" class="admin-tab">Sites</a>
                <a href="{{ route('feed') }}" target="_blank" class="admin-tab gold">Feed →</a>
            </div>

            @if (session('ok'))
                <div class="flash">✓ {{ session('ok') }}</div>
            @endif

            {{-- SAFETY STATUS PILLS --}}
            <p class="mod-section-label">Safety status</p>
            <div class="filter-row">
                <a href="{{ route('admin.catalog', array_filter(['filter' => 'all', 'site' => $site, 'scrape' => $scrape, 'q' => $q])) }}"
                    class="filter-tab {{ $filter === 'all' ? 'active' : '' }}">
                    All <span class="count">{{ $allCount }}</span>
                </a>
                <a href="{{ route('admin.catalog', array_filter(['filter' => 'safe', 'site' => $site, 'scrape' => $scrape, 'q' => $q])) }}"
                    class="filter-tab safe-tab {{ $filter === 'safe' ? 'active' : '' }}">
                    Safe <span class="count">{{ $safeCount }}</span>
                </a>
                <a href="{{ route('admin.catalog', array_filter(['filter' => 'unsafe', 'site' => $site, 'scrape' => $scrape, 'q' => $q])) }}"
                    class="filter-tab unsafe-tab {{ $filter === 'unsafe' ? 'active' : '' }}">
                    Adult / Unsafe <span class="count">{{ $unsafeCount }}</span>
                </a>
            </div>

            {{-- TOOLBAR: SITE DROPDOWN + SCRAPE CYCLE DROPDOWN + SEARCH --}}
            <form method="get" action="{{ route('admin.catalog') }}" class="mod-form" id="modFilterForm">
                <input type="hidden" name="filter" value="{{ $filter }}">

                <div class="mod-field">
                    <label for="siteSelect">Site</label>
                    <select name="site" id="siteSelect" class="mod-select" onchange="this.form.submit()">
                        <option value="all">All sites ({{ $allCount }})</option>
                        @foreach ($sites as $s)
                            <option value="{{ $s->id }}"
                                {{ (string) $site === (string) $s->id ? 'selected' : '' }}>
                                {{ $s->name }} ({{ $siteCounts[$s->id] ?? 0 }})
                            </option>
                        @endforeach
                        <option value="manual" {{ $site === 'manual' ? 'selected' : '' }}>
                            Manual ({{ $manualCount }})
                        </option>
                    </select>
                </div>

                <div class="mod-field">
                    <label for="scrapeSelect">Scrape cycle</label>
                    <select name="scrape" id="scrapeSelect" class="mod-select" onchange="this.form.submit()">
                        <option value="all">All cycles ({{ $allCount }})</option>
                        @foreach ($scrapeRuns as $run)
                            <option value="{{ $run->id }}"
                                {{ (string) $scrape === (string) $run->id ? 'selected' : '' }}>
                                #{{ $run->id }} · {{ $run->site }} ({{ $run->items_count }})
                            </option>
                        @endforeach
                        <option value="no-cycle" {{ $scrape === 'no-cycle' ? 'selected' : '' }}>
                            No cycle / Manual ({{ $noCycleCount }})
                        </option>
                    </select>
                </div>

                <div class="mod-search">
                    <input type="search" name="q" value="{{ $q }}"
                        placeholder="Search titles...">
                    <button type="submit">Search</button>
                </div>

                @if ($filter !== 'all' || $site !== 'all' || $scrape !== 'all' || $q !== '')
                    <a href="{{ route('admin.catalog') }}" class="mod-reset">Reset</a>
                @endif
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px;">Cover</th>
                            <th>Title</th>
                            <th>Latest Ch.</th>
                            <th>Scrape #</th>
                            <th>Source / Site</th>
                            <th>Status</th>
                            <th style="width:150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($manhwas as $m)
                            <tr>
                                <td>
                                    @if ($m->cover_url)
                                        <img src="{{ $m->cover_url }}" alt="" class="thumb" loading="lazy"
                                            referrerpolicy="no-referrer" onerror="this.style.display='none'">
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $m->title }}</strong>
                                </td>
                                <td>
                                    @if ($m->latest_chapter)
                                        <span style="color:var(--gold);font-weight:600;">Ch.
                                            {{ $m->latest_chapter }}</span>
                                    @else
                                        <span class="faint">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($m->last_scrape_log_id)
                                        <span class="pill">#{{ $m->last_scrape_log_id }}</span>
                                    @else
                                        <span class="faint">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($m->site)
                                        <span class="pill gold">{{ $m->site->name }}</span>
                                    @else
                                        <span class="pill">{{ $m->source ?? 'manual' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($m->is_safe)
                                        <span class="pill ok">Safe</span>
                                    @else
                                        <span class="pill err">Adult / Unsafe</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="post" action="{{ route('admin.manhwa.toggleSafe', $m) }}">
                                        @csrf
                                        <button type="submit"
                                            class="toggle-btn {{ $m->is_safe ? 'to-adult' : 'to-safe' }}">
                                            {{ $m->is_safe ? 'Mark Adult' : 'Mark Safe' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="muted" style="text-align:center; padding:36px;">
                                    No titles found for this source/cycle/filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="default-pagination">
                {{ $manhwas->withQueryString()->links() }}
            </div>

        </div>
    </section>
</body>

</html>
