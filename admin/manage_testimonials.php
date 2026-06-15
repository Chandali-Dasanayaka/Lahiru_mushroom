<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$error = '';

// Add new testimonial
if (isset($_POST['add_testimonial'])) {
    $customer_name = $_POST['customer_name'];
    $message_text = $_POST['message'];
    $rating = $_POST['rating'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO testimonials (customer_name, message, rating) VALUES (?, ?, ?)");
        $stmt->execute([$customer_name, $message_text, $rating]);
        $message = "Testimonial added successfully!";
    } catch (PDOException $e) {
        $error = "Error adding testimonial: " . $e->getMessage();
    }
}

// Delete testimonial
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Testimonial deleted successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting testimonial: " . $e->getMessage();
    }
}

// Get all testimonials
$testimonials = [];
try {
    $testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching testimonials: " . $e->getMessage();
}

$page_title = "Manage Testimonials";
include 'includes/header.php';
?>

<h1 style="color: #2c3e50; font-size: 1.8rem; margin-bottom: 30px;">Manage Testimonials</h1>

<div class="testimonials-section">
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add Testimonial Form -->
    <div class="form-section">
        <h2>Add New Testimonial</h2>
        <form method="POST" class="testimonial-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="customer_name">Customer Name:</label>
                    <input type="text" id="customer_name" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label for="rating">Rating:</label>
                    <select id="rating" name="rating" required>
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="1">1 Star</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="message">Testimonial Message:</label>
                <textarea id="message" name="message" required></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="add_testimonial" class="btn btn-primary">Add Testimonial</button>
            </div>
        </form>
    </div>

    <!-- Testimonials Table -->
    <div class="table-section">
        <h2>All Testimonials</h2>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Rating</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($testimonials)): ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                        <tr>
                            <td><?php echo $testimonial['id']; ?></td>
                            <td><?php echo htmlspecialchars($testimonial['customer_name'] ?? 'N/A'); ?></td>
                            <td>
                                <div class="rating">
                                    <?php 
                                    $rating = $testimonial['rating'] ?? 5;
                                    for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $rating ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars(substr($testimonial['message'] ?? '', 0, 100)) . '...'; ?></td>
                            <td><?php echo isset($testimonial['created_at']) ? date('M d, Y', strtotime($testimonial['created_at'])) : 'N/A'; ?></td>
                            <td class="actions">
                                <a href="manage_testimonials.php?delete=<?php echo $testimonial['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this testimonial?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">No testimonials found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
