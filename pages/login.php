<?php
$page_title = "Login";
$page_description = "Login to your RecipeShare account to access all features";
require_once '../config/db.php';
include '../includes/header.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error_message = 'Please fill in all fields.';
    } else {
        // Check if user exists
        $user_query = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $user_query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            // Redirect to intended page or home
            $redirect = $_GET['redirect'] ?? '/recipe-platform/index.php';
            header("Location: $redirect");
            exit();
        } else {
            $error_message = 'Invalid email or password.';
        }
    }
}
?>

<div class="container">
    <div class="form-container">
        <h1>Welcome Back!</h1>
        <p>Sign in to your RecipeShare account</p>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" 
                       placeholder="Enter your email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-input" 
                       placeholder="Enter your password" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Sign In
                </button>
            </div>
        </form>
        
        <div class="form-footer">
            <p>Don't have an account? <a href="register.php">Sign up here</a></p>
            <p><a href="#" onclick="alert('Password reset feature coming soon!')">Forgot your password?</a></p>
        </div>
    </div>
</div>

<!-- Authentication Page Specific Styles -->
<link rel="stylesheet" href="../styles/auth.css">

<?php include '../includes/footer.php'; ?>
