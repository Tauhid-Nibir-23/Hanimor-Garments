<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_admin()) {
    redirect('../index.php');
}

// Handle file upload - more robust approach
function handle_portfolio_upload() {
    // Image upload is optional
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    
    // Return empty if there's an error (don't throw)
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        return '';
    }
    
    try {
        $file = $_FILES['image'];
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            return '';
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            return '';
        }
        
        $portfolioDir = __DIR__ . '/../images/portfolio';
        
        // Ensure directory exists with proper permissions
        if (!is_dir($portfolioDir)) {
            @mkdir($portfolioDir, 0777, true);
        }
        
        if (!is_writable($portfolioDir)) {
            @chmod($portfolioDir, 0777);
        }
        
        $filename = 'portfolio_' . time() . '_' . md5($file['name']) . '.' . $ext;
        $filepath = $portfolioDir . '/' . $filename;
        
        if (@move_uploaded_file($file['tmp_name'], $filepath)) {
            return 'images/portfolio/' . $filename;
        }
    } catch (Exception $e) {
        // Silently fail
    }
    
    return '';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        if ($action === 'add') {
            // File upload is optional - won't throw error if it fails
            $image_filename = handle_portfolio_upload();
            
            $stmt = $pdo->prepare("
                INSERT INTO portfolio_samples 
                (company_name, fabric_type, quantity, design_description, colors, turnaround_days, image_filename)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $result = $stmt->execute([
                $_POST['company_name'] ?? '',
                $_POST['fabric_type'] ?? '',
                (int)($_POST['quantity'] ?? 0),
                $_POST['design_description'] ?? '',
                $_POST['colors'] ?? '',
                (int)($_POST['turnaround_days'] ?? 0),
                $image_filename
            ]);
            
            if ($result) {
                set_flash('success', 'Portfolio sample added successfully!');
            } else {
                set_flash('danger', 'Error: Could not save sample');
            }
        } elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $image_filename = $_POST['existing_image'] ?? '';
            
            // Handle new file upload if provided
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $new_image = handle_portfolio_upload();
                if (!empty($new_image)) {
                    $image_filename = $new_image;
                }
            }
            
            $stmt = $pdo->prepare("
                UPDATE portfolio_samples 
                SET company_name = ?, fabric_type = ?, quantity = ?, design_description = ?, 
                    colors = ?, turnaround_days = ?, image_filename = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $result = $stmt->execute([
                $_POST['company_name'] ?? '',
                $_POST['fabric_type'] ?? '',
                (int)($_POST['quantity'] ?? 0),
                $_POST['design_description'] ?? '',
                $_POST['colors'] ?? '',
                (int)($_POST['turnaround_days'] ?? 0),
                $image_filename,
                $id
            ]);
            
            if ($result) {
                set_flash('success', 'Portfolio sample updated successfully!');
            } else {
                set_flash('danger', 'Error: Could not update sample');
            }
        } elseif ($action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM portfolio_samples WHERE id = ?");
            $result = $stmt->execute([(int)$_POST['id']]);
            
            if ($result) {
                set_flash('success', 'Portfolio sample deleted successfully!');
            } else {
                set_flash('danger', 'Error: Could not delete sample');
            }
        }
    } catch (Exception $e) {
        set_flash('danger', 'Error: ' . $e->getMessage());
    }
    
    // Use relative path for admin pages
    header('Location: portfolio-samples.php');
    exit();
}

// Fetch all portfolio samples
$samples = [];
$tableExists = true;
$portfolioDir = __DIR__ . '/../images/portfolio';
$dirWritable = true;

// Check if directory is writable
if (!is_dir($portfolioDir)) {
    mkdir($portfolioDir, 0777, true);
}
if (!is_writable($portfolioDir)) {
    chmod($portfolioDir, 0777);
    $dirWritable = is_writable($portfolioDir);
}

try {
    $stmt = $pdo->query("SELECT * FROM portfolio_samples ORDER BY created_at DESC");
    $samples = $stmt->fetchAll();
} catch (Exception $e) {
    $tableExists = false;
}

$pageTitle = 'Manage Portfolio Samples';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Portfolio Samples Management</h1>

<?php 
// Show flash messages if any
$flash = get_flash();
if ($flash): 
?>
<section class="section" style="background: <?php echo $flash['type'] === 'success' ? '#d4edda' : '#f8d7da'; ?>; border: 1px solid <?php echo $flash['type'] === 'success' ? '#c3e6cb' : '#f5c6cb'; ?>; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
    <p style="color: <?php echo $flash['type'] === 'success' ? '#155724' : '#721c24'; ?>; margin: 0;">
        <?php echo h($flash['message']); ?>
    </p>
</section>
<?php endif; ?>

<?php if (!$tableExists): ?>
<section class="section" style="background: #fff3cd; border: 1px solid #ffc107; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <h3 style="color: #856404; margin-top: 0;">⚠️ Database Setup Required</h3>
    <p style="color: #856404; margin-bottom: 10px;">The portfolio_samples table hasn't been created yet.</p>
    <p style="color: #856404; margin-bottom: 15px;"><strong>To fix this:</strong></p>
    <ol style="color: #856404;">
        <li>Open phpMyAdmin</li>
        <li>Select your <strong>hanimor_db</strong> database</li>
        <li>Go to SQL tab and run this query:</li>
    </ol>
    <pre style="background: white; padding: 15px; border-radius: 4px; overflow-x: auto; border: 1px solid #ddd;">CREATE TABLE portfolio_samples (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(150) NOT NULL,
    fabric_type VARCHAR(120) NOT NULL,
    quantity INT NOT NULL,
    design_description TEXT,
    colors VARCHAR(255),
    turnaround_days INT,
    image_filename VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL
) ENGINE=InnoDB;</pre>
    <p style="color: #856404; margin-top: 15px;">After running the query, refresh this page.</p>
</section>
<?php endif; ?>

<section class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Manage Portfolio Samples</h2>
        <button onclick="showAddForm()" class="btn" <?php echo !$tableExists ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''; ?>>+ Add New Sample</button>
    </div>

    <!-- Add/Edit Form Modal -->
    <div id="formModal" style="display: none; margin-bottom: 30px; background: #f9f9f9; padding: 20px; border-radius: 8px;">
        <h3 id="formTitle">Add New Portfolio Sample</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="action" value="add">
            <input type="hidden" name="id" id="sampleId">
            <input type="hidden" name="existing_image" id="existing_image">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Company/Client Name</label>
                    <input type="text" name="company_name" id="company_name" placeholder="e.g., Shorkar LTD">
                </div>
                <div class="form-group">
                    <label>Fabric Type</label>
                    <input type="text" name="fabric_type" id="fabric_type" placeholder="e.g., Cotton, Polyester, CVC">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" id="quantity" min="1" placeholder="e.g., 250">
                </div>
                <div class="form-group">
                    <label>Turnaround Days</label>
                    <input type="number" name="turnaround_days" id="turnaround_days" min="1" placeholder="e.g., 7">
                </div>
            </div>

            <div class="form-group">
                <label>Colors/Variations</label>
                <input type="text" name="colors" id="colors" placeholder="e.g., Black, Navy, Red">
            </div>

            <div class="form-group">
                <label>Design Description</label>
                <textarea name="design_description" id="design_description" placeholder="Describe the design, printing method, special features..."></textarea>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Portfolio Image (optional)</label>
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="updateImagePreview(this)">
                <small style="color: #999;">Supported formats: JPG, PNG, GIF, WebP (max 5MB) - Leave empty to add without image</small>
                <div id="imagePreview" style="margin-top: 10px;"></div>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Save Sample</button>
                <button type="button" onclick="hideForm()" class="btn" style="background: #999;">Cancel</button>
            </div>
        </form>
    </div>

    <!-- Samples Table -->
    <?php if (!empty($samples)): ?>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>ID</th>
                <th>Company</th>
                <th>Fabric Type</th>
                <th>Quantity</th>
                <th>Colors</th>
                <th>Turnaround (days)</th>
                <th>Design</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($samples as $sample): ?>
            <tr>
                <td style="text-align: center;">
                    <?php if ($sample['image_filename']): ?>
                        <img src="<?php echo site_url($sample['image_filename']); ?>" alt="Portfolio" style="max-width: 60px; max-height: 60px; border-radius: 4px; object-fit: cover;">
                    <?php else: ?>
                        <span style="color: #999;">No image</span>
                    <?php endif; ?>
                </td>
                <td>#<?php echo $sample['id']; ?></td>
                <td><?php echo h($sample['company_name']); ?></td>
                <td><?php echo h($sample['fabric_type']); ?></td>
                <td><?php echo $sample['quantity']; ?> units</td>
                <td><?php echo h($sample['colors']); ?></td>
                <td><?php echo $sample['turnaround_days']; ?></td>
                <td><?php echo strlen($sample['design_description']) > 50 ? substr(h($sample['design_description']), 0, 50) . '...' : h($sample['design_description']); ?></td>
                <td>
                    <button onclick="showEditForm(<?php echo htmlspecialchars(json_encode($sample)); ?>)" class="btn" style="padding: 8px 12px; font-size: 12px;">Edit</button>
                    <form method="post" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this sample?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $sample['id']; ?>">
                        <button type="submit" class="btn" style="padding: 8px 12px; font-size: 12px; background: #e74c3c;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="text-align: center; padding: 20px; color: #999;">No portfolio samples yet. Create your first one!</p>
    <?php endif; ?>
</section>

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    table th {
        background: #f5f5f5;
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #2c3e50;
        border-bottom: 2px solid #ddd;
    }

    table td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    table tbody tr:hover {
        background: #f9f9f9;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        font-family: inherit;
    }

    .form-group input[type="file"] {
        padding: 8px;
        cursor: pointer;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #8b7355;
        box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
    }

    .btn {
        background: #8b7355;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background: #6d5a44;
    }
</style>

<script>
const SITE_URL = '<?php echo SITE_URL; ?>';

function showAddForm() {
    document.getElementById('formModal').style.display = 'block';
    document.getElementById('formTitle').textContent = 'Add New Portfolio Sample';
    document.getElementById('action').value = 'add';
    document.getElementById('sampleId').value = '';
    document.getElementById('company_name').value = '';
    document.getElementById('fabric_type').value = '';
    document.getElementById('quantity').value = '';
    document.getElementById('turnaround_days').value = '';
    document.getElementById('colors').value = '';
    document.getElementById('design_description').value = '';
    document.getElementById('image').value = '';
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('existing_image').value = '';
}

function showEditForm(sample) {
    document.getElementById('formModal').style.display = 'block';
    document.getElementById('formTitle').textContent = 'Edit Portfolio Sample';
    document.getElementById('action').value = 'edit';
    document.getElementById('sampleId').value = sample.id;
    document.getElementById('company_name').value = sample.company_name;
    document.getElementById('fabric_type').value = sample.fabric_type;
    document.getElementById('quantity').value = sample.quantity;
    document.getElementById('turnaround_days').value = sample.turnaround_days;
    document.getElementById('colors').value = sample.colors;
    document.getElementById('design_description').value = sample.design_description;
    document.getElementById('image').value = '';
    document.getElementById('existing_image').value = sample.image_filename;
    
    // Show current image preview
    if (sample.image_filename && sample.image_filename.length > 0) {
        const previewDiv = document.getElementById('imagePreview');
        const imageUrl = SITE_URL + sample.image_filename;
        previewDiv.innerHTML = '<p style="font-size: 12px; color: #666; margin-bottom: 10px;">Current image:</p>' +
            '<img src="' + imageUrl + '" style="max-width: 150px; max-height: 150px; border-radius: 4px; border: 1px solid #ddd;">';
    } else {
        document.getElementById('imagePreview').innerHTML = '<p style="font-size: 12px; color: #999;">No image uploaded</p>';
    }
}

function hideForm() {
    document.getElementById('formModal').style.display = 'none';
}

function updateImagePreview(input) {
    const previewDiv = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Check file size (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB');
            input.value = '';
            previewDiv.innerHTML = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewDiv.innerHTML = '<img src="' + e.target.result + '" style="max-width: 150px; max-height: 150px; border-radius: 4px; border: 1px solid #ddd;">';
        };
        reader.readAsDataURL(file);
    } else {
        previewDiv.innerHTML = '';
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
