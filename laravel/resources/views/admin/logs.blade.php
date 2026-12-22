<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Scrape Logs — ManhwaDeck Admin</title>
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
            transition: color .2s, background .2s;
        }

        .board-link:hover {
            color: var(--text);
            background: rgba(255, 255, 255, .09);
        }

        .board-link.is-current {
            color: var(--text);
            background: rgba(255, 255, 255, .08);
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
            background: rgba(255, 255, 255, .07);
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .board-btn:hover {
            background: rgba(255, 255, 255, .14);
        }

        .profile-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, .07);
            transition: background .2s, border-color .2s;
        }

        .profile-btn:hover {
            background: rgba(255, 255, 255, .15);
            border-color: rgba(255, 255, 255, .35);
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
            padding: 12px 16px;
            border-bottom: 1px solid var(--line);
            vertical-align: top;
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

        details summary {
            cursor: pointer;
            color: var(--accent-hi);
            font-weight: 600;
        }

        pre {
            background: rgba(8, 7, 12, .85);
            border: 1px solid var(--line);
            padding: 12px;
            border-radius: 10px;
            font-size: 12px;
            overflow: auto;
            max-height: 320px;
            margin: 8px 0;
            white-space: pre-wrap;
            word-break: break-word;
            color: var(--muted);
        }

        .pagination-wrap {
            margin-top: 32px;
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 1;
        }

        .pagination-wrap a,
        .pagination-wrap span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, .06);
            color: var(--text);
            font-size: 13px;
            margin: 0 2px;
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

            <div class="admin-head">
                <p class="admin-eyebrow">History</p>
                <h1 class="admin-title">Scrape Logs</h1>
            </div>

            <div class="admin-tabs">
                <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                <a href="{{ route('admin.catalog') }}" class="admin-tab">Catalog Moderation</a>
                <a href="{{ route('admin.logs') }}" class="admin-tab active">Scrape Logs</a>
                <a href="{{ route('admin.sites.index') }}" class="admin-tab">Sites</a>
                <a href="{{ route('feed') }}" target="_blank" class="admin-tab gold">Feed →</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>When</th>
                            <th>Site</th>
                            <th>Status</th>
                            <th>Result</th>
                            <th>Duration</th>
                            <th>Trigger</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="faint">#{{ $log->id }}</td>
                                <td>{{ $log->started_ago }}</td>
                                <td><strong>{{ $log->site }}</strong></td>
                                <td>
                                    <span class="pill {{ $log->status === 'ok' ? 'ok' : 'err' }}">
                                        {{ strtoupper($log->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($log->status === 'ok')
                                        <strong style="color:var(--ok);">+{{ $log->inserted }} new</strong>
                                        · <strong style="color:var(--accent-hi);">~{{ $log->updated }} upd</strong>
                                        · {{ $log->skipped }} skip
                                    @else
                                        <span
                                            style="color:#fda4af;">{{ \Illuminate\Support\Str::limit($log->error, 80) }}</span>
                                    @endif
                                </td>
                                <td class="muted">{{ $log->duration }}</td>
                                <td><span class="pill">{{ $log->trigger }}</span></td>
                                <td>
                                    <details>
                                        <summary>view</summary>
                                        <div
                                            style="margin-top:8px; font-size:12.5px; color:var(--muted); line-height:1.6;">
                                            <div><strong>Site:</strong> {{ $log->site }} @if ($log->table_name)
                                                    ({{ $log->table_name }})
                                                @endif
                                            </div>
                                            <div><strong>Trigger:</strong> {{ $log->trigger }} @if ($log->user_id)
                                                    · user #{{ $log->user_id }}
                                                @endif
                                            </div>
                                            <div><strong>Result:</strong>
                                                <span style="color:var(--ok);">+{{ $log->inserted }} inserted</span> ·
                                                <span style="color:var(--accent-hi);">~{{ $log->updated }}
                                                    updated</span> ·
                                                {{ $log->skipped }} skipped ·
                                                {{ $log->chapter_changes }} chapter changes
                                            </div>
                                            <div><strong>Duration:</strong> {{ $log->duration }}</div>
                                        </div>
                                        @if ($log->error)
                                            <div style="margin-top:8px;"><strong>Error:</strong></div>
                                            <pre>{{ $log->error }}</pre>
                                        @endif
                                        @if ($log->output_tail)
                                            <div style="margin-top:8px;"><strong>Output tail:</strong></div>
                                            <pre>{{ $log->output_tail }}</pre>
                                        @endif
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="muted" style="text-align:center; padding:36px;">No logs yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">{{ $logs->links() }}</div>

        </div>
    </section>
</body>

</html>