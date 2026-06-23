<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>Digital Store — Premium Digital Marketplace</title>
    <meta name="description" content="Buy and sell premium digital products — software, ebooks, music, templates and more.">
    <link rel="stylesheet" href="public/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js for Dashboards -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Dark Mode Initialization — runs before render to prevent flash
        (function() {
            const savedTheme = localStorage.getItem('theme');
            // Apply saved theme, or check OS preference
            if (savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else if (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'buyer'): ?>
                    <a href="index.php?action=marketplace" class="brand">Digital Store</a>
                <?php else: ?>
                    <a href="index.php?action=dashboard" class="brand">Digital Store</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="index.php" class="brand">Digital Store</a>
            <?php endif; ?>

            <ul class="nav-links" id="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="index.php?action=marketplace" class="nav-marketplace-link">🛍️ Marketplace</a></li>
                    <?php if ($_SESSION['role'] !== 'buyer'): ?>
                        <li><a href="index.php?action=dashboard">Dashboard</a></li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] === 'seller'): ?>
                        <li><a href="index.php?action=upload_product">+ Upload</a></li>
                    <?php endif; ?>
                    <li><a href="index.php?action=logout" class="logout-btn">Logout (<?php echo htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="index.php?action=login">Login</a></li>
                    <li><a href="index.php?action=register" class="btn-register-nav">Register</a></li>
                <?php endif; ?>
            </ul>

            <button class="theme-toggle" id="theme-toggle" aria-label="Toggle Dark Mode" style="background: none; border: none; cursor: pointer; color: var(--text); font-size: 1.2rem; margin-left: 1rem;">
                <i class="fas fa-moon"></i>
            </button>

            <button class="nav-toggle" id="nav-toggle" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <div class="main-container">

<script>
const toggle = document.getElementById('nav-toggle');
const links  = document.getElementById('nav-links');
toggle.addEventListener('click', () => links.classList.toggle('open'));

// Dark Mode Toggle Logic
const themeToggleBtn = document.getElementById('theme-toggle');
themeToggleBtn.addEventListener('click', () => {
    let currentTheme = document.documentElement.getAttribute('data-theme');
    let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    themeToggleBtn.innerHTML = newTheme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
});

// Set initial icon
if (document.documentElement.getAttribute('data-theme') === 'dark') {
    themeToggleBtn.innerHTML = '<i class="fas fa-sun"></i>';
}
</script>
