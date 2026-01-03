<?php
$pageTitle = 'Order Confirmation';
require_once __DIR__ . '/includes/functions.php';
require_login();

$order_id = (int)($_GET['order_id'] ?? 0);

if (!$order_id) {
    redirect('index.php');
}

$user = current_user();
$order = null;

// Fetch order
try {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
    $stmt->execute([$order_id, $user['id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $order = null;
}

if (!$order) {
    set_flash('danger', 'Order not found');
    redirect('profile.php');
}

include __DIR__ . '/includes/header.php';
?>

<section class="confirmation-section">
    <div class="confirmation-box">
        <div class="confirmation-icon">✓</div>
        <h1>Order Confirmed!</h1>
        <p class="confirmation-message">Thank you for your purchase, <?php echo h($user['name']); ?>!</p>
    </div>

    <div class="confirmation-container">
        <!-- Order Details -->
        <div class="order-details">
            <h2>Order Information</h2>
            <table class="details-table">
                <tr>
                    <td><strong>Order ID:</strong></td>
                    <td>#<?php echo (int)$order['id']; ?></td>
                </tr>
                <tr>
                    <td><strong>Order Date:</strong></td>
                    <td><?php echo date('M d, Y \a\t g:i A', strtotime($order['created_at'])); ?></td>
                </tr>
                <tr>
                    <td><strong>Order Total:</strong></td>
                    <td><strong>৳ <?php echo number_format($order['total_amount'], 2); ?></strong></td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td><span class="badge badge-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                </tr>
            </table>
        </div>

        <!-- Billing Information -->
        <div class="billing-info">
            <h2>Billing Information</h2>
            <p><strong>Name:</strong> <?php echo h($user['name']); ?></p>
            <p><strong>Email:</strong> <?php echo h($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo h($user['phone'] ?? 'Not provided'); ?></p>
            <?php if (!empty($order['delivery_address'])): ?>
            <p><strong>Address:</strong> <?php echo h($order['delivery_address']); ?></p>
            <?php endif; ?>
        </div>

        <!-- What's Next -->
        <div class="next-steps">
            <h2>What's Next?</h2>
            <ol>
                <li>Our team will call you to confirm your order</li>
                <li>You'll receive an SMS on your phone number with your tracking link</li>
                <li>Track your product in real-time using the Steadfast tracking link</li>
                <li>You can also check your order status in your <a href="<?php echo site_url('profile.php'); ?>">Profile</a></li>
            </ol>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="<?php echo site_url('profile.php'); ?>" class="btn btn-primary">View Your Orders</a>
        <a href="<?php echo site_url('products.php'); ?>" class="btn btn-secondary">Continue Shopping</a>
        <a href="<?php echo site_url('contact.php'); ?>" class="btn btn-secondary">Contact Support</a>
    </div>
</section>

<style>
.confirmation-section {
    padding: 40px 20px;
    text-align: center;
}

.confirmation-box {
    background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
    color: white;
    padding: 40px 20px;
    border-radius: 8px;
    margin-bottom: 40px;
}

.confirmation-icon {
    font-size: 60px;
    margin-bottom: 20px;
    animation: checkmark 0.6s ease-in-out;
}

@keyframes checkmark {
    0% { transform: scale(0); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.confirmation-message {
    font-size: 18px;
    margin-top: 15px;
}

.confirmation-container {
    max-width: 900px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

.order-details,
.billing-info,
.next-steps {
    background: #f9f9f9;
    padding: 25px;
    border-radius: 8px;
    text-align: left;
}

.details-table {
    width: 100%;
    margin-top: 15px;
    border-collapse: collapse;
}

.details-table tr {
    border-bottom: 1px solid #e0e0e0;
}

.details-table td {
    padding: 15px 10px;
    word-break: break-word;
}

.details-table td:first-child {
    width: 45%;
    font-weight: 600;
    color: #2c3e50;
}

.details-table td:last-child {
    text-align: right;
    color: #555;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.badge-pending {
    background: #fff3cd;
    color: #856404;
}

.badge-processing {
    background: #d1ecf1;
    color: #0c5460;
}

.badge-completed {
    background: #d4edda;
    color: #155724;
}

.badge-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.next-steps {
    grid-column: 1 / -1;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.next-steps ol {
    padding-left: 20px;
    line-height: 1.8;
    text-align: left;
}

.next-steps li {
    margin-bottom: 10px;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 40px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.action-buttons .btn {
    min-width: 200px;
    padding: 12px 30px;
    font-size: 14px;
    font-weight: 600;
}

@media (max-width: 768px) {
    .confirmation-container {
        grid-template-columns: 1fr;
    }
    
    .next-steps {
        grid-column: 1;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        width: 100%;
    }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
