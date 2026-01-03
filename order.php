<?php
$pageTitle = 'Order';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = (int)($_POST['quantity'] ?? 0);
    if ($qty < 200) {
        set_flash('danger', 'Minimum order quantity is 200 pieces');
    } else {
        if (save_custom_order([
            'user_id' => current_user()['id'] ?? null,
            'company_name' => $_POST['company_name'] ?? '',
            'contact_person' => $_POST['contact_person'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'] ?? '',
            'quantity' => $qty,
            'fabric_type' => $_POST['fabric_type'] ?? '',
            'preferred_contact' => $_POST['preferred_contact'] ?? 'email',
            'reference_image' => $_POST['reference_image'] ?? '',
            'notes' => $_POST['notes'] ?? ''
        ])) {
            set_flash('success', 'Order request submitted. We will contact you soon.');
        } else {
            set_flash('danger', 'Error submitting order');
        }
    }
    redirect('order.php');
}

include __DIR__ . '/includes/header.php';
?>

<style>
    .portfolio-section {
        margin-bottom: 60px;
    }

    .portfolio-title {
        font-size: 28px;
        color: #2c3e50;
        margin-bottom: 30px;
        text-align: center;
        font-weight: 600;
    }

    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .portfolio-item {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .portfolio-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .portfolio-image-wrapper {
        position: relative;
        height: 280px;
        background: #f0f0f0;
        overflow: hidden;
    }

    .portfolio-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .portfolio-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .portfolio-item:hover .portfolio-overlay {
        opacity: 1;
    }

    .view-details-btn {
        background: #8b7355;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .view-details-btn:hover {
        background: #6d5a44;
    }

    .portfolio-info {
        padding: 15px;
        text-align: center;
    }

    .portfolio-label {
        color: #8b7355;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal.show {
        display: block;
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 30px;
        border-radius: 8px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { 
            transform: translateY(-50px);
            opacity: 0;
        }
        to { 
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .modal-header h2 {
        margin: 0;
        color: #2c3e50;
        font-size: 22px;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 28px;
        cursor: pointer;
        color: #999;
        transition: color 0.3s ease;
    }

    .close-btn:hover {
        color: #333;
    }

    .modal-body {
        max-height: 400px;
        overflow-y: auto;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-label {
        font-weight: 600;
        color: #2c3e50;
        min-width: 150px;
    }

    .detail-value {
        color: #666;
        text-align: right;
        flex: 1;
    }

    .no-samples {
        text-align: center;
        padding: 40px;
        color: #999;
        font-size: 16px;
    }
</style>

<!-- Portfolio Section -->
<div class="portfolio-section">
    <h2 class="portfolio-title">Our Portfolio - Previous Custom Orders</h2>
    
    <div class="portfolio-grid">
        <?php
        // Fetch portfolio samples from database
        try {
            $stmt = $pdo->query("SELECT * FROM portfolio_samples ORDER BY created_at DESC LIMIT 6");
            $samples = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $samples = [];
        }
        
        if (!empty($samples)) {
            foreach ($samples as $sample) {
                // Generate placeholder if no image
                $image = $sample['image_filename'] 
                    ? site_url($sample['image_filename'])
                    : 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="250" height="280"%3E%3Crect fill="%238b7355" width="250" height="280"/%3E%3Ctext x="50%" y="50%" text-anchor="middle" dy=".3em" fill="white" font-size="16" font-family="Arial"%3EPortfolio Sample%3C/text%3E%3C/svg%3E';
                ?>
                <div class="portfolio-item" onclick="openModal(<?php echo $sample['id']; ?>)">
                    <div class="portfolio-image-wrapper">
                        <img src="<?php echo $image; ?>" alt="Portfolio" class="portfolio-image">
                        <div class="portfolio-overlay">
                            <button class="view-details-btn">View Details</button>
                        </div>
                    </div>
                    <div class="portfolio-info">
                        <div class="portfolio-label"><?php echo h($sample['fabric_type']); ?></div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="no-samples">No portfolio samples available yet.</div>';
        }
        ?>
    </div>
</div>

<!-- Details Modal -->
<div id="detailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Order Details</h2>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Details will be loaded here -->
        </div>
    </div>
</div>

<script>
const sampleData = <?php 
// Generate JavaScript object from database samples
$dataArray = [];
foreach ($samples as $sample) {
    $dataArray[$sample['id']] = [
        'company' => $sample['company_name'],
        'fabric' => $sample['fabric_type'],
        'quantity' => (int)$sample['quantity'],
        'design' => $sample['design_description'],
        'colors' => $sample['colors'],
        'turnaround' => ((int)$sample['turnaround_days']) . ' days'
    ];
}
echo json_encode($dataArray);
?>;

function openModal(id) {
    const modal = document.getElementById('detailsModal');
    const data = sampleData[id];
    
    if (data) {
        const html = `
            <div class="detail-item">
                <span class="detail-label">Company/Client:</span>
                <span class="detail-value">${data.company}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Fabric Type:</span>
                <span class="detail-value">${data.fabric}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Quantity:</span>
                <span class="detail-value">${data.quantity} units</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Design:</span>
                <span class="detail-value">${data.design}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Colors:</span>
                <span class="detail-value">${data.colors}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Turnaround Time:</span>
                <span class="detail-value">${data.turnaround}</span>
            </div>
        `;
        document.getElementById('modalBody').innerHTML = html;
        modal.classList.add('show');
    }
}

function closeModal() {
    document.getElementById('detailsModal').classList.remove('show');
}

window.onclick = function(event) {
    const modal = document.getElementById('detailsModal');
    if (event.target === modal) {
        closeModal();
    }
}
</script>

<h1 class="section-title">Place a Custom Order</h1>
<p class="section-subtitle">Minimum 200 units | We handle design, sourcing, and production</p>

<section class="section">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
            <h3 style="font-size: 24px; color: #8b7355; margin-bottom: 10px;">200+</h3>
            <p>Minimum order units</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
            <h3 style="font-size: 24px; color: #8b7355; margin-bottom: 10px;">7 days</h3>
            <p>Sampling turnaround</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
            <h3 style="font-size: 24px; color: #8b7355; margin-bottom: 10px;">100%</h3>
            <p>Quality guaranteed</p>
        </div>
    </div>

    <form method="post">
        <div class="form-row">
            <div class="form-group">
                <label>Company Name (Optional)</label>
                <input type="text" name="company_name">
            </div>
            <div class="form-group">
                <label>Contact Person *</label>
                <input type="text" name="contact_person" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Quantity (minimum 200) *</label>
                <input type="number" name="quantity" min="200" required>
            </div>
            <div class="form-group">
                <label>Fabric Type</label>
                <input type="text" name="fabric_type" placeholder="Cotton, Polyester, etc.">
            </div>
        </div>

        <div class="form-group">
            <label>Preferred Contact Method</label>
            <select name="preferred_contact">
                <option value="email">Email</option>
                <option value="whatsapp">WhatsApp</option>
            </select>
        </div>

        <div class="form-group">
            <label>Project Notes</label>
            <textarea name="notes" placeholder="Describe your design, colors, special requirements..."></textarea>
        </div>

        <button type="submit" class="btn btn-full">Submit Order</button>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
