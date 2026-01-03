<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    redirect('../index.php');
}

$customer_id = $_GET['customer_id'] ?? 0;

// Get customer info
try {
    $stmt = $pdo->prepare('SELECT id, name, email, phone FROM users WHERE id = ? AND role = ?');
    $stmt->execute([$customer_id, 'customer']);
    $customer = $stmt->fetch();
    
    if (!$customer) {
        die('Customer not found');
    }
    
    // Get customer orders
    $stmt = $pdo->prepare('SELECT id, created_at, total_amount, status FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$customer_id]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders - Admin</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .customer-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .customer-info h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        .info-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: 600;
            color: #7f8c8d;
        }
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .btn-view {
            background: #3498db;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-view:hover {
            background: #2980b9;
        }
        .back-btn {
            background: #95a5a6;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
        }
        .back-btn:hover {
            background: #7f8c8d;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .status.completed {
            background: #d4edda;
            color: #155724;
        }
        .status.pending {
            background: #fff3cd;
            color: #856404;
        }
        .status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <?php require_once('../includes/header.php'); ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Customer Orders</h1>
            <a href="<?php echo site_url('admin/customers.php'); ?>" class="back-btn">← Back to Customers</a>
        </div>

        <div class="customer-info">
            <h3>Customer Information</h3>
            <div class="info-row">
                <div class="info-label">Name:</div>
                <div><?php echo htmlspecialchars($customer['name']); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div><?php echo htmlspecialchars($customer['email']); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></div>
            </div>
        </div>

        <h2 style="margin-top: 30px;">Orders (<?php echo count($orders); ?>)</h2>
        
        <div class="table-container">
            <?php if (count($orders) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Order Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($order['total_amount']); ?> BDT</td>
                                <td>
                                    <span class="status <?php echo strtolower($order['status']); ?>">
                                        <?php echo htmlspecialchars(ucfirst($order['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo site_url('admin/orders.php'); ?>" class="btn-view">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>No orders found for this customer.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once('../includes/footer.php'); ?>
</body>
</html>
