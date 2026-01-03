<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$product_id = (int)($_GET['id'] ?? 0);

if (!$product_id) {
    set_flash('danger', 'Invalid product');
    redirect('admin/products.php');
}

// Get product details
global $pdo;
$product = fetch_product($product_id);

if (!$product) {
    set_flash('danger', 'Product not found');
    redirect('admin/products.php');
}

// Handle form submission (update product)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_product'])) {
        $name = $_POST['name'] ?? '';
        $desc = $_POST['description'] ?? '';
        $price = (float)($_POST['price'] ?? 0);
        $category = $_POST['category'] ?? '';
        $stock = (int)($_POST['stock'] ?? 0);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_trending = isset($_POST['is_trending']) ? 1 : 0;

        // Handle image upload
        $image = $product['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $new_image = upload_image('image', 'Products');
            if ($new_image) {
                $image = $new_image;
            }
        }

        if (update_product($product_id, $name, $desc, $price, $category, $image, $is_featured, $is_trending, $stock)) {
            set_flash('success', 'Product updated successfully!');
            redirect('admin/product-detail.php?id=' . $product_id);
        } else {
            set_flash('danger', 'Error updating product');
        }
    } elseif (isset($_POST['delete_product'])) {
        if (delete_product($product_id)) {
            set_flash('success', 'Product deleted');
            redirect('admin/products.php');
        } else {
            set_flash('danger', 'Error deleting product');
        }
    }
}

$pageTitle = 'Product Details';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Product Details</h1>

<section class="section" style="display: grid; grid-template-columns: 1fr 350px; gap: 40px; margin-top: 30px;">
    <!-- Left: Edit Form -->
    <div>
        <form method="post" enctype="multipart/form-data" style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <!-- Product Image -->
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 600; margin-bottom: 12px; color: #2c3e50;">Product Image</label>
                <?php if ($product['image']): ?>
                <div style="width: 100%; height: 250px; background: #f0f0f0; border-radius: 6px; margin-bottom: 15px; overflow: hidden;">
                    <img src="<?php echo image_url($product['image']); ?>" alt="<?php echo h($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                <small style="color: #666; display: block; margin-top: 5px;">Leave empty to keep current image</small>
            </div>

            <!-- Product Name -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Product Name *</label>
                <input type="text" name="name" value="<?php echo h($product['name']); ?>" placeholder="Product name" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
            </div>

            <!-- Category -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Category</label>
                <input type="text" name="category" value="<?php echo h($product['category']); ?>" placeholder="e.g., Men, Women, Baby" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
            </div>

            <!-- Description -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Description</label>
                <textarea name="description" placeholder="Product description" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box; min-height: 100px;"><?php echo h($product['description']); ?></textarea>
            </div>

            <!-- Price and Stock -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Price (৳) *</label>
                    <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Stock</label>
                    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" min="0" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>
            </div>

            <!-- Flags -->
            <div style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; transition: all 0.3s;">
                    <input type="checkbox" name="is_trending" value="1" <?php echo $product['is_trending'] ? 'checked' : ''; ?> style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px;">
                    <span style="color: #2c3e50; font-weight: 500;">Trending</span>
                </label>
            </div>

            <!-- Action Buttons -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <button type="submit" name="update_product" value="1" class="btn" style="padding: 12px; background: #27ae60; font-size: 16px;">Save Changes</button>
                <a href="products.php" class="btn" style="padding: 12px; text-align: center; text-decoration: none; font-size: 16px;">Back to Products</a>
            </div>
        </form>
    </div>

    <!-- Right: Summary -->
    <div>
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: sticky; top: 100px;">
            <h3 style="font-size: 18px; margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #8b7355; padding-bottom: 15px;">Product Info</h3>

            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <p style="margin: 10px 0; color: #666; font-size: 13px;">
                    <strong>ID:</strong> <span style="float: right; color: #2c3e50;">#<?php echo $product['id']; ?></span>
                </p>
                <p style="margin: 10px 0; color: #666; font-size: 13px;">
                    <strong>Current Price:</strong> <span style="float: right; color: #8b7355; font-weight: 600;">৳ <?php echo number_format($product['price'], 2); ?></span>
                </p>
                <p style="margin: 10px 0; color: #666; font-size: 13px;">
                    <strong>In Stock:</strong> <span style="float: right; color: #2c3e50; font-weight: 600;"><?php echo $product['stock']; ?> units</span>
                </p>
                <p style="margin: 10px 0; color: #666; font-size: 13px;">
                    <strong>Category:</strong> <span style="float: right; color: #2c3e50;"><?php echo h($product['category']); ?></span>
                </p>
            </div>

            <!-- Status Badges -->
            <div style="margin-bottom: 20px;">
                <?php if ($product['is_featured']): ?>
                <div style="background: #d4edda; border-left: 4px solid #28a745; padding: 10px; border-radius: 4px; margin-bottom: 10px; font-size: 12px; color: #155724;">
                    ⭐ <strong>Featured Product</strong>
                </div>
                <?php endif; ?>
                
                <?php if ($product['is_trending']): ?>
                <div style="background: #cfe2ff; border-left: 4px solid #0d6efd; padding: 10px; border-radius: 4px; margin-bottom: 10px; font-size: 12px; color: #084298;">
                    🔥 <strong>Trending Product</strong>
                </div>
                <?php endif; ?>
            </div>

            <!-- Danger Zone -->
            <div style="background: #ffe5e5; border-left: 4px solid #dc3545; padding: 15px; border-radius: 4px;">
                <p style="margin: 0 0 10px 0; color: #721c24; font-weight: 600; font-size: 13px;">Danger Zone</p>
                <form method="post" style="margin: 0;">
                    <button type="submit" name="delete_product" value="1" class="btn" style="width: 100%; padding: 10px; background: #dc3545; font-size: 13px;" onclick="return confirm('Delete this product? This cannot be undone.')">Delete Product</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
