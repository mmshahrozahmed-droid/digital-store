<?php require_once 'views/header.php'; ?>

<div class="auth-box">
    <div style="text-align:center;margin-bottom:1.75rem;">
        <div style="width:56px;height:56px;background:linear-gradient(135deg,#6366f1,#a855f7);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;box-shadow:0 8px 24px rgba(99,102,241,.35);">
            <svg width="26" height="26" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
            </svg>
        </div>
        <h2 style="font-size:1.7rem;font-weight:800;color:var(--secondary);">Welcome back!</h2>
        <p style="color:var(--text-muted);font-size:.9rem;margin-top:.25rem;">Sign in to your Digital Store account</p>
    </div>

    <?php if (isset($error)): ?>
        <p class="error">⚠ <?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <?php if (isset($success)): ?>
        <p class="success">✓ <?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['timeout'])): ?>
        <p class="error" style="background:#fff7ed;color:#c2410c;border:1px solid #fdba74;">
            ⚠ You have been logged out due to 1 minute of inactivity.
        </p>
    <?php endif; ?>


    <form method="POST" action="index.php?action=login_process">
        <div class="form-group">
            <label for="login-email">Email Address</label>
            <input type="email" id="login-email" name="email" placeholder="you@example.com" required autocomplete="email">
        </div>
        <div class="form-group">
            <label for="login-pass">Password</label>
            <input type="password" id="login-pass" name="password" placeholder="••••••••" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary" id="login-btn" style="margin-top:.5rem;">
            Sign In
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </button>
    </form>

    <p class="auth-switch">Don't have an account? <a href="index.php?action=register">Register here</a></p>
</div>

<?php require_once 'views/footer.php'; ?>
