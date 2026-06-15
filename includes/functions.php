<?php
require_once 'config/database.php';

function getAllProducts() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getTestimonials() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 10");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Return some sample testimonials if table doesn't exist
        return [
            [
                'name' => 'Sarah Johnson',
                'position' => 'Restaurant Owner',
                'message' => 'The quality of mushrooms from Lahiru Food Products is exceptional. Fresh, organic, and always delivered on time.',
                'rating' => 5
            ],
            [
                'name' => 'Michael Chen',
                'position' => 'Home Cook',
                'message' => 'I love the variety and freshness. The growing kits are perfect for my family.',
                'rating' => 5
            ],
            [
                'name' => 'Priya Patel',
                'position' => 'Nutritionist',
                'message' => 'Excellent quality organic mushrooms. I recommend them to all my clients.',
                'rating' => 5
            ]
        ];
    }
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function saveContactMessage($name, $email, $subject, $message) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([$name, $email, $subject, $message]);
    } catch (PDOException $e) {
        return false;
    }
}
?>