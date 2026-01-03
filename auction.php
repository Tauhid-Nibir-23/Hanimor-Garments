<?php
$pageTitle = 'Auction';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auction_id'])) {
    if (!is_logged_in()) {
        set_flash('danger', 'Please log in to bid');
        redirect('login.php');
    }
    
    $user = current_user();
    $bid_amount = (float)$_POST['bid_amount'];
    $auction_id = (int)$_POST['auction_id'];
    
    if (place_bid($auction_id, $user['id'], $bid_amount)) {
        set_flash('success', 'Bid placed successfully!');
    } else {
        set_flash('danger', 'Bid must be higher than current bid');
    }
    redirect('auction.php');
}

$auctions = fetch_active_auctions();
include __DIR__ . '/includes/header.php';
?>

<h1 class="section-title">Exclusive Auctions</h1>
<p class="section-subtitle">Bid on limited-edition and sample garments</p>

<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; margin-bottom: 40px;">
    <?php foreach ($auctions as $auction): 
        $bids = fetch_bids_for_auction($auction['id']);
        $min_bid = $auction['current_price'] + 1;
    ?>
    <div class="product-card" data-end-time="<?php echo $auction['end_time']; ?>" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="width: 100%; height: 350px; background-color: #f0f0f0; overflow: hidden;">
            <?php if ($auction['image']): ?>
                <img src="<?php echo image_url($auction['image']); ?>" alt="<?php echo h($auction['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                <div style="display:flex; align-items:center; justify-content:center; height:100%; background:#eee; color:#999;">No image</div>
            <?php endif; ?>
        </div>
        <div style="padding: 25px;">
            <h3 style="font-size: 18px; margin-bottom: 10px; color: #2c3e50;"><?php echo h($auction['title']); ?></h3>
            <p style="color: #666; margin-bottom: 15px; font-size: 14px;"><?php echo h($auction['description']); ?></p>
            <div style="font-size: 18px; font-weight: 600; color: #8b7355; margin-bottom: 10px;">Current: ৳ <?php echo number_format($auction['current_price'], 2); ?></div>
            <p style="font-size: 13px; color: #999; margin-bottom: 20px;">
                Ends: <span class="countdown"><?php echo $auction['end_time']; ?></span>
            </p>
            <?php if (is_logged_in()): ?>
            <form method="post" style="display: grid; grid-template-columns: 1fr 120px; gap: 10px; align-items: center;">
                <input type="hidden" name="auction_id" value="<?php echo $auction['id']; ?>">
                <input type="number" name="bid_amount" step="0.01" min="<?php echo $min_bid; ?>" placeholder="Bid amount" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                <button type="submit" class="btn" style="padding: 10px; font-size: 14px;">Place Bid</button>
            </form>
            <?php else: ?>
                <a href="<?php echo site_url('login.php'); ?>" class="btn" style="display: block; text-align: center; padding: 10px; text-decoration: none;">Login to Bid</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($auctions)): ?>
    <p class="text-center py-40">No active auctions at the moment.</p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
