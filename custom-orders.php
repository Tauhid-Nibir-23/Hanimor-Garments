<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Custom Orders';
include __DIR__ . '/includes/header.php';
?>

<style>
    .custom-section {
        background: #f8f9fa;
        padding: 60px 20px;
    }

    .custom-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .custom-title {
        font-size: 32px;
        color: #2c3e50;
        margin-bottom: 10px;
        text-align: center;
    }

    .custom-subtitle {
        color: #e74c3c;
        text-align: center;
        margin-bottom: 40px;
        font-size: 14px;
    }

    .features {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 60px;
    }

    .feature-card {
        background: white;
        padding: 25px 15px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        min-width: 0;
    }

    .feature-number {
        font-size: 28px;
        color: #8b7355;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .feature-label {
        color: #2c3e50;
        font-size: 14px;
        font-weight: 500;
    }

    /* Gallery Section */
    .gallery-section {
        margin-bottom: 60px;
    }

    .gallery-title {
        font-size: 24px;
        color: #2c3e50;
        margin-bottom: 30px;
        text-align: center;
        font-weight: 600;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 60px;
    }

    .gallery-item {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }

    .gallery-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
    }

    .gallery-name {
        padding: 15px;
        text-align: center;
        color: #2c3e50;
        font-weight: 500;
        font-size: 14px;
    }

    /* Form Section */
    .form-section {
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .form-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group.required label::after {
        content: " *";
        color: #e74c3c;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #8b7355;
        box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
    }

    .form-full {
        grid-column: 1 / -1;
    }

    .submit-btn {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        padding: 14px 40px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(44, 62, 80, 0.3);
    }

    .success-message {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }

    .error-message {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="custom-section">
    <div class="custom-container">
        <!-- Header -->
        <h1 class="custom-title">PLACE A CUSTOM ORDER</h1>
        <p class="custom-subtitle">Minimum 200 units | We handle design, sourcing, and production</p>

        <!-- Features -->
        <div class="features">
            <div class="feature-card">
                <div class="feature-number">200+</div>
                <div class="feature-label">Minimum order units</div>
            </div>
            <div class="feature-card">
                <div class="feature-number">7 days</div>
                <div class="feature-label">Sampling turnaround</div>
            </div>
            <div class="feature-card">
                <div class="feature-number">100%</div>
                <div class="feature-label">Quality guaranteed</div>
            </div>
        </div>

        <!-- Gallery Section -->
        <div class="gallery-section">
            <h2 class="gallery-title">Portfolio - Previous Orders</h2>
            <div class="gallery-grid">
                <?php
                // Check if images/custom-samples directory exists and get images
                $sampleDir = __DIR__ . '/images/custom-samples';
                $samples = [];
                
                if (is_dir($sampleDir)) {
                    $files = scandir($sampleDir);
                    foreach ($files as $file) {
                        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
                            $samples[] = $file;
                        }
                    }
                }
                
                if (!empty($samples)) {
                    foreach ($samples as $sample) {
                        $name = pathinfo($sample, PATHINFO_FILENAME);
                        ?>
                        <div class="gallery-item">
                            <img src="<?php echo site_url('images/custom-samples/' . $sample); ?>" alt="<?php echo h($name); ?>" class="gallery-image">
                            <div class="gallery-name"><?php echo h($name); ?></div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p style="grid-column: 1 / -1; text-align: center; color: #666;">No sample images available yet.</p>';
                }
                ?>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $company_name = $_POST['company_name'] ?? '';
                $contact_person = $_POST['contact_person'] ?? '';
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                $quantity = $_POST['quantity'] ?? '';
                $fabric_type = $_POST['fabric_type'] ?? '';
                $contact_method = $_POST['contact_method'] ?? 'email';
                $project_notes = $_POST['project_notes'] ?? '';

                // Basic validation
                $errors = [];
                if (empty($contact_person)) $errors[] = 'Contact Person is required';
                if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid Email is required';
                if (empty($quantity) || $quantity < 200) $errors[] = 'Quantity must be at least 200 units';

                if (empty($errors)) {
                    // Save to database
                    try {
                        $stmt = $pdo->prepare("INSERT INTO custom_orders (company_name, contact_person, email, phone, quantity, fabric_type, contact_method, project_notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                        $stmt->execute([$company_name, $contact_person, $email, $phone, $quantity, $fabric_type, $contact_method, $project_notes]);
                        echo '<div class="success-message">✓ Your custom order request has been submitted! We\'ll contact you soon at ' . h($email) . '.</div>';
                    } catch (Exception $e) {
                        echo '<div class="error-message">Error submitting order. Please try again.</div>';
                    }
                } else {
                    foreach ($errors as $error) {
                        echo '<div class="error-message">✗ ' . h($error) . '</div>';
                    }
                }
            }
            ?>

            <form method="POST" class="form-container">
                <div class="form-group">
                    <label>Company Name (Optional)</label>
                    <input type="text" name="company_name" placeholder="Your company name">
                </div>

                <div class="form-group required">
                    <label>Contact Person</label>
                    <input type="text" name="contact_person" placeholder="Full name" required>
                </div>

                <div class="form-group required">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="your@email.com" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" placeholder="+880 1XXX XXXXXX">
                </div>

                <div class="form-group required">
                    <label>Quantity (minimum 200)</label>
                    <input type="number" name="quantity" placeholder="Enter quantity" min="200" required>
                </div>

                <div class="form-group">
                    <label>Fabric Type</label>
                    <input type="text" name="fabric_type" placeholder="Cotton, Polyester, etc.">
                </div>

                <div class="form-group full">
                    <label>Preferred Contact Method</label>
                    <select name="contact_method">
                        <option value="email">Email</option>
                        <option value="phone">Phone</option>
                        <option value="whatsapp">WhatsApp</option>
                    </select>
                </div>

                <div class="form-group form-full">
                    <label>Project Notes</label>
                    <textarea name="project_notes" placeholder="Describe your design, colors, special requirements..."></textarea>
                </div>

                <div class="form-full">
                    <button type="submit" class="submit-btn">Submit Order Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
