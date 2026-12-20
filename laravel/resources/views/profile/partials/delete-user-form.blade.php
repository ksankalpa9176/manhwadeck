<section>
    <header>
        <h3 style="font-family:var(--serif); font-weight:400; font-size:24px; line-height:1.1;">Delete Account</h3>
        <p style="font-size:13.5px; color:var(--muted); margin-top:4px; margin-bottom:18px;">
            Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting
            your account, please download any data or information that you wish to retain.
        </p>
    </header>

    <button type="button" class="btn-danger"
        onclick="document.getElementById('confirm-user-deletion').classList.add('is-open')">
        Delete account
    </button>

    <div id="confirm-user-deletion" class="modal" aria-hidden="true">
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-card glass"
            onclick="event.stopPropagation()">
            @csrf
            @method('delete')

            <h3 class="modal-title">Are you sure you want to delete your account?</h3>
            <p class="modal-sub">
                Please enter your password to confirm you would like to permanently delete your account.
            </p>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Password">
                @error('password', 'userDeletion')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-ghost"
                    onclick="document.getElementById('confirm-user-deletion').classList.remove('is-open')">
                    Cancel
                </button>
                <button type="submit" class="btn-danger">Delete account</button>
            </div>
        </form>
    </div>
</section>

<script>
    (function() {
        const modal = document.getElementById('confirm-user-deletion');
        if (!modal) return;
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.remove('is-open');
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                modal.classList.remove('is-open');
            }
        });
    })();
</script>