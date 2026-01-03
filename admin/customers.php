<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    redirect('../index.php');
}

// Get all customers
try {
    $stmt = $pdo->prepare('SELECT id, name, email, phone, created_at FROM users WHERE role = ? ORDER BY created_at DESC');
    $stmt->execute(['customer']);
    $customers = $stmt->fetchAll();
} catch (PDOException $e) {
    $customers = [];
}

// Get customer count
$customer_count = count($customers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Admin</title>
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
            <h1>Manage Customers</h1>
            <a href="<?php echo site_url('admin/index.php'); ?>" class="back-btn">← Back to Dashboard</a>
        </div>

        <div class="table-container">
            <?php if (count($customers) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($customer['id']); ?></td>
                                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                                <td>
                                    <a href="<?php echo site_url('admin/customer-orders.php?customer_id=' . $customer['id']); ?>" class="btn-view">View Orders</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>No customers found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once('../includes/footer.php'); ?>
</body>
</html>
