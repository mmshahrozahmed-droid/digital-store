<?php require_once 'views/header.php'; ?>

<div class="product-detail-page">
    <a href="index.php?action=marketplace" class="back-link">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Back to Marketplace
    </a>

    <div class="product-detail-card">
        <!-- Thumbnail -->
        <div class="detail-thumb-wrap">
            <?php
            $thumbPath = 'uploads/thumbnails/' . $product['thumbnail'];
            $icons = ['Software'=>'💻','Ebooks'=>'📚','Music'=>'🎵','Graphics'=>'🎨',
                      'Video'=>'🎬','Templates'=>'📄','Courses'=>'🎓','Other'=>'📦'];
            if ($product['thumbnail'] && $product['thumbnail'] !== 'default_thumb.png' && file_exists($thumbPath)):
            ?>
                <img src="<?php echo htmlspecialchars($thumbPath); ?>"
                     alt="<?php echo htmlspecialchars($product['title']); ?>"
                     class="detail-thumb-img">
            <?php else: ?>
                <div class="detail-thumb-placeholder">
                    <?php echo $icons[$product['category']] ?? '📦'; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Details -->
        <div class="detail-info">
            <div class="detail-category-badge">
                <?php echo $icons[$product['category']] ?? '📦'; ?>
                <?php echo htmlspecialchars($product['category']); ?>
            </div>

            <h1 class="detail-title"><?php echo htmlspecialchars($product['title']); ?></h1>

            <div class="detail-seller">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Sold by&nbsp;<strong><?php echo htmlspecialchars($product['seller_name']); ?></strong>
                &nbsp;·&nbsp;
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span class="detail-date"><?php echo date('M j, Y', strtotime($product['created_at'])); ?></span>
            </div>

            <div class="detail-price">
                <?php if ($product['price'] > 0): ?>
                    <span class="price-tag">$<?php echo number_format($product['price'], 2); ?></span>
                <?php else: ?>
                    <span class="free-tag">FREE</span>
                    <span class="free-badge">No Cost</span>
                <?php endif; ?>
            </div>

            <div class="detail-desc">
                <h3>About this product</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <!-- Action -->
            <?php if ($product['file_name'] && file_exists('uploads/products/' . $product['file_name'])): ?>
                <?php if ($product['price'] == 0 || $_SESSION['role'] === 'admin'): ?>
                    <a href="uploads/products/<?php echo urlencode($product['file_name']); ?>"
                       download class="btn btn-success detail-download-btn" id="download-btn">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Download Now — Free
                    </a>
                <?php else: ?>
                    <a href="index.php?action=checkout&id=<?php echo $product['id']; ?>"
                       class="btn btn-primary detail-download-btn" id="purchase-btn">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 001.99 1.61h9.72a2 2 0 001.99-1.61L23 6H6"/>
                        </svg>
                        Purchase — $<?php echo number_format($product['price'], 2); ?>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <button class="btn btn-secondary detail-download-btn" disabled style="opacity:.6;cursor:not-allowed;">
                    File not yet available
                </button>
            <?php endif; ?>

            <a href="index.php?action=marketplace" class="back-link-bottom">← Continue Shopping</a>
        </div>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>
