<?php require_once 'views/header.php'; ?>

<?php
$defaultCategories = ['Software','Ebooks','Music','Graphics','Video','Templates','Courses'];
// Merge defaults with dynamic categories from DB to ensure all appear
$dbCategories = $dynamicCategories ?? [];
$allCategories = array_unique(array_merge($defaultCategories, $dbCategories));
sort($allCategories);
// Put 'all' at the beginning
array_unshift($allCategories, 'all');

$activeCategory = $_GET['category'] ?? 'all';
$activeSearch   = trim($_GET['search'] ?? '');

$categoryIcons = [
    'all'       => '🛍️',
    'Software'  => '💻',
    'Ebooks'    => '📚',
    'Music'     => '🎵',
    'Graphics'  => '🎨',
    'Video'     => '🎬',
    'Templates' => '📄',
    'Courses'   => '🎓',
    'Other'     => '📦',
];
$totalProducts = count($products);
?>

<div class="marketplace-page">

    <!-- ═══ HERO BANNER ═══ -->
    <div class="market-hero">
        <div class="blob-2"></div>
        <div class="market-hero-content">
            <div class="hero-badge">✨ Premium Digital Marketplace</div>
            <h1>Discover <span>Amazing</span><br>Digital Products</h1>
            <p>Browse thousands of premium digital products — software, ebooks, music, templates &amp; more. All in one place.</p>

            <!-- Search -->
            <form method="GET" action="index.php" class="search-form" id="search-form">
                <input type="hidden" name="action" value="marketplace">
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($activeCategory); ?>">
                <div class="search-wrapper">
                    <svg class="search-icon" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="text" name="search" id="search-input"
                           placeholder="Search for software, ebooks, music..."
                           value="<?php echo htmlspecialchars($activeSearch); ?>" autocomplete="off">
                    <button type="submit" class="btn btn-primary search-btn">Search</button>
                </div>
            </form>

            <!-- Hero Stats -->
            <div class="hero-stats">
                <div class="hero-stat"><strong><?php echo $totalProducts; ?>+</strong><span>Products</span></div>
                <div class="hero-stat"><strong>8</strong><span>Categories</span></div>
                <div class="hero-stat"><strong>100%</strong><span>Digital Delivery</span></div>
            </div>
        </div>
    </div>

    <!-- ═══ CATEGORY TABS ═══ -->
    <div class="category-tabs-wrap">
        <div class="category-tabs">
            <?php foreach ($allCategories as $cat): ?>
                <a href="index.php?action=marketplace&category=<?php echo urlencode($cat); ?>&search=<?php echo urlencode($activeSearch); ?>"
                   class="cat-tab <?php echo ($activeCategory === $cat) ? 'active' : ''; ?>">
                    <span class="cat-icon"><?php echo $categoryIcons[$cat] ?? '📦'; ?></span>
                    <?php echo htmlspecialchars(ucfirst($cat)); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ═══ RESULTS BAR ═══ -->
    <div class="results-bar">
        <span class="results-count">
            <strong><?php echo $totalProducts; ?></strong> product<?php echo $totalProducts !== 1 ? 's' : ''; ?> found
            <?php if ($activeSearch): ?>for "<strong><?php echo htmlspecialchars($activeSearch); ?></strong>"<?php endif; ?>
            <?php if ($activeCategory && $activeCategory !== 'all'): ?>in <strong><?php echo htmlspecialchars($activeCategory); ?></strong><?php endif; ?>
        </span>
        <?php if ($activeSearch || $activeCategory !== 'all'): ?>
            <a href="index.php?action=marketplace" class="clear-filter">✕ Clear filters</a>
        <?php endif; ?>
    </div>

    <!-- ═══ PRODUCT GRID ═══ -->
    <?php if (empty($products)): ?>
        <div class="empty-state">
            <span class="empty-icon">🔍</span>
            <h3>No products found</h3>
            <p>Try a different keyword or browse another category.</p>
            <a href="index.php?action=marketplace" class="btn btn-primary" style="width:auto;display:inline-flex;">Browse All Products</a>
        </div>
    <?php else: ?>
        <div class="product-grid" id="product-grid">
            <?php foreach ($products as $p): ?>
                <a href="index.php?action=product&id=<?php echo $p['id']; ?>"
                   class="product-card" id="product-<?php echo $p['id']; ?>">

                    <!-- Thumb -->
                    <div class="product-thumb">
                        <?php
                        $thumbPath = 'uploads/thumbnails/' . $p['thumbnail'];
                        if ($p['thumbnail'] && $p['thumbnail'] !== 'default_thumb.png' && file_exists($thumbPath)):
                        ?>
                            <img src="<?php echo htmlspecialchars($thumbPath); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="thumb-placeholder">
                                <?php echo $categoryIcons[$p['category']] ?? '📦'; ?>
                            </div>
                        <?php endif; ?>
                        <div class="thumb-overlay">
                            <span class="thumb-overlay-text">👁 View Details</span>
                        </div>
                        <div class="product-category-badge"><?php echo htmlspecialchars($p['category']); ?></div>
                    </div>

                    <!-- Info -->
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($p['title']); ?></h3>
                        <p class="product-desc"><?php echo htmlspecialchars(mb_strimwidth($p['description'], 0, 85, '…')); ?></p>
                        <div class="product-meta">
                            <span class="seller-name">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <?php echo htmlspecialchars($p['seller_name']); ?>
                            </span>
                            <span class="product-price">
                                <?php echo $p['price'] > 0
                                    ? '$' . number_format($p['price'], 2)
                                    : '<span class="free-badge">FREE</span>';
                                ?>
                            </span>
                        </div>
                    </div>

                    <div class="product-card-footer">
                        <span class="view-btn">View Details <span>→</span></span>
                        <span style="font-size:.75rem;color:var(--text-muted);"><?php echo date('M Y', strtotime($p['created_at'])); ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Seller CTA -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'seller'): ?>
        <div class="seller-cta">
            <div class="seller-cta-inner">
                <div>
                    <h3>🚀 Ready to start selling?</h3>
                    <p>List your digital products and reach buyers instantly. No listing fees!</p>
                </div>
                <a href="index.php?action=upload_product" class="btn btn-success" style="width:auto">
                    ＋ Upload a Product
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Live search hint
const searchInput = document.getElementById('search-input');
if (searchInput) {
    searchInput.addEventListener('focus', function() {
        this.parentElement.style.boxShadow = '0 8px 40px rgba(0,0,0,.3),0 0 0 3px rgba(255,255,255,.35)';
    });
    searchInput.addEventListener('blur', function() {
        this.parentElement.style.boxShadow = '0 8px 40px rgba(0,0,0,.25)';
    });
}
</script>

<?php require_once 'views/footer.php'; ?>
