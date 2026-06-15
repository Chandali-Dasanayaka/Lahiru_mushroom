<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - Mushroom Farm Admin</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <link rel="stylesheet" href="css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="admin-container">
        <div class="admin-content">
            <header class="page-header">
                <h1><?php echo $page_title ?? 'Admin Panel'; ?></h1>
                <div class="header-actions">
                    <span class="welcome-text">Welcome, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                </div>
            </header>
            <main class="main-content">
                