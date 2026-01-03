<?php
$pageTitle = 'Profile';
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$is_admin = $user['role'] === 'admin';

if (!$is_admin) {
    $orders = fetch_orders_for_user($user['id']);
    $bids = fetch_bids_for_user($user['id']);
}

include __DIR__ . '/includes/header.php';
?>

<h1 class="section-title">My Profile</h1>

<section class="section">
    <div style="background: white; padding: 30px; border-radius: 8px;">
        <h2 style="font-size: 20px; margin-bottom: 20px;">Account Information</h2>
        <p><strong>Name:</strong> <?php echo h($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo h($user['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo h($user['phone'] ?? 'Not provided'); ?></p>
        <p><strong>Role:</strong> <span style="background: #667eea; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">
            <?php echo $is_admin ? 'ADMIN' : 'CUSTOMER'; ?>
        </span></p>
        <?php if ($is_admin): ?>
        <a href="<?php echo site_url('admin/index.php'); ?>" class="btn" style="margin-top: 20px; background: #667eea;">Go to Admin Dashboard</a>
        <?php endif; ?>
        <a href="<?php echo site_url('logout.php'); ?>" class="btn" style="margin-top: 10px;">Log Out</a>
    </div>
</section>

<?php if (!$is_admin): ?>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">Order History</h2>
    <?php if (!empty($orders)): ?>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                <td>৳ <?php echo number_format($order['total_amount'], 2); ?></td>
                <td><?php echo ucfirst($order['status']); ?></td>
                <td><?php echo ucfirst($order['payment_status']); ?></td>
                <td><a href="<?php echo site_url('order-confirmation.php?order_id=' . $order['id']); ?>" class="btn btn-sm" style="padding: 6px 12px; font-size: 12px;">View Details</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No orders yet.</p>
    <?php endif; ?>
</section>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">Auction Bids</h2>
    <?php if (!empty($bids)): ?>
    <table>
        <thead>
            <tr>
                <th>Auction</th>
                <th>Your Bid</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bids as $bid): ?>
            <tr>
                <td><?php echo h($bid['auction_title']); ?></td>
                <td>৳ <?php echo number_format($bid['bid_amount'], 2); ?></td>
                <td><?php echo date('M d, Y', strtotime($bid['bid_time'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No bids placed yet.</p>
    <?php endif; ?>
</section>

<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
