<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['close_auction'])) {
        if (update_auction_status((int)$_POST['close_auction'], 'closed')) {
            set_flash('success', 'Auction closed');
        }
        redirect('admin/auctions.php');
    }
    
    if (isset($_POST['delete_auction'])) {
        if (delete_auction((int)$_POST['delete_auction'])) {
            set_flash('success', 'Auction deleted successfully');
        } else {
            set_flash('danger', 'Failed to delete auction');
        }
        redirect('admin/auctions.php');
    }

    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $start_price = (float)($_POST['starting_price'] ?? 0);
    $end_time = $_POST['end_time'] ?? '';

    // Validate required fields
    if (empty($title) || empty($start_price) || empty($end_time)) {
        set_flash('danger', 'Please fill in all required fields');
        redirect('admin/auctions.php');
    }

    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = upload_image('image', 'Auction');
        if (!$image) {
            set_flash('danger', 'Error uploading image. Please try again.');
            redirect('admin/auctions.php');
        }
    } else {
        set_flash('danger', 'Please upload an auction image');
        redirect('admin/auctions.php');
    }

    if (create_auction($title, $desc, $start_price, $end_time, $image)) {
        set_flash('success', 'Auction created successfully!');
    } else {
        set_flash('danger', 'Error creating auction. Please try again.');
    }

    redirect('admin/auctions.php');
}

$auctions = fetch_all_auctions();
$pageTitle = 'Manage Auctions';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Manage Auctions</h1>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">Create New Auction</h2>
    
    <?php if (isset($_SESSION['flash'])): ?>
    <div style="background: <?php echo $_SESSION['flash']['type'] === 'success' ? '#d4edda' : '#f8d7da'; ?>; border: 1px solid <?php echo $_SESSION['flash']['type'] === 'success' ? '#28a745' : '#f5c6cb'; ?>; color: <?php echo $_SESSION['flash']['type'] === 'success' ? '#155724' : '#721c24'; ?>; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <?php echo h($_SESSION['flash']['message']); ?>
    </div>
    <?php unset($_SESSION['flash']); endif; ?>
    
    <form method="post" enctype="multipart/form-data" style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">Title *</label>
            <input type="text" name="title" placeholder="Auction title" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">Description</label>
            <textarea name="description" placeholder="Auction description" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box; min-height: 100px;"></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Starting Price * (৳)</label>
                <input type="number" name="starting_price" placeholder="5000" step="0.01" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">End Time *</label>
                <input type="datetime-local" name="end_time" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">Auction Image *</label>
            <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;" required>
            <small style="color: #666; display: block; margin-top: 5px;">Allowed: JPG, PNG, GIF (max 5MB)</small>
        </div>

        <button type="submit" class="btn" style="padding: 12px 30px; font-size: 16px;">Create Auction</button>
    </form>
</section>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">All Auctions (<?php echo count($auctions); ?>)</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Starting Price</th>
                <th>Current Price</th>
                <th>Status</th>
                <th>Ends</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($auctions as $a): ?>
            <tr>
                <td><a href="auction-detail.php?id=<?php echo $a['id']; ?>" style="color: #8b7355; text-decoration: none; font-weight: 500;"><?php echo h($a['title']); ?></a></td>
                <td>৳ <?php echo number_format($a['starting_price'], 2); ?></td>
                <td>৳ <?php echo number_format($a['current_price'], 2); ?></td>
                <td><?php echo ucfirst($a['status']); ?></td>
                <td><?php echo date('M d, Y H:i', strtotime($a['end_time'])); ?></td>
                <td>
                    <a href="auction-detail.php?id=<?php echo $a['id']; ?>" class="btn" style="padding: 6px 15px; font-size: 13px; display: inline-block; text-decoration: none;">View</a>
                    <?php if ($a['status'] === 'active'): ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="close_auction" value="<?php echo $a['id']; ?>">
                        <button type="submit" class="btn" style="padding: 6px 15px; font-size: 13px; background: #e74c3c; margin-left: 5px;" onclick="return confirm('Close auction?')">Close</button>
                    </form>
                    <?php endif; ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="delete_auction" value="<?php echo $a['id']; ?>">
                        <button type="submit" class="btn" style="padding: 6px 15px; font-size: 13px; background: #c0392b; margin-left: 5px;" onclick="return confirm('Delete auction? This will also remove all bids.')">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
