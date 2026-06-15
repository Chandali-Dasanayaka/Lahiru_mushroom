<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Handle product operations
$message = '';
$error = '';

// Add new product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    
    // Handle image upload - Fix the path
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/products/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $image;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Image uploaded successfully
        } else {
            $error = "Error uploading image.";
        }
    }
    
    if (!$error) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, category, description, price, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $category, $description, $price, $image]);
            $message = "Product added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding product: " . $e->getMessage();
        }
    }
}

// Update product
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    
    // Get current product data
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $current_product = $stmt->fetch(PDO::FETCH_ASSOC);
    $image = $current_product['image'];
    
    // Handle image upload - Fix the path
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/products/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Delete old image
        if ($image && file_exists($target_dir . $image)) {
            unlink($target_dir . $image);
        }
        
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $image;
        
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $error = "Error uploading image.";
        }
    }
    
    if (!$error) {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, description = ?, price = ?, image = ? WHERE id = ?");
            $stmt->execute([$name, $category, $description, $price, $image, $id]);
            $message = "Product updated successfully!";
        } catch (PDOException $e) {
            $error = "Error updating product: " . $e->getMessage();
        }
    }
}

// Delete product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        // Get image filename before deleting
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Delete the product
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        // Delete the image file - Fix the path
        if ($product['image'] && file_exists("../assets/images/products/" . $product['image'])) {
            unlink("../assets/images/products/" . $product['image']);
        }
        
        $message = "Product deleted successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting product: " . $e->getMessage();
    }
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_product = $stmt->fetch(PDO::FETCH_ASSOC);
}

$page_title = "Manage Products";
include 'includes/header.php';
?>

<h1 style="color: #2c3e50; font-size: 1.8rem; margin-bottom: 30px;">Manage Products</h1>

<div class="products-section">
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add/Edit Product Form -->
    <div class="form-section">
        <h2><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h2>
        <form method="POST" enctype="multipart/form-data" class="product-form">
            <?php if ($edit_product): ?>
                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
            <?php endif; ?>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Product Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="fresh" <?php echo ($edit_product['category'] ?? '') == 'fresh' ? 'selected' : ''; ?>>Fresh</option>
                        <option value="dried" <?php echo ($edit_product['category'] ?? '') == 'dried' ? 'selected' : ''; ?>>Dried</option>
                        <option value="kits" <?php echo ($edit_product['category'] ?? '') == 'kits' ? 'selected' : ''; ?>>Kits</option>
                        <option value="seeds" <?php echo ($edit_product['category'] ?? '') == 'seeds' ? 'selected' : ''; ?>>Seeds</option>
                        <option value="consulting" <?php echo ($edit_product['category'] ?? '') == 'consulting' ? 'selected' : ''; ?>>Consulting</option>
                        <option value="training" <?php echo ($edit_product['category'] ?? '') == 'training' ? 'selected' : ''; ?>>Training</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($edit_product['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price ($):</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image:</label>
                    <input type="file" id="image" name="image" accept="image/*" <?php echo !$edit_product ? 'required' : ''; ?>>
                    <?php if ($edit_product && $edit_product['image']): ?>
                        <div class="current-image">
                            <img src="../assets/images/products/<?php echo $edit_product['image']; ?>" alt="Current Image" style="max-width: 100px; margin-top: 10px;">
                            <p><small>Current image (leave empty to keep current image)</small></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="<?php echo $edit_product ? 'update_product' : 'add_product'; ?>" class="btn btn-primary">
                    <?php echo $edit_product ? 'Update Product' : 'Add Product'; ?>
                </button>
                <?php if ($edit_product): ?>
                    <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="table-section">
        <h2>All Products (<?php echo count($products); ?> items)</h2>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                            <?php if ($product['image']): ?>
                                <img src="../assets/images/products/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumb" onerror="this.src='../assets/images/placeholder.jpg';">
                            <?php else: ?>
                                <span class="no-image">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><span class="category-badge <?php echo $product['category']; ?>"><?php echo ucfirst($product['category']); ?></span></td>
                        <td class="description-cell"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></td>
                        <td class="price-cell">$<?php echo number_format($product['price'], 2); ?></td>
                        <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                        <td class="actions">
                            <a href="manage_products.php?edit=<?php echo $product['id']; ?>" class="btn-small btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="manage_products.php?delete=<?php echo $product['id']; ?>" class="btn-small btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>