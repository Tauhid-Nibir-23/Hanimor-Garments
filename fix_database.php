<?php
require_once 'includes/config.php';

try {
    // Check if columns already exist
    $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'delivery_address'");
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        $pdo->exec('ALTER TABLE orders ADD COLUMN delivery_address TEXT DEFAULT NULL AFTER contact_phone');
        echo "✓ delivery_address column added successfully<br>";
    } else {
        echo "✓ delivery_address column already exists<br>";
    }
    
    // Check for delivery_city
    $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'delivery_city'");
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        $pdo->exec('ALTER TABLE orders ADD COLUMN delivery_city VARCHAR(100) DEFAULT NULL AFTER delivery_address');
        echo "✓ delivery_city column added successfully<br>";
    } else {
        echo "✓ delivery_city column already exists<br>";
    }
    
    echo "<br><strong>Database fixed! Stock updates will now work correctly.</strong>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
