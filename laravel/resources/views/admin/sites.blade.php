<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Sites — ManhwaDeck Admin</title>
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
            --line: rgba(255, 255, 255, .09);
            --line-hi: rgba(255, 255, 255, .18);
            --text: #f4f1eb;
            --muted: #b0acbb;
            --faint: #8d899a;
            --accent: #e11d48;
            --accent-hi: #f43f5e;
            --gold: #f5c451;
            --ok: #6ee7b7;
            --serif: 'Instrument Serif', Georgia, serif;
            --sans: 'Inter', system-ui, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background:
                radial-gradient(1100px 560px at 88% 980px, rgba(225, 29, 72, .08), transparent 62%),
                radial-gradient(900px 520px at 4% 600px, rgba(99, 102, 241, .07), transparent 62%),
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

        button {
            font-family: inherit;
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
                radial-gradient(720px 380px at 78% 12%, rgba(225, 29, 72, .16), transparent 64%),
                radial-gradient(640px 320px at 12% 26%, rgba(245, 196, 81, .09), transparent 66%),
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
        }

        .board-logo-mark {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .35);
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
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
        }

        .board-link:hover {
            color: var(--text);
            background: rgba(255, 255, 255, .09);
        }

        .board-link.admin {
            color: var(--gold);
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
            background: rgba(255, 255, 255, .07);
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .board-btn:hover {
            background: rgba(255, 255, 255, .14);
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
            letter-spacing: -.015em;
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
            background: rgba(255, 255, 255, .06);
            color: var(--muted);
            font-size: 13.5px;
            font-weight: 600;
        }

        .admin-tab:hover {
            background: rgba(255, 255, 255, .12);
            color: var(--text);
        }

        .admin-tab.active {
            background: rgba(255, 255, 255, .14);
            border-color: rgba(255, 255, 255, .4);
            color: var(--text);
        }

        .admin-tab.gold {
            color: var(--gold);
            border-color: rgba(245, 196, 81, .35);
        }

        .alert-ok {
            position: relative;
            z-index: 1;
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(20, 50, 30, .65);
            border: 1px solid rgba(110, 231, 183, .35);
            color: var(--ok);
            margin-bottom: 20px;
            font-size: 13.5px;
        }

        .table-wrap {
            position: relative;
            z-index: 1;
            overflow-x: auto;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .025);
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
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, .035);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, .06);
            color: var(--muted);
        }

        .pill.ok {
            border-color: rgba(110, 231, 183, .35);
            background: rgba(110, 231, 183, .1);
            color: var(--ok);
        }

        .pill.err {
            border-color: rgba(225, 29, 72, .4);
            background: rgba(225, 29, 72, .12);
            color: #fda4af;
        }

        .code-pill {
            background: rgba(10, 9, 14, .7);
            border: 1px solid rgba(255, 255, 255, .12);
            padding: 2px 8px;
            border-radius: 7px;
            color: #7cc4ff;
            font-size: 12px;
        }

        .btn-toggle {
            height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, .07);
            color: var(--text);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-toggle:hover {
            background: rgba(255, 255, 255, .15);
        }

        .btn-toggle.danger {
            border-color: rgba(225, 29, 72, .4);
            background: rgba(225, 29, 72, .12);
            color: #fda4af;
        }

        @media (max-width:640px) {
            .board {
                padding: 0 16px 28px;
                border-radius: 22px;
            }

            .board-nav {
                grid-template-columns: minmax(0, 1fr) auto;
                grid-template-areas: "logo auth" "links links";
            }

            .board-links {
                padding-inline-start: 0;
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
                    <a href="{{ route('tracking.index') }}" class="board-link">My list</a>
                    <a href="{{ route('admin.dashboard') }}" class="board-link admin">Admin</a>
                </div>
                <div></div>
                <div class="nav-auth">
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="board-btn">Log out</button>
                    </form>
                </div>
            </nav>

            <div class="admin-head">
                <p class="admin-eyebrow">Sources</p>
                <h1 class="admin-title">Scraper Sites</h1>
            </div>

            <div class="admin-tabs">
                <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                <a href="{{ route('admin.logs') }}" class="admin-tab">Scrape Logs</a>
                <a href="{{ route('admin.sites.index') }}" class="admin-tab active">Sites</a>
                <a href="{{ route('feed') }}" target="_blank" class="admin-tab gold">Feed →</a>
            </div>

            @if (session('ok'))
                <div class="alert-ok">✓ {{ session('ok') }}</div>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Table</th>
                            <th>Base URL</th>
                            <th>Python module</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sites as $s)
                            <tr>
                                <td><strong>{{ $s->name }}</strong></td>
                                <td><span class="code-pill">{{ $s->table_name }}</span></td>
                                <td class="muted">{{ $s->base_url }}</td>
                                <td class="muted">{{ $s->python_module }}</td>
                                <td>
                                    <span class="pill {{ $s->enabled ? 'ok' : 'err' }}">
                                        ● {{ $s->enabled ? 'enabled' : 'disabled' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="post" action="{{ route('admin.sites.toggle', $s) }}">
                                        @csrf
                                        <button type="submit" class="btn-toggle {{ $s->enabled ? 'danger' : '' }}">
                                            {{ $s->enabled ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="muted" style="text-align:center; padding:36px;">
                                    No sites registered.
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
