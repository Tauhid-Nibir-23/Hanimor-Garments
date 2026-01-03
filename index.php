<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/functions.php';

$trending = fetch_trending_products(6);
include __DIR__ . '/includes/header.php';
?>

<div class="hero">
    <h1>Premium Garments for Discerning People</h1>
    <p>Quality manufacturing, custom orders, and exclusive auctions</p>
    <a href="<?php echo site_url('products.php'); ?>" class="btn">Shop Now</a>
</div>

<section class="section">
    <h2 class="section-title">Trending Items</h2>
    <p class="section-subtitle">Discover our most popular garments this season</p>
    <div class="products-grid">
        <?php foreach ($trending as $product): ?>
        <div class="product-card">
            <div class="product-image">
                <?php if ($product['image']): ?>
                    <img src="<?php echo image_url($product['image']); ?>" alt="<?php echo h($product['name']); ?>">
                <?php else: ?>
                    <div style="display:flex; align-items:center; justify-content:center; height:100%; background:#eee; color:#999;">No image</div>
                <?php endif; ?>
            </div>
            <div class="product-info">
                <div class="product-category"><?php echo h($product['category']); ?></div>
                <h3 class="product-name"><?php echo h($product['name']); ?></h3>
                <p class="product-description"><?php echo h(substr($product['description'], 0, 80)); ?>...</p>
                <div class="product-price">৳ <?php echo number_format($product['price'], 2); ?></div>
                <div class="product-footer">
                    <?php if (is_logged_in()): ?>
                        <button class="btn btn-small" onclick="addToCart(<?php echo $product['id']; ?>)">Add to Cart</button>
                    <?php else: ?>
                        <a href="<?php echo site_url('login.php'); ?>" class="btn btn-small">Login to Buy</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Brand Story Section -->
<section class="brand-story-section">
    <div class="brand-story-container">
        <h2>Why Hanimor?</h2>
        <div class="brand-story-features">
            <div class="feature-item">
                <span class="feature-icon">🏭</span>
                <p>Premium Manufacturing</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📦</span>
                <p>Bulk Orders Supported</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">🤝</span>
                <p>Trusted Auction System</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="custom-orders-section">
        <h2 class="section-title">Need Custom Orders?</h2>
        <p class="section-subtitle">Minimum 200 pieces</p>
        <a href="<?php echo site_url('order.php'); ?>" class="btn">Get Started</a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
