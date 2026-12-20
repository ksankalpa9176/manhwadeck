<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Log in — ManhwaDeck</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink:#0a090e; --board:#100f16; --surface:#1a1822;
            --line:rgba(255,255,255,.09); --line-hi:rgba(255,255,255,.18);
            --text:#f4f1eb; --muted:#b0acbb; --faint:#8d899a;
            --accent:#e11d48; --accent-hi:#f43f5e; --gold:#f5c451; --ok:#6ee7b7;
            --serif:'Instrument Serif', Georgia, serif;
            --sans:'Inter', system-ui, sans-serif;
        }
        * { box-sizing:border-box; margin:0; padding:0; }
        body {
            background:
                radial-gradient(1100px 560px at 88% 980px, rgba(225,29,72,.08), transparent 62%),
                radial-gradient(900px 520px at 4% 600px, rgba(99,102,241,.07), transparent 62%),
                var(--ink);
            color:var(--text); font-family:var(--sans); font-size:15px; line-height:1.5;
            min-height:100vh; display:flex; align-items:center; justify-content:center;
            padding:24px; -webkit-font-smoothing:antialiased;
        }
        a { color:inherit; text-decoration:none; }
        .auth-card {
            width:100%; max-width:420px; padding:36px 32px;
            border-radius:26px;
            background: linear-gradient(150deg, rgba(255,255,255,.12), rgba(255,255,255,.03));
            border:1px solid var(--line-hi);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.2), 0 30px 80px rgba(0,0,0,.7);
            backdrop-filter: blur(22px);
        }
        .auth-logo {
            display:inline-flex; align-items:center; gap:10px;
            font-family:var(--serif); font-size:24px; margin-bottom:18px;
        }
        .auth-logo img { width:36px; height:36px; object-fit:contain; }
        .auth-eyebrow {
            font-family:var(--serif); font-style:italic; font-size:16px;
            color:var(--gold); margin-bottom:4px;
        }
        h1 {
            font-family:var(--serif); font-weight:400; font-size:38px;
            line-height:1; margin-bottom:18px;
        }
        .field { margin-bottom:14px; }
        .field label { display:block; font-size:12.5px; color:var(--muted); margin-bottom:6px; }
        .field input {
            width:100%; height:44px; padding:0 14px; border-radius:12px;
            border:1px solid var(--line-hi); background:rgba(255,255,255,.06);
            color:var(--text); font:inherit; font-size:14.5px; outline:none;
        }
        .field input:focus { border-color:var(--accent); background:rgba(255,255,255,.09); }
        .row {
            display:flex; align-items:center; justify-content:space-between;
            margin:10px 0 18px; font-size:13px; color:var(--muted);
        }
        .row a { color:var(--accent-hi); font-weight:600; }
        .btn-primary {
            width:100%; height:46px; border-radius:999px; border:0;
            background:var(--accent); color:#fff; font-size:14.5px; font-weight:600;
            cursor:pointer; box-shadow:0 10px 24px rgba(225,29,72,.35);
        }
        .btn-primary:hover { background:var(--accent-hi); }
        .error-msg { color:#fda4af; font-size:12.5px; margin-top:5px; }
        .auth-foot { margin-top:18px; font-size:13px; color:var(--muted); text-align:center; }
        .auth-foot a { color:var(--accent-hi); font-weight:600; }
    </style>
</head>
<body>
    <div class="auth-card">
        <a href="{{ route('feed') }}" class="auth-logo">
            <img src="{{ asset('images/logo.png') }}" alt="ManhwaDeck">
            <span>ManhwaDeck</span>
        </a>

        <p class="auth-eyebrow">Welcome back</p>
        <h1>Log in</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="row">
                <label style="display:inline-flex;align-items:center;gap:6px;">
                    <input type="checkbox" name="remember" style="width:auto;height:auto;"> Remember me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="btn-primary">Log in</button>

            <p class="auth-foot">
                Don't have an account? <a href="{{ route('register') }}">Join</a>
            </p>
        </form>
    </div>
</body>
</html>