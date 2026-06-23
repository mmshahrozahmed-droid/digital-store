<?php require_once 'views/header.php'; ?>

<div class="auth-box">
    <div style="text-align:center;margin-bottom:1.75rem;">
        <div style="width:56px;height:56px;background:linear-gradient(135deg,#6366f1,#a855f7);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;box-shadow:0 8px 24px rgba(99,102,241,.35);">
            <svg width="26" height="26" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <h2 style="font-size:1.7rem;font-weight:800;color:var(--secondary);">Create Account</h2>
        <p style="color:var(--text-muted);font-size:.9rem;margin-top:.25rem;">Join the Digital Store community</p>
    </div>

    <?php if (isset($error)): ?>
        <p class="error">⚠ <?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=register_process">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
                <label for="reg-fname">First Name</label>
                <input type="text" id="reg-fname" name="first_name" placeholder="John" required>
            </div>
            <div class="form-group">
                <label for="reg-lname">Last Name</label>
                <input type="text" id="reg-lname" name="last_name" placeholder="Doe" required>
            </div>
        </div>
        <div class="form-group">
            <label for="reg-username">Username</label>
            <input type="text" id="reg-username" name="username" placeholder="Choose a unique username" required autocomplete="username">
        </div>
        <div class="form-group">
            <label for="reg-email">Email Address</label>
            <input type="email" id="reg-email" name="email" placeholder="you@example.com" required autocomplete="email">
        </div>
        <div class="form-group">
            <label for="reg-role">I want to…</label>
            <select id="reg-role" name="role">
                <option value="buyer">🛍️ Buy Digital Products</option>
                <option value="seller">💰 Sell Digital Products</option>
            </select>
        </div>
        <div class="form-group">
            <label for="reg-pass">Password</label>
            <input type="password" id="reg-pass" name="password" placeholder="Create a strong password" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary" id="register-btn" style="margin-top:.5rem;">
            Create Account
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </button>
    </form>

    <p class="auth-switch">Already have an account? <a href="index.php?action=login">Login here</a></p>
</div>

<?php require_once 'views/footer.php'; ?>
