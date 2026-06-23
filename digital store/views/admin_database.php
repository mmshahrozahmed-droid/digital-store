<?php require_once 'views/header.php'; ?>

<div class="admin-database">
    <div class="header-section" style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 2rem; font-weight: 800; color: var(--secondary);">Database Management</h2>
            <p style="color: var(--text-muted);">View and export platform data</p>
        </div>
        <div class="tabs" style="display: flex; gap: 0.5rem; background: var(--bg-card); padding: 0.4rem; border-radius: 12px; border: 1px solid var(--border-color);">
            <a href="index.php?action=view_database&table=users" class="btn <?php echo $table === 'users' ? 'btn-primary' : ''; ?>" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Users</a>
            <a href="index.php?action=view_database&table=products" class="btn <?php echo $table === 'products' ? 'btn-primary' : ''; ?>" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Products</a>
        </div>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.02);">
            <h3 style="margin: 0; font-size: 1.2rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7v10c0 1.66 4 3 9 3s9-1.34 9-3V7"/><path d="M9 21c0-1.66-4-3-9-3"/><path d="M21 5c0 1.66-4 3-9 3S3 6.66 3 5s4-3 9-3 9 1.34 9 3z"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/></svg>
                Table: <?php echo ucfirst($table); ?>
            </h3>
            <a href="index.php?action=export_database&table=<?php echo $table; ?>" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Excel (CSV)
            </a>
        </div>

        <div style="overflow-x: auto; max-height: 600px;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead style="background: var(--bg-card); position: sticky; top: 0; z-index: 10;">
                    <tr>
                        <?php if (!empty($data)): ?>
                            <?php foreach (array_keys($data[0]) as $column): ?>
                                <th style="padding: 1rem; border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;"><?php echo $column; ?></th>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $row): ?>
                            <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.background='rgba(99,102,241,0.03)'" onmouseout="this.style.background='transparent'">
                                <?php foreach ($row as $cell): ?>
                                    <td style="padding: 1rem; white-space: nowrap; max-width: 300px; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($cell); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="100%" style="padding: 3rem; text-align: center; color: var(--text-muted);">No records found in this table.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.admin-database .btn-secondary:not(.btn-primary) {
    background: transparent;
    border: none;
    color: var(--text-muted);
}
.admin-database .btn-secondary:not(.btn-primary):hover {
    color: var(--text-main);
}
</style>

<?php require_once 'views/footer.php'; ?>
