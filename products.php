<?php
$pageTitle = 'Products';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    if (!is_logged_in()) {
        set_flash('danger', 'Please log in to add items to cart');
        redirect('login.php');
    }
    $user = current_user();
    $qty = (int)($_POST['quantity'] ?? 1);
    if (add_to_cart($user['id'], (int)$_POST['product_id'], $qty)) {
        set_flash('success', 'Added to cart');
    }
    redirect('products.php');
}

$products = fetch_products();
$grouped = [];
foreach ($products as $p) {
    $cat = $p['category'] ?: 'Other';
    if (!isset($grouped[$cat])) $grouped[$cat] = [];
    $grouped[$cat][] = $p;
}

include __DIR__ . '/includes/header.php';
?>

<h1 class="section-title">Our Products</h1>
<p class="section-subtitle">Browse our complete collection of premium garments</p>

<?php foreach ($grouped as $category => $items): ?>
<section class="section">
    <h2 class="section-title" style="font-size: 20px;"><?php echo h($category); ?></h2>
    <div class="products-grid">
        <?php foreach ($items as $product): ?>
        <div class="product-card">
            <div class="product-image">
                <a href="<?php echo site_url('product-detail.php?id=' . $product['id']); ?>" style="display: block; height: 100%; text-decoration: none;">
                    <?php if ($product['image']): ?>
                        <img src="<?php echo image_url($product['image']); ?>" alt="<?php echo h($product['name']); ?>" style="height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <div style="display:flex; align-items:center; justify-content:center; height:100%; background:#eee; color:#999;">No image</div>
                    <?php endif; ?>
                </a>
            </div>
            <div class="product-info">
                <a href="<?php echo site_url('product-detail.php?id=' . $product['id']); ?>" style="text-decoration: none; color: inherit;">
                    <h3 class="product-name"><?php echo h($product['name']); ?></h3>
                </a>
                <p class="product-description"><?php echo h(substr($product['description'], 0, 80)); ?>...</p>
                <div class="product-price">৳ <?php echo number_format($product['price'], 2); ?></div>
                <p style="font-size: 12px; color: #999; margin: 10px 0;">Stock: <?php echo $product['stock']; ?></p>
                <div class="product-footer">
                    <a href="<?php echo site_url('product-detail.php?id=' . $product['id']); ?>" class="btn btn-small" style="flex: 1; text-align: center; display: block; padding: 8px;">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endforeach; ?>

<?php if (empty($products)): ?>
    <p class="text-center py-40">No products available yet.</p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
