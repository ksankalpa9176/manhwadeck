<section>
    <header>
        <h3 style="font-family:var(--serif); font-weight:400; font-size:24px; line-height:1.1;">Profile Information</h3>
        <p style="font-size:13.5px; color:var(--muted); margin-top:4px; margin-bottom:18px;">
            Update your account's profile information and email address.
        </p>
    </header>

    <form id="send-verification-form" method="post" action="{{ route('verification.send') }}" style="display:none;">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="field">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus
                autocomplete="name" placeholder="Your name">
            @error('name')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                autocomplete="username" placeholder="you@example.com">
            @error('email')
                <p class="error-msg">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <p style="font-size:12.5px; color:var(--gold); margin-top:8px;">
                    Your email address is unverified.
                    <button form="send-verification-form" type="submit"
                        style="background:none; border:0; color:var(--accent-hi); cursor:pointer; text-decoration:underline; font-weight:600;">
                        Click here to re-send the verification email.
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="status-msg" style="margin-top:6px;">
                        A new verification link has been sent to your email address.
                    </p>
                @endif
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Save changes</button>

            @if (session('status') === 'profile-updated')
                <span class="status-msg">✓ Saved.</span>
            @endif
        </div>
    </form>
</section>