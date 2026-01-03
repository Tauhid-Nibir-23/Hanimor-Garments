<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$custom_orders = fetch_custom_orders();
$pageTitle = 'Custom Orders';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Custom Orders</h1>

<section class="section">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Company</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Quantity</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($custom_orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo h($order['company_name']); ?></td>
                <td><?php echo h($order['contact_person']); ?></td>
                <td><?php echo h($order['email']); ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
