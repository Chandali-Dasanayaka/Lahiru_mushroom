<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Get statistics - only for existing tables
$product_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Check if tables exist before querying
$testimonial_count = 0;
$message_count = 0;
$user_count = 0;

try {
    $testimonial_count = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
} catch (PDOException $e) {
    $testimonial_count = 0;
}

try {
    $message_count = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
} catch (PDOException $e) {
    $message_count = 0;
}

try {
    $user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (PDOException $e) {
    $user_count = 0;
}

// Get recent products with proper columns
$recent_products = $pdo->query("SELECT id, name, category, price, created_at FROM products ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Get recent testimonials if table exists
$recent_testimonials = [];
try {
    $recent_testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_testimonials = [];
}

// Get recent users if table exists
$recent_users = [];
try {
    $recent_users = $pdo->query("SELECT id, name, email, status, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_users = [];
}

$page_title = "Dashboard";
include 'includes/header.php';
?>

<h1 style="color: #2c3e50; font-size: 1.8rem; margin-bottom: 30px;">Dashboard</h1>

<div class="dashboard-container">
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card products">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $product_count; ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        
        <div class="stat-card users">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $user_count; ?></h3>
                <p>Total Users</p>
            </div>
        </div>
        
        <div class="stat-card messages">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $message_count; ?></h3>
                <p>Total Messages</p>
            </div>
        </div>
        
        <div class="stat-card testimonials">
            <div class="stat-icon">
                <i class="fas fa-comments"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $testimonial_count; ?></h3>
                <p>Testimonials</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="dashboard-content">
        <div class="content-row">
            <!-- Recent Products -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Products</h2>
                    <a href="manage_products.php" class="view-all-btn">View All</a>
                </div>
                <div class="table-container">
                    <?php if (!empty($recent_products)): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Date Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><span class="category-badge <?php echo $product['category']; ?>"><?php echo ucfirst($product['category']); ?></span></td>
                                    <td class="price-cell">$<?php echo number_format($product['price'], 2); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                            <p>No products found. <a href="manage_products.php">Add your first product</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Users</h2>
                    <a href="manage_users.php" class="view-all-btn">View All</a>
                </div>
                <div class="table-container">
                    <?php if (!empty($recent_users)): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><span class="status-badge <?php echo $user['status']; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            <i class="fas fa-users fa-2x text-muted mb-2"></i>
                            <p>No users found. Users will appear here when they register.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Second Row -->
        <div class="content-row">
            <!-- Recent Messages -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Messages</h2>
                    <a href="manage_messages.php" class="view-all-btn">View All</a>
                </div>
                <div class="messages-list">
                    <?php 
                    // Get recent messages
                    $recent_messages = [];
                    try {
                        $recent_messages = $pdo->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
                    } catch (PDOException $e) {
                        $recent_messages = [];
                    }
                    ?>
                    <?php if (!empty($recent_messages)): ?>
                        <?php foreach ($recent_messages as $msg): ?>
                        <div class="message-item">
                            <div class="message-header">
                                <strong><?php echo htmlspecialchars($msg['name'] ?? 'Anonymous'); ?></strong>
                                <small class="text-muted"><?php echo htmlspecialchars($msg['email'] ?? ''); ?></small>
                            </div>
                            <p class="message-subject"><?php echo htmlspecialchars($msg['subject'] ?? 'No Subject'); ?></p>
                            <p class="message-preview"><?php echo htmlspecialchars(substr($msg['message'] ?? '', 0, 80)) . '...'; ?></p>
                            <small class="message-date"><?php echo isset($msg['created_at']) ? date('M d, Y', strtotime($msg['created_at'])) : 'N/A'; ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-data">
                            <i class="fas fa-envelope fa-2x text-muted mb-2"></i>
                            <p>No messages yet. Customer messages will appear here.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Testimonials -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Testimonials</h2>
                    <a href="manage_testimonials.php" class="view-all-btn">View All</a>
                </div>
                <div class="testimonials-list">
                    <?php if (!empty($recent_testimonials)): ?>
                        <?php foreach ($recent_testimonials as $testimonial): ?>
                        <div class="testimonial-item">
                            <div class="testimonial-header">
                                <strong><?php echo htmlspecialchars($testimonial['customer_name'] ?? 'Anonymous'); ?></strong>
                                <div class="rating">
                                    <?php 
                                    $rating = $testimonial['rating'] ?? 5;
                                    for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $rating ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p><?php echo htmlspecialchars(substr($testimonial['message'] ?? '', 0, 100)) . '...'; ?></p>
                            <small><?php echo isset($testimonial['created_at']) ? date('M d, Y', strtotime($testimonial['created_at'])) : 'N/A'; ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-data">
                            <i class="fas fa-comments fa-2x text-muted mb-2"></i>
                            <p>No testimonials yet. <a href="manage_testimonials.php">Add your first testimonial</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>