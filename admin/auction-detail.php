<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$auction_id = (int)($_GET['id'] ?? 0);

if (!$auction_id) {
    set_flash('danger', 'Invalid auction');
    redirect('admin/auctions.php');
}

// Get auction details
$auction = null;
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM auctions WHERE id = ?');
$stmt->execute([$auction_id]);
$auction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auction) {
    set_flash('danger', 'Auction not found');
    redirect('admin/auctions.php');
}

// If auction is expired or closed, ensure winning bid is marked
if (($auction['status'] === 'active' && strtotime($auction['end_time']) <= time()) || $auction['status'] === 'closed') {
    // Check if there are any pending bids - if so, mark the highest as winning
    $pending_check = $pdo->prepare('SELECT COUNT(*) as count FROM bids WHERE auction_id = ? AND status = "pending"');
    $pending_check->execute([$auction_id]);
    $pending_result = $pending_check->fetch();
    
    if ($pending_result['count'] > 0) {
        // Get highest bid
        $bid_stmt = $pdo->prepare('SELECT id FROM bids WHERE auction_id = ? ORDER BY bid_amount DESC LIMIT 1');
        $bid_stmt->execute([$auction_id]);
        $highest_bid = $bid_stmt->fetch();
        
        if ($highest_bid) {
            // Mark highest as winning, others as outbid
            $mark_stmt = $pdo->prepare('UPDATE bids SET status = "winning" WHERE id = ?');
            $mark_stmt->execute([$highest_bid['id']]);
            
            $outbid_stmt = $pdo->prepare('UPDATE bids SET status = "outbid" WHERE auction_id = ? AND id != ? AND status = "pending"');
            $outbid_stmt->execute([$auction_id, $highest_bid['id']]);
        }
    }
    
    // If auction is still active but expired, close it
    if ($auction['status'] === 'active' && strtotime($auction['end_time']) <= time()) {
        $close_stmt = $pdo->prepare('UPDATE auctions SET status = "closed" WHERE id = ?');
        $close_stmt->execute([$auction_id]);
        
        // Refresh auction data
        $stmt = $pdo->prepare('SELECT * FROM auctions WHERE id = ?');
        $stmt->execute([$auction_id]);
        $auction = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Handle reopen auction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reopen_auction'])) {
    if (update_auction_status($auction_id, 'active')) {
        set_flash('success', 'Auction reopened');
        redirect('admin/auction-detail.php?id=' . $auction_id);
    } else {
        set_flash('danger', 'Failed to reopen auction');
    }
}

// Get all bids for this auction
$stmt = $pdo->prepare('
    SELECT b.*, u.name AS bidder_name, u.email AS bidder_email 
    FROM bids b 
    LEFT JOIN users u ON b.user_id = u.id 
    WHERE b.auction_id = ? 
    ORDER BY b.bid_time DESC
');
$stmt->execute([$auction_id]);
$bids = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Auction Details';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Auction Details</h1>

<section class="section" style="display: grid; grid-template-columns: 1fr 350px; gap: 40px; margin-top: 30px;">
    <!-- Left: Auction Info -->
    <div>
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <!-- Auction Image -->
            <?php if ($auction['image']): ?>
            <div style="width: 100%; height: 300px; background: #f0f0f0; border-radius: 6px; margin-bottom: 20px; overflow: hidden;">
                <img src="<?php echo image_url($auction['image']); ?>" alt="<?php echo h($auction['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <?php endif; ?>

            <h2 style="font-size: 24px; color: #2c3e50; margin-bottom: 15px;"><?php echo h($auction['title']); ?></h2>
            
            <p style="color: #666; font-size: 15px; line-height: 1.6; margin-bottom: 25px;"><?php echo h($auction['description']); ?></p>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 6px; margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                    <span style="color: #666;">Starting Price:</span>
                    <span style="font-weight: 600; color: #2c3e50;">৳ <?php echo number_format($auction['starting_price'], 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                    <span style="color: #666;">Current Price:</span>
                    <span style="font-weight: 600; font-size: 18px; color: #8b7355;">৳ <?php echo number_format($auction['current_price'], 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                    <span style="color: #666;">Status:</span>
                    <span style="padding: 4px 12px; border-radius: 20px; background: <?php echo $auction['status'] === 'active' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $auction['status'] === 'active' ? '#155724' : '#721c24'; ?>; font-size: 13px; font-weight: 600;">
                        <?php echo ucfirst($auction['status']); ?>
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #666;">Ends:</span>
                    <span style="font-weight: 600; color: #2c3e50;"><?php echo date('M d, Y H:i', strtotime($auction['end_time'])); ?></span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <?php if ($auction['status'] === 'closed'): ?>
                <form method="post" style="grid-column: 1 / 3;">
                    <input type="hidden" name="reopen_auction" value="1">
                    <button type="submit" class="btn" style="width: 100%; padding: 12px; background: #27ae60;">Reopen Auction</button>
                </form>
                <?php endif; ?>
                <a href="auctions.php" class="btn" style="width: 100%; padding: 12px; text-align: center; text-decoration: none;">Back to List</a>
            </div>
        </div>

        <!-- Bids Section -->
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h3 style="font-size: 20px; color: #2c3e50; margin-bottom: 20px;">Bidding History (<?php echo count($bids); ?> bids)</h3>

            <?php if (empty($bids)): ?>
            <p style="color: #999; text-align: center; padding: 20px;">No bids yet</p>
            <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white;">
                            <th style="padding: 12px; text-align: left; font-weight: 600;">Bidder</th>
                            <th style="padding: 12px; text-align: left; font-weight: 600;">Email</th>
                            <th style="padding: 12px; text-align: right; font-weight: 600;">Bid Amount</th>
                            <th style="padding: 12px; text-align: left; font-weight: 600;">Status</th>
                            <th style="padding: 12px; text-align: left; font-weight: 600;">Bid Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bids as $bid): ?>
                        <tr style="border-bottom: 1px solid #ecf0f1;">
                            <td style="padding: 12px; color: #2c3e50;"><strong><?php echo h($bid['bidder_name']); ?></strong></td>
                            <td style="padding: 12px; color: #666;"><?php echo h($bid['bidder_email']); ?></td>
                            <td style="padding: 12px; text-align: right; font-weight: 600; color: #8b7355;">৳ <?php echo number_format($bid['bid_amount'], 2); ?></td>
                            <td style="padding: 12px;">
                                <span style="padding: 4px 10px; border-radius: 4px; background: <?php 
                                    if ($bid['status'] === 'winning') echo '#d4edda';
                                    elseif ($bid['status'] === 'outbid') echo '#fff3cd';
                                    else echo '#e2e3e5';
                                ?>; color: <?php 
                                    if ($bid['status'] === 'winning') echo '#155724';
                                    elseif ($bid['status'] === 'outbid') echo '#856404';
                                    else echo '#383d41';
                                ?>; font-size: 12px; font-weight: 600;">
                                    <?php echo ucfirst($bid['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 12px; color: #999; font-size: 13px;"><?php echo date('M d, Y H:i', strtotime($bid['bid_time'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right: Summary -->
    <div>
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: sticky; top: 100px;">
            <h3 style="font-size: 18px; margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #8b7355; padding-bottom: 15px;">Summary</h3>

            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <p style="margin: 8px 0; color: #666; font-size: 13px;">
                    <strong>Total Bids:</strong> <span style="float: right; color: #2c3e50; font-weight: 600;"><?php echo count($bids); ?></span>
                </p>
                <p style="margin: 8px 0; color: #666; font-size: 13px;">
                    <strong>Highest Bid:</strong> <span style="float: right; color: #8b7355; font-weight: 600;">
                        <?php 
                        $highest = array_reduce($bids, function($carry, $bid) {
                            return ($bid['bid_amount'] > $carry) ? $bid['bid_amount'] : $carry;
                        }, $auction['current_price']);
                        echo '৳ ' . number_format($highest, 2);
                        ?>
                    </span>
                </p>
                <p style="margin: 8px 0; color: #666; font-size: 13px;">
                    <strong>Active Bidders:</strong> <span style="float: right; color: #2c3e50; font-weight: 600;">
                        <?php echo count(array_unique(array_column($bids, 'user_id'))); ?>
                    </span>
                </p>
            </div>

            <!-- Status Badge -->
            <div style="background: <?php echo $auction['status'] === 'active' ? '#d4edda' : '#f8d7da'; ?>; border-left: 4px solid <?php echo $auction['status'] === 'active' ? '#28a745' : '#dc3545'; ?>; padding: 12px; border-radius: 4px; font-size: 13px; color: <?php echo $auction['status'] === 'active' ? '#155724' : '#721c24'; ?>;">
                <strong><?php echo ucfirst($auction['status']); ?></strong>
                <p style="margin: 8px 0 0 0; font-size: 12px;">
                    <?php 
                    if ($auction['status'] === 'active') {
                        echo 'Auction is currently live';
                    } else {
                        echo 'Auction has ended';
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
