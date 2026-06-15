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

// Delete message
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Message deleted successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting message: " . $e->getMessage();
    }
}

// Get all messages
$messages = [];
try {
    $messages = $pdo->query("SELECT * FROM contacts ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching messages: " . $e->getMessage();
}

$page_title = "Manage Messages";
include 'includes/header.php';
?>

<h1 style="color: #2c3e50; font-size: 1.8rem; margin-bottom: 30px;">Customer Messages</h1>

<div class="messages-section">
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="table-section">
        <h2>Customer Messages</h2>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td><?php echo $msg['id']; ?></td>
                            <td><?php echo htmlspecialchars($msg['name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($msg['email'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($msg['subject'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars(substr($msg['message'] ?? '', 0, 100)) . '...'; ?></td>
                            <td><?php echo isset($msg['created_at']) ? date('M d, Y', strtotime($msg['created_at'])) : 'N/A'; ?></td>
                            <td class="actions">
                                <a href="manage_messages.php?delete=<?php echo $msg['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this message?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">No messages found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
