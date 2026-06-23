<?php require_once 'views/header.php'; ?>

<div class="my-products-page">
    <div class="page-header">
        <div>
            <h2>My Products</h2>
            <p>Manage your listed digital products</p>
        </div>
        <a href="index.php?action=upload_product" class="btn btn-primary" id="add-product-btn" style="width:auto">+ Upload New</a>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No products yet</h3>
            <p>Upload your first digital product to start selling.</p>
            <a href="index.php?action=upload_product" class="btn btn-primary" style="width:auto;display:inline-flex;">+ Upload Product</a>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table" id="my-products-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Sub-Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Uploaded</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($p['title']); ?></strong>
                                <div class="table-desc"><?php echo htmlspecialchars(mb_strimwidth($p['description'], 0, 60, '…')); ?></div>
                            </td>
                            <td><span class="cat-pill"><?php echo htmlspecialchars($p['category']); ?></span></td>
                            <td>
                                <?php if (!empty($p['sub_category'])): ?>
                                    <span class="cat-pill sub-cat-pill"><?php echo htmlspecialchars($p['sub_category']); ?></span>
                                <?php else: ?>
                                    <span class="text-muted" style="font-size:0.82em;opacity:0.5;">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $p['price'] > 0 ? '$' . number_format($p['price'], 2) : '<span class="free-badge">FREE</span>'; ?></td>
                            <td>
                                <span class="status-pill status-<?php echo $p['status']; ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($p['created_at'])); ?></td>
                            <td style="text-align: right;">
                                <div class="table-actions">
                                    <a href="index.php?action=delete_product&id=<?php echo $p['id']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Are you sure you want to delete this product?');"
                                       title="Delete Product">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'views/footer.php'; ?>
