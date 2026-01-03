<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Hanimor Garments';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?> | Hanimor</title>
    <link rel="icon" type="image/svg+xml" href="<?php echo site_url('images/hanimor-logo.svg'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
</head>
<body>
<header class="navbar">
    <div class="navbar-container">
        <a href="<?php echo site_url('index.php'); ?>" class="navbar-brand">
            <img src="<?php echo site_url('images/hanimor-logo.svg'); ?>" alt="Hanimor Logo" class="navbar-logo">
            <span>Hanimor</span>
        </a>
        <nav class="navbar-nav">
            <?php if ($user && $user['role'] === 'admin'): ?>
                <a href="<?php echo site_url('admin/index.php'); ?>">Dashboard</a>
                <a href="<?php echo site_url('admin/products.php'); ?>">Products</a>
                <a href="<?php echo site_url('admin/auctions.php'); ?>">Auctions</a>
                <a href="<?php echo site_url('admin/orders.php'); ?>">Orders</a>
                <a href="<?php echo site_url('admin/custom-orders.php'); ?>">Custom Orders</a>
            <?php else: ?>
                <a href="<?php echo site_url('index.php'); ?>">Home</a>
                <a href="<?php echo site_url('products.php'); ?>">Products</a>
                <a href="<?php echo site_url('order.php'); ?>">Order</a>
                <a href="<?php echo site_url('auction.php'); ?>">Auction</a>
                <a href="<?php echo site_url('contact.php'); ?>">Contact</a>
            <?php endif; ?>
        </nav>
        <div class="navbar-icons">
            <?php if ($user): ?>
                <a href="<?php echo site_url('profile.php'); ?>" class="icon-btn" title="Profile">👤 Profile</a>
            <?php else: ?>
                <a href="<?php echo site_url('login.php'); ?>" class="icon-btn" title="Login">🔐 Login</a>
            <?php endif; ?>
            <a href="<?php echo site_url('cart.php'); ?>" class="icon-btn" title="Cart">🛒 Cart</a>
        </div>
    </div>
</header>

<?php if ($flash = get_flash()): ?>
    <div class="alert alert-<?php echo h($flash['type']); ?>">
        <?php echo h($flash['message']); ?>
    </div>
<?php endif; ?>

<main class="container">
