<?php
$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$items = fetch_cart_items($user['id']);

if (empty($items)) {
    set_flash('danger', 'Cart is empty');
    redirect('cart.php');
}

$total = cart_total($items);
$deliveryCharge = 0;
$paymentError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Log the POST data for debugging
    $paymentMethod = $_POST['payment_method'] ?? 'cash_on_delivery';
    error_log("Checkout POST received - User: {$user['id']}, Method: $paymentMethod");
    
    $deliveryAddress = $_POST['delivery_address'] ?? '';
    $deliveryCity = $_POST['delivery_city'] ?? '';
    $deliveryPhone = $_POST['delivery_phone'] ?? '';
    
    // Validate delivery details before processing
    if (empty(trim($deliveryAddress)) || empty(trim($deliveryCity)) || empty(trim($deliveryPhone))) {
        $paymentError = 'Please fill in all delivery details (Address, City, Phone).';
    } else {
        // Calculate delivery charge after validation
        $deliveryCharge = calculate_delivery_charge($deliveryCity, $user['id'], $total);
        $finalTotal = $total + $deliveryCharge;
        
        if ($paymentMethod === 'credit_card') {
            // Process credit card payment
            $cardData = [
                'number' => $_POST['card_number'] ?? '',
                'name' => $_POST['card_name'] ?? '',
                'expiry' => $_POST['card_expiry'] ?? '',
                'cvv' => $_POST['card_cvv'] ?? ''
            ];
            
            $result = process_credit_card_payment($cardData, $finalTotal, 'Hanimor Order - ' . $user['name']);
            
            if ($result['success']) {
                $order_id = create_order($user['id'], $finalTotal, $deliveryAddress, $deliveryCity);
                if ($order_id) {
                    record_payment($user['id'], $finalTotal, 'successful', 'credit_card', $order_id, null, $result['transaction_id']);
                    clear_cart($user['id']);
                    set_flash('success', 'Payment successful! Your order has been placed.');
                    redirect('order-confirmation.php?order_id=' . $order_id);
                } else {
                    error_log("Order creation failed for user {$user['id']}, payment method: credit_card, amount: $finalTotal");
                    $paymentError = 'Failed to create order. Please try again.';
                }
            } else {
                $paymentError = $result['error'] ?? 'Payment processing failed.';
            }
        } elseif ($paymentMethod === 'bkash') {
            // Process bKash payment
            $bkashNumber = $_POST['bkash_number'] ?? '';
            
            if (!preg_match('/^01[3-9]\d{8}$/', $bkashNumber)) {
                $paymentError = 'Invalid bKash number. Please enter a valid 11-digit number starting with 01.';
            } else {
                $result = process_bkash_payment($bkashNumber, $finalTotal, 'Hanimor Order');
                
                if ($result['success']) {
                    $order_id = create_order($user['id'], $finalTotal, $deliveryAddress, $deliveryCity);
                    if ($order_id) {
                        record_payment($user['id'], $finalTotal, 'successful', 'bkash', $order_id, null, $result['transaction_id']);
                        clear_cart($user['id']);
                        set_flash('success', 'Payment successful! Your order has been placed.');
                        redirect('order-confirmation.php?order_id=' . $order_id);
                    } else {
                        error_log("Order creation failed for user {$user['id']}, payment method: bkash, amount: $finalTotal");
                        $paymentError = 'Failed to create order. Please try again.';
                    }
                } else {
                    $paymentError = $result['error'] ?? 'bKash payment failed.';
                }
            }
        } else {
            // Cash on Delivery
            $result = process_cash_on_delivery($finalTotal, 'Hanimor COD Order');
            
            if ($result['success']) {
                $order_id = create_order($user['id'], $finalTotal, $deliveryAddress, $deliveryCity);
                if ($order_id) {
                    record_payment($user['id'], $finalTotal, 'pending', 'cash_on_delivery', $order_id, null, $result['transaction_id']);
                    clear_cart($user['id']);
                    set_flash('success', 'Order placed successfully! You will pay on delivery.');
                    redirect('order-confirmation.php?order_id=' . $order_id);
                } else {
                    $paymentError = 'Failed to create order. Please try again.';
                }
            } else {
                $paymentError = 'Failed to process order. Please try again.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<h1 class="section-title">Checkout</h1>

<section class="section" style="margin-top: 30px;">
    <form id="paymentForm" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; grid-template-rows: auto auto;">
        
        <!-- TOP LEFT: Order Summary -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); grid-column: 1; grid-row: 1;">
            <h2 style="font-size: 18px; margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #8b7355; padding-bottom: 15px;">Order Summary</h2>
            
            <!-- Items List -->
            <div style="margin-bottom: 20px; max-height: 300px; overflow-y: auto;">
                <?php foreach ($items as $item): 
                    $item_total = ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
                ?>
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #ecf0f1; font-size: 13px;">
                    <div>
                        <div style="font-weight: 500; color: #2c3e50; margin-bottom: 3px;"><?php echo h($item['name'] ?? $item['product_name'] ?? 'Unknown Product'); ?></div>
                        <small style="color: #999;">Qty: <?php echo (int)$item['quantity']; ?></small>
                    </div>
                    <div style="font-weight: 600; color: #8b7355; text-align: right;">
                        ৳ <?php echo number_format($item_total, 2); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pricing -->
            <div style="border-top: 2px solid #ecf0f1; padding-top: 15px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px;">
                    <span style="color: #666;">Subtotal</span>
                    <span style="color: #2c3e50;">৳ <?php echo number_format($total, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px;" data-delivery-amount>
                    <span style="color: #666;">Delivery</span>
                    <span style="color: #e74c3c;">
                        ৳ <?php echo number_format($deliveryCharge, 2); ?>
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 12px; border-top: 2px solid #8b7355; font-size: 18px; font-weight: 700;" data-total-amount>
                    <span style="color: #2c3e50;">Total</span>
                    <span style="color: #8b7355;">৳ <?php echo number_format($total + $deliveryCharge, 2); ?></span>
                </div>
            </div>

            <!-- Billing Info -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 20px; font-size: 13px;">
                <h4 style="margin-bottom: 10px; color: #2c3e50;">Delivery To</h4>
                <p style="margin: 5px 0; color: #555;"><strong><?php echo h($user['name']); ?></strong></p>
                <p style="margin: 5px 0; color: #666;"><?php echo h($user['email']); ?></p>
                <p style="margin: 5px 0; color: #666;"><?php echo h($user['phone'] ?? 'No phone'); ?></p>
            </div>

            <!-- Security Badge -->
            <div style="background: #e7f3ff; border-left: 4px solid #2196F3; padding: 12px; margin-top: 15px; border-radius: 4px; font-size: 12px; color: #0c5460;">
                ✓ Secure checkout<br>✓ Encrypted payment<br>✓ Money-back guarantee
            </div>
        </div>

        <!-- TOP RIGHT: Payment Method -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); grid-column: 2; grid-row: 1; display: grid; grid-template-rows: auto auto 1fr;">
            <?php if ($paymentError): ?>
            <div style="background: #fee; border-left: 4px solid #e74c3c; color: #c0392b; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <strong>Error:</strong> <?php echo h($paymentError); ?>
            </div>
            <?php endif; ?>

            <h2 style="font-size: 20px; margin-bottom: 20px; color: #2c3e50;">Payment Method</h2>
            
            <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e0e0e0; border-radius: 6px; cursor: pointer; transition: all 0.3s; background: white;">
                    <input type="radio" name="payment_method" value="credit_card" checked style="width: 18px; height: 18px; cursor: pointer; margin-right: 12px;" onchange="togglePaymentSection()">
                    <div style="flex: 1;">
                        <strong style="color: #2c3e50; display: block;">💳 Credit/Debit Card</strong>
                        <small style="color: #666;">Visa, MasterCard, or other cards</small>
                    </div>
                </label>
                
                <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e0e0e0; border-radius: 6px; cursor: pointer; transition: all 0.3s; background: white;">
                    <input type="radio" name="payment_method" value="bkash" style="width: 18px; height: 18px; cursor: pointer; margin-right: 12px;" onchange="togglePaymentSection()">
                    <div style="flex: 1;">
                        <strong style="color: #2c3e50; display: block;">📱 bKash</strong>
                        <small style="color: #666;">Fast mobile payment</small>
                    </div>
                </label>
                
                <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e0e0e0; border-radius: 6px; cursor: pointer; transition: all 0.3s; background: white;">
                    <input type="radio" name="payment_method" value="cash_on_delivery" style="width: 18px; height: 18px; cursor: pointer; margin-right: 12px;" onchange="togglePaymentSection()">
                    <div style="flex: 1;">
                        <strong style="color: #2c3e50; display: block;">💵 Cash on Delivery</strong>
                        <small style="color: #666;">Pay when you receive your order</small>
                    </div>
                </label>
            </div>

            <!-- Payment Details Container - Fixed Height -->
            <div style="background: #f9f9f9; padding: 20px; border-radius: 6px; height: 240px; overflow-y: auto;">
                <!-- Credit Card Section -->
                <div id="creditCardSection" style="display: block;">
                    <h3 style="font-size: 15px; margin: 0 0 15px 0; color: #2c3e50; font-weight: 600;">Card Details</h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: 500; margin-bottom: 5px; color: #333; font-size: 12px;">Card Number</label>
                        <input type="text" id="cardNumber" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" style="width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: 500; margin-bottom: 5px; color: #333; font-size: 12px;">Cardholder Name</label>
                        <input type="text" name="card_name" placeholder="John Doe" style="width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; box-sizing: border-box;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label style="display: block; font-weight: 500; margin-bottom: 5px; color: #333; font-size: 12px;">Expiry (MM/YY)</label>
                            <input type="text" id="cardExpiry" name="card_expiry" placeholder="12/25" maxlength="5" style="width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 500; margin-bottom: 5px; color: #333; font-size: 12px;">CVV</label>
                            <input type="text" id="cardCVV" name="card_cvv" placeholder="123" maxlength="4" style="width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; box-sizing: border-box;">
                        </div>
                    </div>
                </div>

                <!-- bKash Section -->
                <div id="bkashSection" style="display: none;">
                    <h3 style="font-size: 15px; margin: 0 0 15px 0; color: #2c3e50; font-weight: 600;">bKash Number</h3>
                    <input type="text" id="bkashNumber" name="bkash_number" placeholder="01700000000" maxlength="11" style="width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; margin-bottom: 10px; box-sizing: border-box;">
                    <small style="color: #666; display: block; font-size: 11px;">Enter 11-digit bKash number starting with 01</small>
                </div>

                <!-- Cash on Delivery Section -->
                <div id="codSection" style="display: none; padding: 20px 0;">
                    <h3 style="font-size: 15px; margin: 0 0 12px 0; color: #2c3e50; font-weight: 600;">Payment at Delivery</h3>
                    <p style="color: #333; margin: 0; line-height: 1.6; font-size: 13px;">
                        You will pay <strong style="color: #8b7355; font-size: 16px;" id="codAmount">৳ <?php echo number_format($total + $deliveryCharge, 2); ?></strong> 
                        <br><small style="color: #666; font-size: 11px;">(includes delivery charge)</small>
                    </p>
                </div>
            </div>
        </div>

        <!-- BOTTOM LEFT: Delivery Address -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); grid-column: 1; grid-row: 2;">
            <h2 style="font-size: 20px; margin-bottom: 20px; color: #2c3e50;">📍 Delivery Address</h2>
            
            <div style="margin-bottom: 18px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Full Address <span style="color: #e74c3c;">*</span></label>
                <textarea name="delivery_address" placeholder="Enter your complete street address" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; font-family: Arial; min-height: 80px;" required></textarea>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Delivery Area <span style="color: #e74c3c;">*</span></label>
                <select name="delivery_city" id="deliveryArea" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" required onchange="updateDeliveryCharge()">
                    <option value="">Select delivery area...</option>
                    <option value="Dhaka City">Dhaka City Corporation - ৳60</option>
                    <option value="Outside Dhaka City">Outside Dhaka City Corporation - ৳80</option>
                    <option value="Other District">Outside Dhaka District - ৳120</option>
                </select>
                <small style="color: #666; display: block; margin-top: 6px; line-height: 1.6;">
                    📦 <strong>Delivery Charges:</strong><br>
                    • Dhaka City Corporation: ৳60<br>
                    • Outside Dhaka City Corp (Dhaka): ৳80<br>
                    • Outside Dhaka District: ৳120
                </small>
            </div>

            <div style="margin-bottom: 0;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Contact Phone <span style="color: #e74c3c;">*</span></label>
                <input type="tel" name="delivery_phone" placeholder="e.g., 01700000000" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" required>
            </div>
        </div>

        <!-- BOTTOM RIGHT: Action Buttons -->
        <div style="display: flex; flex-direction: column; gap: 15px; grid-column: 2; grid-row: 2; justify-content: flex-end;">
            <button type="submit" id="submitBtn" class="btn" style="padding: 16px; font-size: 18px; width: 100%;">Place Order</button>
            <a href="<?php echo site_url('cart.php'); ?>" class="btn btn-outline" style="padding: 16px; font-size: 18px; text-align: center; display: flex; align-items: center; justify-content: center; text-decoration: none; width: 100%;">Back to Cart</a>
        </div>
    </form>
</section>

<script>
// Format card number input
if (document.getElementById('cardNumber')) {
    document.getElementById('cardNumber').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        e.target.value = formattedValue;
    });
}

// Format expiry date input
if (document.getElementById('cardExpiry')) {
    document.getElementById('cardExpiry').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4);
        }
        e.target.value = value;
    });
}

// Format CVV input
if (document.getElementById('cardCVV')) {
    document.getElementById('cardCVV').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });
}

// Format bKash number
if (document.getElementById('bkashNumber')) {
    document.getElementById('bkashNumber').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });
}

// Toggle payment sections
function togglePaymentSection() {
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    document.getElementById('creditCardSection').style.display = method === 'credit_card' ? 'block' : 'none';
    document.getElementById('bkashSection').style.display = method === 'bkash' ? 'block' : 'none';
    document.getElementById('codSection').style.display = method === 'cash_on_delivery' ? 'block' : 'none';
}

// Update delivery charge display
function updateDeliveryCharge() {
    const area = document.getElementById('deliveryArea').value;
    let charge = 0;
    if (area === 'Dhaka City') charge = 60;
    else if (area === 'Outside Dhaka City') charge = 80;
    else if (area === 'Other District') charge = 120;
    
    const subtotal = <?php echo $total; ?>;
    const newTotal = subtotal + charge;
    
    // Update delivery line
    const deliveryLine = document.querySelector('[data-delivery-amount]');
    if (deliveryLine) {
        const span = deliveryLine.querySelector('span:last-child');
        span.textContent = '৳ ' + charge.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    // Update total line
    const totalLine = document.querySelector('[data-total-amount]');
    if (totalLine) {
        const span = totalLine.querySelector('span:last-child');
        span.textContent = '৳ ' + newTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    // Update COD amount display
    const codAmount = document.getElementById('codAmount');
    if (codAmount) {
        codAmount.textContent = '৳ ' + newTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
}

// Show confirmation popup
function showConfirmation() {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    
    const content = document.createElement('div');
    content.style.cssText = `
        background: white;
        padding: 40px;
        border-radius: 12px;
        text-align: center;
        max-width: 400px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    `;
    
    content.innerHTML = `
        <div style="font-size: 50px; margin-bottom: 20px;">✅</div>
        <h2 style="color: #2c3e50; font-size: 24px; margin: 0 0 15px 0;">Order Confirmed!</h2>
        <p style="color: #666; font-size: 16px; margin: 0 0 20px 0;">Processing your payment...</p>
        <div style="display: flex; gap: 10px;">
            <button onclick="location.reload()" style="flex: 1; padding: 12px; background: #8b7355; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600;">OK</button>
        </div>
    `;
    
    modal.appendChild(content);
    document.body.appendChild(modal);
}

// Form validation
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    const submitBtn = document.getElementById('submitBtn');
    
    if (method === 'credit_card') {
        const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
        const cardExpiry = document.getElementById('cardExpiry').value;
        const cardCVV = document.getElementById('cardCVV').value;
        
        if (cardNumber.length < 13) {
            e.preventDefault();
            alert('❌ Please enter a valid card number');
            return false;
        }
        if (!cardExpiry.match(/^\d{2}\/\d{2}$/)) {
            e.preventDefault();
            alert('❌ Please enter expiry date (MM/YY)');
            return false;
        }
        if (cardCVV.length < 3) {
            e.preventDefault();
            alert('❌ Please enter a valid CVV');
            return false;
        }
    } else if (method === 'bkash') {
        const bkashNumber = document.getElementById('bkashNumber').value;
        if (!bkashNumber.match(/^01[3-9]\d{8}$/)) {
            e.preventDefault();
            alert('❌ Invalid bKash number. Must be 11 digits starting with 01');
            return false;
        }
    }
    
    // Disable submit button and show confirmation
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0.6';
    submitBtn.style.cursor = 'not-allowed';
    showConfirmation();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
