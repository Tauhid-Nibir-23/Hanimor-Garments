<?php
require_once __DIR__ . '/config.php';

// ============= UTILITIES =============

function site_url($path = '') {
    return SITE_URL . $path;
}

function image_url($filename) {
    return UPLOADS_URL . $filename;
}

function h($text) {
    if ($text === null || $text === '') return '';
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . site_url($path));
    exit;
}

// ============= SESSION & AUTH =============

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('danger', 'Please log in first.');
        redirect('login.php');
    }
}

function is_admin() {
    $user = current_user();
    return $user && $user['role'] === 'admin';
}

function require_admin() {
    if (!is_admin()) {
        set_flash('danger', 'Admin access required.');
        redirect('index.php');
    }
}

// ============= USER AUTHENTICATION =============

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// ========== CRUD: READ ==========
// ইউজার খোঁজা এবং লগইনের জন্য পাসওয়ার্ড যাচাই করা
// SQL: SELECT * FROM users WHERE email = ?
// উদ্দেশ্য: ইউজার লগইনের সময় ইমেইল দিয়ে তাকে খুঁজে বের করা
function authenticate($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?'); // SELECT - ডাটা খোঁজা
    $stmt->execute([$email]);
    $user = $stmt->fetch(); // একটি ইউজার ফেরত দেয়
    
    if ($user && verify_password($password, $user['password'])) {
        return $user; // ইউজার মিলেছে
    }
    return null; // ইউজার নেই
}

// ========== CRUD: CREATE ==========
// নতুন ইউজার তৈরি করা (সাইনআপের সময়)
// SQL: INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)
// উদ্দেশ্য: নতুন কাস্টমার রেজিস্টার করা
function create_user($name, $email, $password, $phone = null, $role = 'customer') {
    global $pdo;
    try {
        // INSERT - নতুন রেকর্ড যোগ করা, পাসওয়ার্ড এনক্রিপ্ট করা হয় নিরাপত্তার জন্য
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$name, $email, hash_password($password), $phone, $role]);
    } catch (PDOException $e) {
        return false;
    }
}

// ============= PRODUCTS =============

// ========== CRUD: READ ==========
// সব প্রোডাক্ট খোঁজা (সর্বশেষ যুক্ত হওয়া ক্রম অনুযায়ী)
// SQL: SELECT * FROM products ORDER BY created_at DESC
// উদ্দেশ্য: প্রোডাক্ট লিস্ট পেজে সব পণ্য দেখানো
function fetch_products() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products ORDER BY created_at DESC'); // সব পণ্য খোঁজা
    $stmt->execute();
    return $stmt->fetchAll(); // সব রেকর্ড ফেরত দেয়
}

// ========== CRUD: READ ==========
// ট্রেন্ডিং প্রোডাক্ট খোঁজা (সীমিত সংখ্যা)
// SQL: SELECT * FROM products WHERE is_trending = 1 ORDER BY created_at DESC LIMIT ?
// উদ্দেশ্য: হোম পেজে ট্রেন্ডিং পণ্য দেখানো
function fetch_trending_products($limit = 6) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products WHERE is_trending = 1 ORDER BY created_at DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(); // শুধু ট্রেন্ডিং পণ্য ফেরত দেয়
}

// ========== CRUD: READ ==========
// ফিচার্ড প্রোডাক্ট খোঁজা
// SQL: SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT ?
// উদ্দেশ্য: হোম পেজে বিশেষ পণ্য দেখানো
function fetch_featured_products($limit = 6) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(); // ফিচার্ড পণ্য ফেরত দেয়
}

// ========== CRUD: READ ==========
// একটি নির্দিষ্ট প্রোডাক্ট খোঁজা (ID দিয়ে)
// SQL: SELECT * FROM products WHERE id = ?
// উদ্দেশ্য: প্রোডাক্ট ডিটেইল পেজ এবং এডিট করার সময় ব্যবহৃত হয়
function fetch_product($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?'); // WHERE clause দিয়ে নির্দিষ্ট পণ্য খোঁজা
    $stmt->execute([$id]);
    return $stmt->fetch(); // একটি পণ্য ফেরত দেয়
}

// ========== CRUD: CREATE ==========
// নতুন প্রোডাক্ট তৈরি করা
// SQL: INSERT INTO products (name, description, price, category, image, stock) VALUES (?, ?, ?, ?, ?, ?)
// উদ্দেশ্য: অ্যাডমিন যখন নতুন পণ্য যোগ করে
function create_product($name, $description, $price, $category, $image, $stock) {
    global $pdo;
    // INSERT - নতুন রেকর্ড ডাটাবেসে যোগ করা
    $stmt = $pdo->prepare('INSERT INTO products (name, description, price, category, image, stock) VALUES (?, ?, ?, ?, ?, ?)');
    return $stmt->execute([$name, $description, $price, $category, $image, $stock]);
}

// ========== CRUD: UPDATE ==========
// প্রোডাক্টের তথ্য পরিবর্তন করা
// SQL: UPDATE products SET ... WHERE id = ?
// উদ্দেশ্য: অ্যাডমিন যখন পণ্যের তথ্য এডিট করে (নাম, দাম, ছবি ইত্যাদি)
function update_product($id, $name, $description, $price, $category, $image, $is_featured, $is_trending, $stock) {
    global $pdo;
    // UPDATE - বিদ্যমান রেকর্ড পরিবর্তন করা
    // WHERE id = ? - শুধুমাত্র এই ID এর পণ্য পরিবর্তন হবে
    $stmt = $pdo->prepare('UPDATE products SET name = ?, description = ?, price = ?, category = ?, image = ?, is_featured = ?, is_trending = ?, stock = ?, updated_at = NOW() WHERE id = ?');
    return $stmt->execute([$name, $description, $price, $category, $image, $is_featured, $is_trending, $stock, $id]);
}

// ========== CRUD: DELETE ==========
// প্রোডাক্ট মুছে ফেলা
// SQL: DELETE FROM products WHERE id = ?
// উদ্দেশ্য: অ্যাডমিন যখন কোন পণ্য মুছতে চায়
function delete_product($id) {
    global $pdo;
    // DELETE - রেকর্ড সম্পূর্ণভাবে মুছে ফেলা
    // WHERE id = ? - শুধুমাত্র এই ID এর পণ্য মুছা হবে (অন্য কিছু নয়)
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    return $stmt->execute([$id]);
}

// ============= CART =============

function add_to_cart($user_id, $product_id, $quantity) {
    global $pdo;
    try {
        // Check if product already in cart
        $stmt = $pdo->prepare('SELECT id FROM cart WHERE user_id = ? AND product_id = ?');
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $stmt = $pdo->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?');
            return $stmt->execute([$quantity, $existing['id']]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
            return $stmt->execute([$user_id, $product_id, $quantity]);
        }
    } catch (PDOException $e) {
        return false;
    }
}

function fetch_cart_items($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('SELECT c.*, p.name, p.price, p.image FROM cart c 
                               LEFT JOIN products p ON c.product_id = p.id 
                               WHERE c.user_id = ? ORDER BY c.added_on DESC');
        $stmt->execute([$user_id]);
        $items = $stmt->fetchAll();
        
        // Filter out items where product no longer exists
        $valid_items = array_filter($items, function($item) {
            return $item['product_id'] !== null && $item['price'] !== null;
        });
        
        return array_values($valid_items); // Re-index the array
    } catch (PDOException $e) {
        error_log("Error fetching cart items: " . $e->getMessage());
        return [];
    }
}

function remove_cart_item($cart_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
    return $stmt->execute([$cart_id, $user_id]);
}

function clear_cart($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = ?');
    return $stmt->execute([$user_id]);
}

function cart_total($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += (float)$item['price'] * (int)$item['quantity'];
    }
    return $total;
}

// ============= ORDERS =============

function create_order($user_id, $total_amount, $delivery_address = null, $delivery_city = null) {
    global $pdo;
    
    // Log the order creation attempt
    error_log("Order creation attempt - User: $user_id, Amount: $total_amount, City: $delivery_city");
    
    $order_id = null;
    
    try {
        // Validate input
        if (!$user_id || $total_amount === null || $total_amount === '') {
            error_log("Invalid order data: user_id=$user_id, total_amount=$total_amount");
            return false;
        }
        
        if ((float)$total_amount <= 0) {
            error_log("Invalid total amount: " . $total_amount);
            return false;
        }
        
        // Get cart items first to validate before creating order
        $cart_items = fetch_cart_items($user_id);
        if (empty($cart_items)) {
            error_log("No cart items found for user: $user_id");
            return false;
        }
        
        // Insert order first (without transaction initially)
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, delivery_address, delivery_city) VALUES (?, ?, ?, ?)');
            $success = $stmt->execute([$user_id, $total_amount, $delivery_address, $delivery_city]);
            
            if (!$success) {
                error_log("INSERT orders failed - executeStatement returned false");
                return false;
            }
            
            $order_id = $pdo->lastInsertId();
            
            if (!$order_id || $order_id <= 0) {
                error_log("Failed to get order ID after insertion, lastInsertId returned: " . var_export($order_id, true));
                return false;
            }
            
            error_log("Order created successfully - Order ID: $order_id, Total: $total_amount");
        } catch (PDOException $e) {
            error_log("PDOException creating order record: " . $e->getMessage() . " - " . $e->getCode());
            return false;
        }
        
        // Add order items and update stock
        $items_added = 0;
        foreach ($cart_items as $index => $item) {
            try {
                $product_id = isset($item['product_id']) ? (int)$item['product_id'] : null;
                $quantity = (int)($item['quantity'] ?? 1);
                $price = (float)($item['price'] ?? 0);
                $item_total = $price * $quantity;
                
                if (!$product_id || $quantity <= 0 || $price <= 0) {
                    error_log("Invalid item data [index $index]: product_id=$product_id, quantity=$quantity, price=$price");
                    continue;
                }
                
                // Insert order item
                $item_stmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)');
                $item_success = $item_stmt->execute([
                    $order_id,
                    $product_id,
                    $quantity,
                    $price,
                    $item_total
                ]);
                
                if (!$item_success) {
                    error_log("Failed to insert order item [index $index] for order $order_id");
                    continue;
                }
                
                // Update product stock
                $stock_stmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
                $stock_success = $stock_stmt->execute([$quantity, $product_id]);
                
                if (!$stock_success) {
                    error_log("Failed to update stock for product $product_id");
                    continue;
                }
                
                $items_added++;
                error_log("Added item to order - Product: $product_id, Qty: $quantity, Price: $price");
            } catch (PDOException $e) {
                error_log("PDOException adding order item [index $index]: " . $e->getMessage());
                continue;
            } catch (Exception $e) {
                error_log("Exception adding order item [index $index]: " . $e->getMessage());
                continue;
            }
        }
        
        // Verify at least one item was added
        if ($items_added === 0) {
            error_log("No items were successfully added to order $order_id");
            // Delete the order if no items were added
            try {
                $delete_stmt = $pdo->prepare('DELETE FROM orders WHERE id = ?');
                $delete_stmt->execute([$order_id]);
                error_log("Deleted invalid order $order_id");
            } catch (PDOException $e) {
                error_log("Error deleting invalid order: " . $e->getMessage());
            }
            return false;
        }
        
        error_log("Order $order_id completed successfully with $items_added items");
        return $order_id;
    } catch (Exception $e) {
        error_log("Unexpected exception in create_order: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine());
        return false;
    }
}

function fetch_orders_for_user($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function fetch_all_orders() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT o.*, u.name AS customer_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC');
    $stmt->execute();
    return $stmt->fetchAll();
}

function update_order_status($order_id, $status) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?');
    return $stmt->execute([$status, $order_id]);
}

// ============= CUSTOM ORDERS =============

function save_custom_order($data) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO custom_orders (user_id, company_name, contact_person, email, phone, quantity, fabric_type, preferred_contact, reference_image, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    return $stmt->execute([
        $data['user_id'] ?? null,
        $data['company_name'] ?? null,
        $data['contact_person'],
        $data['email'],
        $data['phone'] ?? null,
        $data['quantity'],
        $data['fabric_type'] ?? null,
        $data['preferred_contact'] ?? 'email',
        $data['reference_image'] ?? null,
        $data['notes'] ?? null
    ]);
}

function fetch_custom_orders() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM custom_orders ORDER BY created_at DESC');
    $stmt->execute();
    return $stmt->fetchAll();
}

// ============= AUCTIONS =============

function create_auction($title, $description, $starting_price, $end_time, $image) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO auctions (title, description, starting_price, current_price, end_time, image) VALUES (?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$title, $description, $starting_price, $starting_price, $end_time, $image]);
    } catch (PDOException $e) {
        return false;
    }
}

function delete_auction($auction_id) {
    global $pdo;
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Delete all bids for this auction
        $stmt = $pdo->prepare('DELETE FROM bids WHERE auction_id = ?');
        $stmt->execute([$auction_id]);
        
        // Delete the auction
        $stmt = $pdo->prepare('DELETE FROM auctions WHERE id = ?');
        $stmt->execute([$auction_id]);
        
        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        $pdo->rollBack();
        return false;
    }
}

function fetch_active_auctions() {
    global $pdo;
    // First, handle expired auctions
    $stmt = $pdo->prepare('SELECT id FROM auctions WHERE status = "active" AND end_time <= NOW()');
    $stmt->execute();
    $expired_auctions = $stmt->fetchAll();
    
    // For each expired auction, mark the winning bid
    foreach ($expired_auctions as $expired) {
        $auction_id = $expired['id'];
        // Get highest bid
        $bid_stmt = $pdo->prepare('SELECT id FROM bids WHERE auction_id = ? ORDER BY bid_amount DESC LIMIT 1');
        $bid_stmt->execute([$auction_id]);
        $highest_bid = $bid_stmt->fetch();
        
        if ($highest_bid) {
            // Mark highest as winning, others as outbid
            $mark_stmt = $pdo->prepare('UPDATE bids SET status = "winning" WHERE id = ?');
            $mark_stmt->execute([$highest_bid['id']]);
            
            $outbid_stmt = $pdo->prepare('UPDATE bids SET status = "outbid" WHERE auction_id = ? AND id != ?');
            $outbid_stmt->execute([$auction_id, $highest_bid['id']]);
        }
        
        // Close the auction
        $close_stmt = $pdo->prepare('UPDATE auctions SET status = "closed" WHERE id = ?');
        $close_stmt->execute([$auction_id]);
    }
    
    // Then fetch active ones
    $stmt = $pdo->prepare('SELECT * FROM auctions WHERE status = "active" AND end_time > NOW() ORDER BY end_time ASC');
    $stmt->execute();
    return $stmt->fetchAll();
}

function fetch_all_auctions() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM auctions ORDER BY created_at DESC');
    $stmt->execute();
    return $stmt->fetchAll();
}

function fetch_auction($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM auctions WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function update_auction_status($id, $status) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE auctions SET status = ? WHERE id = ?');
    return $stmt->execute([$status, $id]);
}

function place_bid($auction_id, $user_id, $bid_amount) {
    global $pdo;
    try {
        $auction = fetch_auction($auction_id);
        
        if (!$auction || $bid_amount <= $auction['current_price']) {
            return false;
        }
        
        // Update auction current price
        $stmt = $pdo->prepare('UPDATE auctions SET current_price = ? WHERE id = ?');
        $stmt->execute([$bid_amount, $auction_id]);
        
        // Mark previous winning/pending bids as outbid
        $stmt = $pdo->prepare('UPDATE bids SET status = "outbid" WHERE auction_id = ? AND status IN ("pending", "winning")');
        $stmt->execute([$auction_id]);
        
        // Add new bid with winning status
        $stmt = $pdo->prepare('INSERT INTO bids (auction_id, user_id, bid_amount, status) VALUES (?, ?, ?, "winning")');
        return $stmt->execute([$auction_id, $user_id, $bid_amount]);
    } catch (PDOException $e) {
        return false;
    }
}

function fetch_bids_for_auction($auction_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT b.*, u.name AS bidder_name, u.email FROM bids b LEFT JOIN users u ON b.user_id = u.id WHERE b.auction_id = ? ORDER BY b.bid_amount DESC LIMIT 5');
    $stmt->execute([$auction_id]);
    return $stmt->fetchAll();
}

function fetch_bids_for_user($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT b.*, a.title AS auction_title FROM bids b JOIN auctions a ON b.auction_id = a.id WHERE b.user_id = ? ORDER BY b.bid_time DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// ============= IMAGE UPLOAD =============

function upload_image($file_input_name, $subfolder = '') {
    if (!isset($_FILES[$file_input_name]) || $_FILES[$file_input_name]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $file = $_FILES[$file_input_name];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!in_array($file['type'], $allowed_types)) {
        return null;
    }
    
    // Create subfolder if specified
    $upload_dir = UPLOADS_DIR;
    if ($subfolder) {
        $upload_dir .= $subfolder . '/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
    }
    
    $filename = uniqid() . '-' . basename($file['name']);
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ($subfolder ? $subfolder . '/' : '') . $filename;
    }
    
    return null;
}

// ============= PAYMENTS =============

function record_payment($user_id, $amount, $status, $method = 'card', $order_id = null, $bid_id = null, $transaction_ref = null) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO payments (user_id, order_id, bid_id, amount, status, method, transaction_reference) VALUES (?, ?, ?, ?, ?, ?, ?)');
    return $stmt->execute([$user_id, $order_id, $bid_id, $amount, $status, $method, $transaction_ref]);
}

// ============= PAYMENT GATEWAY INTEGRATION =============

/**
 * Process payment via Credit Card
 * @param array $cardData Card information (number, cvv, expiry, name)
 * @param float $amount Amount in BDT
 * @param string $description Payment description
 * @return array ['success' => bool, 'transaction_id' => string, 'error' => string]
 */
function process_credit_card_payment($cardData, $amount, $description = 'Order Payment') {
    // Basic validation
    $card_number = preg_replace('/\s+/', '', $cardData['number'] ?? '');
    $cvv = $cardData['cvv'] ?? '';
    $expiry = $cardData['expiry'] ?? '';
    
    if (strlen($card_number) < 13 || strlen($cvv) < 3) {
        return ['success' => false, 'error' => 'Invalid card details'];
    }
    
    // Generate transaction ID
    $transaction_id = 'CC_' . uniqid() . '_' . time();
    
    // In production, integrate with payment gateway like SSLCommerz, 2Checkout, etc.
    // For now, simulate successful payment
    return [
        'success' => true,
        'transaction_id' => $transaction_id,
        'message' => 'Card payment processed successfully'
    ];
}

/**
 * Process payment via bKash
 * @param string $bkashNumber bKash phone number
 * @param float $amount Amount in BDT
 * @param string $description Payment description
 * @return array ['success' => bool, 'transaction_id' => string, 'redirect_url' => string]
 * 
 * INTEGRATION STEPS:
 * 1. Get API credentials from https://www.bkash.com/developer
 * 2. Replace credentials in config.php
 * 3. Use bKash OAuth2 API for authorization
 * 4. Call createPayment API with amount and description
 * 5. Redirect customer to bKash payment page
 * 6. Handle callback with payment status
 */
function process_bkash_payment($bkashNumber, $amount, $description = 'Order Payment') {
    // Check if keys are configured
    if (strpos(BKASH_APP_KEY, 'YOUR_') !== false) {
        return [
            'success' => false,
            'error' => 'bKash credentials not configured. Please add your credentials to config.php'
        ];
    }
    
    // Generate transaction reference
    $trx_id = 'BKASH_' . uniqid() . '_' . time();
    
    try {
        // TODO: Implement actual bKash API integration
        // 1. Get OAuth token using bKash credentials
        // 2. Create payment request with amount
        // 3. Redirect to bKash payment gateway
        // 4. Handle payment callback
        
        // For development, return redirect URL for bKash payment page
        return [
            'success' => true,
            'transaction_id' => $trx_id,
            'redirect_url' => 'https://checkout.bkash.com/payment/' . $trx_id, // Replace with actual bKash endpoint
            'message' => 'Redirecting to bKash payment gateway'
        ];
    } catch (\Exception $e) {
        return ['success' => false, 'error' => 'bKash error: ' . $e->getMessage()];
    }
}

/**
 * Process Cash on Delivery (COD)
 * @param float $amount Order amount in BDT
 * @param string $description Order description
 * @return array ['success' => bool, 'transaction_id' => string]
 */
function process_cash_on_delivery($amount, $description = 'COD Order') {
    // Generate COD transaction ID
    $transaction_id = 'COD_' . uniqid() . '_' . time();
    
    return [
        'success' => true,
        'transaction_id' => $transaction_id,
        'message' => 'Order confirmed. You will pay ' . CURRENCY . ' ' . number_format($amount, 2) . ' on delivery.'
    ];
}

/**
 * Test payment processing (for development/testing)
 * @param float $amount Amount
 * @param string $description Description
 * @return array ['success' => bool, 'transaction_id' => string]
 */
function process_test_payment($amount, $description = 'Test Payment') {
    // Generate a mock transaction ID
    $transaction_id = 'TEST_' . uniqid() . '_' . time();
    return [
        'success' => true,
        'transaction_id' => $transaction_id
    ];
}

// ============= EMAIL NOTIFICATIONS (STUBS) =============

/**
 * Send order confirmation email
 * @param int $order_id Order ID
 * @param string $user_email Customer email
 * @return bool Success status
 * 
 * INTEGRATION STEPS:
 * 1. Configure SMTP in config.php (MAIL_HOST, MAIL_USER, MAIL_PASS)
 * 2. Or use mail() function with proper headers
 * 3. Create HTML email template
 * 4. Include order details, items, total, tracking info
 * 5. Send to customer and admin
 */
function send_order_confirmation_email($order_id, $user_email) {
    // TODO: Implement email notification
    // $to = $user_email;
    // $subject = 'Order Confirmation - Hanimor Garments';
    // $message = build_order_email_template($order_id);
    // $headers = "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\n";
    // mail($to, $subject, $message, $headers);
    // Optionally: log_email('order_confirmation', $order_id, $user_email);
    return true;
}

/**
 * Send new bid notification email
 * @param int $auction_id Auction ID
 * @param int $bidder_id User who placed bid
 * @param float $bid_amount Bid amount
 * @return bool Success status
 * 
 * INTEGRATION STEPS:
 * 1. Fetch auction and previous bid owner details
 * 2. Send email to previous highest bidder (outbid notification)
 * 3. Send confirmation to new bidder
 * 4. Notify admin of bid activity
 */
function send_bid_notification_email($auction_id, $bidder_id, $bid_amount) {
    // TODO: Implement bid notification
    // Notify previous highest bidder they were outbid
    // Notify current bidder their bid was placed
    // Notify admin of auction activity
    return true;
}

/**
 * Send custom order inquiry email
 * @param int $custom_order_id Custom order ID
 * @return bool Success status
 * 
 * INTEGRATION STEPS:
 * 1. Fetch custom order details
 * 2. Send confirmation to customer
 * 3. Send notification to admin for follow-up
 * 4. Include next steps and contact info
 */
function send_custom_order_email($custom_order_id) {
    // TODO: Implement custom order notification
    // Confirm receipt to customer
    // Alert admin for manual review and quote
    return true;
}

/**
 * Send contact form submission email
 * @param string $name Sender name
 * @param string $email Sender email
 * @param string $message Message content
 * @return bool Success status
 */
function send_contact_form_email($name, $email, $message) {
    // TODO: Implement contact email
    // Send confirmation to customer
    // Forward to admin for response
    return true;
}

/**
 * Helper function to build email templates
 * @param string $template_type Type of email (order, bid, contact, etc.)
 * @param array $data Template variables
 * @return string HTML email content
 */
function build_email_template($template_type, $data = []) {
    // TODO: Implement email template builder
    // Create reusable HTML templates for different email types
    // Include company branding, logo, footer
    // Make responsive for mobile clients
    return '';
}

/**
 * Log email for auditing
 * @param string $type Email type
 * @param string $recipient Recipient email
 * @param string $subject Email subject
 * @param int $related_id Related record ID (order_id, etc.)
 * @return bool Success status
 */
function log_email($type, $recipient, $subject, $related_id = null) {
    // TODO: Implement email logging
    // Store in emails table for audit trail
    // Track delivery status
    // Allow admin to resend if needed
    return true;
}

// ============= CONTACT MESSAGES =============

function save_contact_message($name, $email, $message) {
    global $pdo;
    
    try {
        $sql = "INSERT INTO contact_messages (name, email, message, submitted_at) VALUES (?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $email, $message]);
    } catch (Exception $e) {
        error_log("Error saving contact message: " . $e->getMessage());
        return false;
    }
}

function fetch_all_contact_messages() {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM contact_messages ORDER BY submitted_at DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error fetching contact messages: " . $e->getMessage());
        return [];
    }
}

// ============= DELIVERY CHARGES =============

function calculate_delivery_charge($city, $user_id, $order_total) {
    // Always charge delivery - no free shipping
    $city_lower = strtolower(trim($city));
    
    // 1. Inside Dhaka City Corporation - 60 BDT
    if (strpos($city_lower, 'dhaka city') !== false || 
        strpos($city_lower, 'dhaka corporation') !== false ||
        $city_lower === 'dhaka') {
        return 60;
    }
    // 2. Outside Dhaka City Corporation but in Dhaka district - 80 BDT
    elseif (strpos($city_lower, 'dhaka') !== false) {
        return 80;
    }
    // 3. Outside Dhaka district - 120 BDT
    else {
        return 120;
    }
}
