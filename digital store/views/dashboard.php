<?php require_once 'views/header.php'; ?>

<div class="dashboard-container" style="display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; background: var(--bg);">
    <!-- ── Sidebar ── -->
    <aside class="dashboard-sidebar" style="background: var(--surface); border-right: 1px solid var(--border); padding: 2rem 1.5rem;">
        <div style="margin-bottom: 2.5rem;">
            <h3 style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 1.5rem;">Main Menu</h3>
            <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="index.php?action=dashboard" class="sidebar-link active" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--radius-md); text-decoration: none; color: var(--text); background: var(--surface2); font-weight: 500;">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="index.php?action=review_products" class="sidebar-link" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--radius-md); text-decoration: none; color: var(--text-muted); font-weight: 500;">
                        <i class="fas fa-check-circle"></i> Reviews
                    </a>
                    <a href="index.php?action=view_database" class="sidebar-link" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--radius-md); text-decoration: none; color: var(--text-muted); font-weight: 500;">
                        <i class="fas fa-database"></i> Database
                    </a>
                <?php elseif ($_SESSION['role'] === 'seller'): ?>
                    <a href="index.php?action=my_products" class="sidebar-link" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--radius-md); text-decoration: none; color: var(--text-muted); font-weight: 500;">
                        <i class="fas fa-box"></i> My Products
                    </a>
                    <a href="index.php?action=upload_product" class="sidebar-link" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--radius-md); text-decoration: none; color: var(--text-muted); font-weight: 500;">
                        <i class="fas fa-upload"></i> Upload
                    </a>
                <?php endif; ?>
                <a href="index.php?action=marketplace" class="sidebar-link" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--radius-md); text-decoration: none; color: var(--text-muted); font-weight: 500;">
                    <i class="fas fa-store"></i> Marketplace
                </a>
            </nav>
        </div>
        
        <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid var(--border);">
            <a href="index.php?action=logout" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: var(--danger); text-decoration: none; font-weight: 500;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <!-- ── Main Content ── -->
    <main class="dashboard-content" style="padding: 2.5rem;">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
            <div>
                <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text); margin-bottom: 0.5rem;">Dashboard</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>.</p>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button class="btn btn-secondary" style="width: auto;"><i class="fas fa-bell"></i></button>
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                    <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <!-- ── Admin KPI Cards ── -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
                <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">Total Revenue</span>
                    <h2 style="font-size: 1.75rem; font-weight: 700; margin: 0;">$<?php echo number_format($stats['total_sales'], 2); ?></h2>
                    <span style="color: var(--success); font-size: 0.75rem; font-weight: 600;"><i class="fas fa-arrow-up"></i> +12% from last month</span>
                </div>
                <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">Total Users</span>
                    <h2 style="font-size: 1.75rem; font-weight: 700; margin: 0;"><?php echo $stats['total_users']; ?></h2>
                    <span style="color: var(--text-muted); font-size: 0.75rem;">Active platform members</span>
                </div>
                <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">Pending Reviews</span>
                    <h2 style="font-size: 1.75rem; font-weight: 700; margin: 0;"><?php echo $stats['pending']; ?></h2>
                    <a href="index.php?action=review_products" style="color: var(--primary); font-size: 0.75rem; text-decoration: none; font-weight: 600;">View all reviews →</a>
                </div>
                <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">Active Products</span>
                    <h2 style="font-size: 1.75rem; font-weight: 700; margin: 0;"><?php echo $stats['approved']; ?></h2>
                    <span style="color: var(--text-muted); font-size: 0.75rem;">Live in marketplace</span>
                </div>
            </div>

            <!-- ── Admin Chart & Recent Activity ── -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
                <div class="card" style="padding: 1.5rem;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 1.5rem;">Sales Performance</h3>
                    <div style="height: 300px;">
                        <canvas id="adminSalesChart"></canvas>
                    </div>
                </div>
                
                <div class="card" style="padding: 1.5rem;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 1.5rem;">Quick Actions</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <a href="index.php?action=view_database&table=users" class="btn btn-secondary" style="justify-content: flex-start; gap: 1rem;">
                            <i class="fas fa-users-cog"></i> Manage All Users
                        </a>
                        <a href="index.php?action=review_products" class="btn btn-primary" style="justify-content: flex-start; gap: 1rem;">
                            <i class="fas fa-clipboard-list"></i> Product Approval Queue
                        </a>
                        <a href="index.php?action=export_database&table=orders" class="btn btn-secondary" style="justify-content: flex-start; gap: 1rem;">
                            <i class="fas fa-file-export"></i> Export Sales Report
                        </a>
                        <button class="btn btn-secondary" style="justify-content: flex-start; gap: 1rem;" onclick="alert('Backup started...')">
                            <i class="fas fa-database"></i> Full System Backup
                        </button>
                    </div>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'seller'): ?>
            <!-- ── Seller Content (Simplified for now) ── -->
            <div class="card" style="padding: 2.5rem; text-align: center;">
                <i class="fas fa-store-alt" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
                <h2 style="margin-bottom: 1rem;">Welcome to the Seller Hub</h2>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Manage your digital products and track your earnings.</p>
                <div style="display: flex; justify-content: center; gap: 1rem;">
                    <a href="index.php?action=upload_product" class="btn btn-primary" style="width: auto;">Upload Product</a>
                    <a href="index.php?action=my_products" class="btn btn-secondary" style="width: auto;">Manage My Products</a>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- Chart.js Logic -->
<?php if ($_SESSION['role'] === 'admin'): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('adminSalesChart');
    if (ctx) {
        const salesData = <?php echo json_encode($salesData); ?>;
        const labels = salesData.map(item => item.date).reverse();
        const data = salesData.map(item => item.total).reverse();

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['No Data'],
                datasets: [{
                    label: 'Daily Sales ($)',
                    data: data.length ? data : [0],
                    borderColor: '#030213',
                    backgroundColor: 'rgba(3, 2, 19, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#030213'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
<?php endif; ?>

<style>
.sidebar-link:hover {
    color: var(--primary) !important;
    background: var(--surface2);
}
.card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}
</style>

<?php require_once 'views/footer.php'; ?>
