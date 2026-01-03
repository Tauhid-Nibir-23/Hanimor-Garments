<?php
$pageTitle = 'Product Details';
require_once __DIR__ . '/includes/functions.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$product_id) {
    redirect('products.php');
}

$product = fetch_product($product_id);

if (!$product) {
    set_flash('danger', 'Product not found');
    redirect('products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    if (!is_logged_in()) {
        set_flash('danger', 'Please log in to add items to cart');
        redirect('login.php');
    }
    $user = current_user();
    $qty = (int)($_POST['quantity'] ?? 1);
    if (add_to_cart($user['id'], (int)$_POST['product_id'], $qty)) {
        set_flash('success', 'Added to cart!');
        redirect('cart.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<div style="margin-bottom: 30px;">
    <a href="<?php echo site_url('products.php'); ?>" style="color: #8b7355; text-decoration: underline;">← Back to Products</a>
</div>

<section class="section" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start;">
    <!-- Product Image -->
    <div class="product-image-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <?php if ($product['image']): ?>
            <img src="<?php echo image_url($product['image']); ?>" alt="<?php echo h($product['name']); ?>" style="width: 100%; height: auto; border-radius: 8px; display: block;">
        <?php else: ?>
            <div style="display:flex; align-items:center; justify-content:center; height:400px; background:#eee; color:#999; border-radius: 8px;">No image available</div>
        <?php endif; ?>
    </div>

    <!-- Product Details -->
    <div class="product-details">
        <p style="color: #8b7355; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">
            <?php echo h($product['category']); ?>
        </p>
        
        <h1 style="font-size: 32px; margin: 15px 0; color: #2c3e50; line-height: 1.2;">
            <?php echo h($product['name']); ?>
        </h1>

        <div style="margin: 20px 0; display: flex; align-items: center; gap: 15px;">
            <span style="font-size: 28px; font-weight: 700; color: #8b7355;">
                ৳ <?php echo number_format($product['price'], 2); ?>
            </span>
            <span style="font-size: 14px; color: #27ae60; font-weight: 600;">In Stock (<?php echo $product['stock']; ?> available)</span>
        </div>

        <div style="margin: 30px 0;">
            <h3 style="font-size: 16px; margin-bottom: 15px; color: #2c3e50;">Description</h3>
            <p style="color: #555; line-height: 1.8; font-size: 14px;">
                <?php echo nl2br(h($product['description'])); ?>
            </p>
        </div>

        <form method="post" style="margin-top: 40px;">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            
            <!-- Size Selector -->
            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 600; margin-bottom: 12px; color: #2c3e50;">Size</label>
                <div style="display: grid; grid-template-columns: repeat(<?php echo $product['category'] === 'Men' ? 5 : 6; ?>, 1fr); gap: 10px;">
                    <?php 
                    $sizes = $product['category'] === 'Men' ? ['S', 'M', 'L', 'XL', 'XXL'] : ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
                    foreach ($sizes as $size): 
                    ?>
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="radio" name="size" value="<?php echo $size; ?>" style="margin-right: 8px;" required <?php echo $size === 'M' ? 'checked' : ''; ?>>
                        <span style="font-weight: 500; color: #2c3e50;"><?php echo $size; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Quantity Selector -->
            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 600; margin-bottom: 12px; color: #2c3e50;">Quantity</label>
                <div style="display: flex; align-items: center; gap: 0; border: 1px solid #ddd; width: fit-content; border-radius: 4px;">
                    <button type="button" onclick="decreaseQty()" style="padding: 10px 15px; border: none; background: white; cursor: pointer; font-size: 18px; color: #8b7355;">−</button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 60px; text-align: center; border: none; border-left: 1px solid #ddd; border-right: 1px solid #ddd; padding: 10px; font-size: 14px;">
                    <button type="button" onclick="increaseQty(<?php echo $product['stock']; ?>)" style="padding: 10px 15px; border: none; background: white; cursor: pointer; font-size: 18px; color: #8b7355;">+</button>
                </div>
            </div>

            <!-- Add to Cart Button -->
            <button type="submit" class="btn" style="width: 100%; padding: 16px; font-size: 16px; margin-bottom: 15px;">
                ADD TO CART
            </button>
        </form>

        <!-- Additional Info -->
        <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid #e0e0e0;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 13px; color: #666;">
                <div>
                    <strong style="color: #2c3e50;">SKU:</strong>
                    <span style="display: block; margin-top: 5px;">PROD-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></span>
                </div>
                <div>
                    <strong style="color: #2c3e50;">Category:</strong>
                    <span style="display: block; margin-top: 5px;"><?php echo h($product['category']); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function decreaseQty() {
    const input = document.getElementById('quantity');
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function increaseQty(max) {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
