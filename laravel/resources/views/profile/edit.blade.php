<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Profile — ManhwaDeck</title>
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
            max-width: 1100px;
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

        /* nav */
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

        .profile-head {
            padding: 28px 0 20px;
        }

        .profile-eyebrow {
            font-family: var(--serif);
            font-style: italic;
            font-size: 18px;
            color: var(--gold);
            line-height: 1;
            margin-bottom: 6px;
        }

        .profile-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1;
            letter-spacing: -0.015em;
        }

        .profile-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
            position: relative;
            z-index: 1;
        }

        .profile-card {
            padding: 26px;
            border-radius: 22px;
        }

        /* Dark glass form classes used by partials */
        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .field input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1px solid var(--line-hi);
            background: rgba(255, 255, 255, 0.06);
            color: var(--text);
            font: inherit;
            font-size: 14.5px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .field input:focus {
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.09);
        }

        .field input::placeholder {
            color: var(--faint);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
        }

        .btn-primary {
            height: 44px;
            padding: 0 22px;
            border-radius: 999px;
            border: 0;
            background: var(--accent);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(225, 29, 72, 0.35);
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: var(--accent-hi);
        }

        .btn-danger {
            height: 44px;
            padding: 0 22px;
            border-radius: 999px;
            border: 1px solid rgba(225, 29, 72, 0.45);
            background: rgba(225, 29, 72, 0.12);
            color: #fda4af;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-danger:hover {
            background: rgba(225, 29, 72, 0.24);
        }

        .btn-ghost {
            height: 44px;
            padding: 0 20px;
            border-radius: 999px;
            border: 1px solid var(--line-hi);
            background: transparent;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .status-msg {
            color: var(--ok);
            font-size: 13px;
        }

        .error-msg {
            color: #fda4af;
            font-size: 12.5px;
            margin-top: 4px;
        }

        /* Delete modal */
        .modal {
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

        .modal.is-open {
            display: flex;
        }

        .modal-card {
            width: 100%;
            max-width: 440px;
            border-radius: 22px;
            padding: 26px;
            background: linear-gradient(150deg, rgba(40, 38, 52, 0.94), rgba(20, 19, 28, 0.96));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 30px 80px rgba(0, 0, 0, 0.8);
        }

        .modal-title {
            font-family: var(--serif);
            font-weight: 400;
            font-size: 26px;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .modal-sub {
            font-size: 13.5px;
            color: var(--muted);
            margin-bottom: 16px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px;
        }

        @media (max-width: 640px) {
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
                        <a href="{{ route('profile.edit') }}" class="board-link is-current">Profile</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="board-link admin">Admin</a>
                        @endif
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

            <div class="profile-head">
                <p class="profile-eyebrow">Account</p>
                <h1 class="profile-title">Profile</h1>
            </div>

            <div class="profile-stack">
                <div class="profile-card glass">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="profile-card glass">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="profile-card glass">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </section>
</body>

</html>