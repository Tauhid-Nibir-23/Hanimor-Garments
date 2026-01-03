<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'] ?? '';
    $payment_status = $_POST['payment_status'] ?? '';
    
    if ($status) {
        update_order_status($order_id, $status);
    }
    
    if ($payment_status) {
        global $pdo;
        $stmt = $pdo->prepare('UPDATE orders SET payment_status = ? WHERE id = ?');
        $stmt->execute([$payment_status, $order_id]);
    }
    
    set_flash('success', 'Order updated successfully');
    redirect('admin/orders.php');
}

$orders = fetch_all_orders();
$pageTitle = 'Manage Orders';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Manage Orders</h1>

<section class="section">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo h($order['customer_name'] ?? 'Guest'); ?></td>
                <td>৳ <?php echo number_format($order['total_amount'], 2); ?></td>
                <td>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="status" onchange="this.form.submit();" style="padding: 6px; border-radius: 4px;">
                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </form>
                </td>
                <td>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="payment_status" onchange="this.form.submit();" style="padding: 6px; border-radius: 4px;">
                            <option value="unpaid" <?php echo $order['payment_status'] === 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="paid" <?php echo $order['payment_status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="refunded" <?php echo $order['payment_status'] === 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                        </select>
                    </form>
                </td>
                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
            </tr>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
