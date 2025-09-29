<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Get current user info if logged in
$current_user = null;
if (isset($_SESSION['user_id'])) {
    $user_query = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $user_query);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $current_user = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>RecipeShare</title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Share and discover amazing recipes from around the world'; ?>">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/main.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <a href="index.php" class="logo">🍳 RecipeShare</a>
            
            <nav class="nav-menu">
                <a href="index.php">Home</a>
                <a href="pages/recipes.php">Recipes</a>
                <a href="pages/live_sessions.php">Live Sessions</a>
                <a href="pages/social.php">Community</a>
                <?php if ($current_user): ?>
                    <a href="pages/profile.php">Profile</a>
                    <?php if ($current_user['is_admin']): ?>
                        <a href="pages/admin_panel.php">Admin</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
            
            <div class="auth-buttons">
                <?php if ($current_user): ?>
                    <span class="user-greeting">Welcome, <?php echo htmlspecialchars($current_user['full_name']); ?>!</span>
                    <a href="actions/logout.php" class="btn btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="pages/login.php" class="btn btn-secondary">Login</a>
                    <a href="pages/register.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
            
            <button class="mobile-menu-btn" style="display: none;">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <main class="main-content">

