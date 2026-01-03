<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    redirect('../index.php');
}

$stats = [
    'products' => $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders' => $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'users' => $pdo->query('SELECT COUNT(*) FROM users WHERE role="customer"')->fetchColumn(),
    'auctions' => $pdo->query('SELECT COUNT(*) FROM auctions WHERE status="active"')->fetchColumn(),
    'portfolio' => 0,
];

// Try to get portfolio count, handle if table doesn't exist
try {
    $stats['portfolio'] = $pdo->query('SELECT COUNT(*) FROM portfolio_samples')->fetchColumn();
} catch (Exception $e) {
    $stats['portfolio'] = 0;
}

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Admin Dashboard</h1>

<section class="section" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
    <a href="<?php echo site_url('admin/products.php'); ?>" style="background: white; padding: 20px; border-radius: 8px; text-align: center; text-decoration: none; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center;">
        <h3 style="font-size: 32px; color: #8b7355; margin: 0;"><?php echo $stats['products']; ?></h3>
        <p style="margin: 10px 0 0 0; color: #2c3e50; font-weight: 500;">Products</p>
    </a>
    <a href="<?php echo site_url('admin/orders.php'); ?>" style="background: white; padding: 20px; border-radius: 8px; text-align: center; text-decoration: none; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center;">
        <h3 style="font-size: 32px; color: #8b7355; margin: 0;"><?php echo $stats['orders']; ?></h3>
        <p style="margin: 10px 0 0 0; color: #2c3e50; font-weight: 500;">Orders</p>
    </a>
    <a href="<?php echo site_url('admin/customers.php'); ?>" style="background: white; padding: 20px; border-radius: 8px; text-align: center; text-decoration: none; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center;">
        <h3 style="font-size: 32px; color: #8b7355; margin: 0;"><?php echo $stats['users']; ?></h3>
        <p style="margin: 10px 0 0 0; color: #2c3e50; font-weight: 500;">Customers</p>
    </a>
    <a href="<?php echo site_url('admin/portfolio-samples.php'); ?>" style="background: white; padding: 20px; border-radius: 8px; text-align: center; text-decoration: none; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center;">
        <h3 style="font-size: 32px; color: #8b7355; margin: 0;"><?php echo $stats['portfolio']; ?></h3>
        <p style="margin: 10px 0 0 0; color: #2c3e50; font-weight: 500;">Portfolio Samples</p>
    </a>
</section>

<style>
    section a[href*="admin/products.php"]:hover,
    section a[href*="admin/orders.php"]:hover,
    section a[href*="admin/customers.php"]:hover,
    section a[href*="admin/portfolio-samples.php"]:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(139, 115, 85, 0.2);
        background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
    }
</style>

<section class="section" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
    <a href="<?php echo site_url('admin/products.php'); ?>" class="btn btn-full">Manage Products</a>
    <a href="<?php echo site_url('admin/auctions.php'); ?>" class="btn btn-full">Manage Auctions</a>
    <a href="<?php echo site_url('admin/orders.php'); ?>" class="btn btn-full">Manage Orders</a>
    <a href="<?php echo site_url('admin/portfolio-samples.php'); ?>" class="btn btn-full">Portfolio Samples</a>
</section>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">Recent Orders</h2>
    <?php 
    $recent = fetch_all_orders();
    $recent = array_slice($recent, 0, 5);
    if (!empty($recent)): 
    ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo h($order['customer_name']); ?></td>
                <td>৳ <?php echo number_format($order['total_amount'], 2); ?></td>
                <td><?php echo ucfirst($order['status']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No orders yet.</p>
    <?php endif; ?>
</section>

<p style="text-align: right; margin-top: 20px;">
    <a href="<?php echo site_url('logout.php'); ?>" class="btn">Logout</a>
</p>

<?php include __DIR__ . '/../includes/footer.php'; ?>
