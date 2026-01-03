<?php
$pageTitle = 'Cart';
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        remove_cart_item((int)$_POST['remove_id'], $user['id']);
        set_flash('success', 'Item removed');
        redirect('cart.php');
    }
}

$items = fetch_cart_items($user['id']);
$total = cart_total($items);
include __DIR__ . '/includes/header.php';
?>

<h1 class="section-title">Shopping Cart</h1>

<?php if (!empty($items)): ?>
<section class="section" style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
    <!-- Cart Items -->
    <div>
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
            <table style="width: 100%;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white;">
                        <th style="padding: 15px; text-align: left;">Product</th>
                        <th style="padding: 15px; text-align: center;">Price</th>
                        <th style="padding: 15px; text-align: center;">Qty</th>
                        <th style="padding: 15px; text-align: center;">Subtotal</th>
                        <th style="padding: 15px; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr style="border-bottom: 1px solid #ecf0f1;">
                        <td style="padding: 15px;">
                            <a href="<?php echo site_url('product-detail.php?id=' . $item['product_id']); ?>" style="color: #8b7355; text-decoration: none; font-weight: 500;">
                                <?php echo h($item['name']); ?>
                            </a>
                        </td>
                        <td style="padding: 15px; text-align: center;">৳ <?php echo number_format($item['price'], 2); ?></td>
                        <td style="padding: 15px; text-align: center;"><?php echo $item['quantity']; ?></td>
                        <td style="padding: 15px; text-align: center; font-weight: 600;">৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="remove_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="btn btn-small btn-outline" style="font-size: 10px;">Remove</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Cart Summary -->
    <div>
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: sticky; top: 100px;">
            <h3 style="font-size: 18px; margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #8b7355; padding-bottom: 15px;">Order Summary</h3>
            
            <div style="margin-bottom: 15px; display: flex; justify-content: space-between; font-size: 14px; color: #555;">
                <span>Subtotal:</span>
                <span>৳ <?php echo number_format($total, 2); ?></span>
            </div>
            
            <div style="padding: 15px 0; border-top: 1px solid #ecf0f1; border-bottom: 1px solid #ecf0f1; display: flex; justify-content: space-between; margin-bottom: 20px;">
                <span style="font-size: 16px; font-weight: 600; color: #2c3e50;">Total:</span>
                <span style="font-size: 20px; font-weight: 700; color: #8b7355;">৳ <?php echo number_format($total, 2); ?></span>
            </div>

            <a href="<?php echo site_url('checkout.php'); ?>" class="btn" style="width: 100%; text-align: center; display: block; padding: 14px; margin-bottom: 10px;">
                PROCEED TO CHECKOUT
            </a>
            
            <a href="<?php echo site_url('products.php'); ?>" class="btn btn-outline" style="width: 100%; text-align: center; display: block; padding: 14px;">
                CONTINUE SHOPPING
            </a>
        </div>
    </div>
</section>

<?php else: ?>
    <p class="text-center py-40">Your cart is empty. <a href="<?php echo site_url('products.php'); ?>">Continue shopping</a></p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
