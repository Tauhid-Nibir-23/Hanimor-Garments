<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        if (delete_product((int)$_POST['delete'])) {
            set_flash('success', 'Product deleted');
        }
        redirect('products.php');
    }

    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $category = $_POST['category'] ?? '';
    $stock = (int)($_POST['stock'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_trending = isset($_POST['is_trending']) ? 1 : 0;

    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = upload_image('image', 'Products');
    }

    if ($_POST['product_id'] ?? 0) {
        $id = (int)$_POST['product_id'];
        $product = fetch_product($id);
        $image = $image ?: $product['image'];
        if (update_product($id, $name, $desc, $price, $category, $image, $is_featured, $is_trending, $stock)) {
            set_flash('success', 'Product updated');
        }
    } else {
        if ($image && create_product($name, $desc, $price, $category, $image, $stock)) {
            set_flash('success', 'Product created');
        } else {
            set_flash('danger', 'Error creating product');
        }
    }

    redirect('products.php');
}

$products = fetch_products();
$pageTitle = 'Manage Products';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="section-title">Manage Products</h1>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">Add New Product</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" placeholder="Men, Women, Baby, etc.">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Price *</label>
                <input type="number" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_trending"> Trending
                </label>
            </div>
        </div>

        <button type="submit" class="btn">Create Product</button>
    </form>
</section>

<section class="section">
    <h2 class="section-title" style="font-size: 20px;">All Products (<?php echo count($products); ?>)</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Trending</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><a href="product-detail.php?id=<?php echo $p['id']; ?>" style="color: #8b7355; text-decoration: none; font-weight: 500;"><?php echo h($p['name']); ?></a></td>
                <td><?php echo h($p['category']); ?></td>
                <td>৳ <?php echo number_format($p['price'], 2); ?></td>
                <td><?php echo $p['stock']; ?></td>
                <td><?php echo $p['is_trending'] ? '🔥' : ''; ?></td>
                <td>
                    <a href="product-detail.php?id=<?php echo $p['id']; ?>" class="btn" style="padding: 6px 15px; font-size: 13px; display: inline-block; text-decoration: none;">Edit</a>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="delete" value="<?php echo $p['id']; ?>">
                        <button type="submit" class="btn" style="padding: 6px 15px; font-size: 13px; background: #e74c3c; margin-left: 5px;" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
