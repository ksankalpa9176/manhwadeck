<section>
    <header>
        <h3 style="font-family:var(--serif); font-weight:400; font-size:24px; line-height:1.1;">Update Password</h3>
        <p style="font-size:13.5px; color:var(--muted); margin-top:4px; margin-bottom:18px;">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="field">
            <label for="update_password_current_password">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password"
                autocomplete="current-password" placeholder="Current password">
            @error('current_password', 'updatePassword')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="update_password_password">New Password</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                placeholder="New password">
            @error('password', 'updatePassword')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="update_password_password_confirmation">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                autocomplete="new-password" placeholder="Confirm new password">
            @error('password_confirmation', 'updatePassword')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Save password</button>

            @if (session('status') === 'password-updated')
                <span class="status-msg">✓ Saved.</span>
            @endif
        </div>
    </form>
</section>