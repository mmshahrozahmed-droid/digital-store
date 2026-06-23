<?php require_once 'views/header.php'; ?>

<div class="review-page">
    <div class="page-header">
        <div>
            <h2>Review Products</h2>
            <p>Approve or reject seller submissions before they go live.</p>
        </div>
    </div>

    <?php
    $pending  = array_filter($products, fn($p) => $p['status'] === 'pending');
    $approved = array_filter($products, fn($p) => $p['status'] === 'approved');
    $rejected = array_filter($products, fn($p) => $p['status'] === 'rejected');
    ?>

    <!-- Stats Row -->
    <div class="review-stats">
        <div class="stat-pill stat-pending"><strong><?php echo count($pending); ?></strong> Pending</div>
        <div class="stat-pill stat-approved"><strong><?php echo count($approved); ?></strong> Approved</div>
        <div class="stat-pill stat-rejected"><strong><?php echo count($rejected); ?></strong> Rejected</div>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon">✅</div>
            <h3>No products to review</h3>
            <p>All caught up! No products have been submitted yet.</p>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table" id="review-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Seller</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr class="review-row status-row-<?php echo $p['status']; ?>">
                            <td>
                                <strong><?php echo htmlspecialchars($p['title']); ?></strong>
                                <div class="table-desc"><?php echo htmlspecialchars(mb_strimwidth($p['description'], 0, 55, '…')); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($p['seller_name']); ?></td>
                            <td><span class="cat-pill"><?php echo htmlspecialchars($p['category']); ?></span></td>
                            <td><?php echo $p['price'] > 0 ? '$' . number_format($p['price'], 2) : '<span class="free-badge">FREE</span>'; ?></td>
                            <td><span class="status-pill status-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                            <td><?php echo date('M j, Y', strtotime($p['created_at'])); ?></td>
                            <td class="action-cell">
                                <?php if ($p['status'] !== 'approved'): ?>
                                    <a href="index.php?action=update_product_status&id=<?php echo $p['id']; ?>&status=approved"
                                       class="action-btn approve-btn" title="Approve">✓</a>
                                <?php endif; ?>
                                <?php if ($p['status'] !== 'rejected'): ?>
                                    <a href="index.php?action=update_product_status&id=<?php echo $p['id']; ?>&status=rejected"
                                       class="action-btn reject-btn" title="Reject">✕</a>
                                <?php endif; ?>
                                <a href="index.php?action=delete_product&id=<?php echo $p['id']; ?>"
                                   class="action-btn delete-btn" title="Delete"
                                   onclick="return confirm('Delete this product permanently?')">🗑</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'views/footer.php'; ?>
