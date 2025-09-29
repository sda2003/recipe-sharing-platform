<?php
$page_title = "Profile";
$page_description = "User profile and recipe management";
require_once '../config/db.php';
include '../includes/header.php';

// Check if user is logged in
if (!$current_user) {
    header("Location: login.php");
    exit();
}

// Get user's recipes
$user_recipes_query = "SELECT r.*, c.name as category_name 
                       FROM recipes r 
                       LEFT JOIN categories c ON r.category_id = c.id 
                       WHERE r.user_id = ? 
                       ORDER BY r.created_at DESC";
$stmt = mysqli_prepare($conn, $user_recipes_query);
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$user_recipes_result = mysqli_stmt_get_result($stmt);

// Get user's liked recipes
$liked_recipes_query = "SELECT r.*, u.full_name, u.username, c.name as category_name 
                        FROM likes l 
                        JOIN recipes r ON l.recipe_id = r.id 
                        LEFT JOIN users u ON r.user_id = u.id 
                        LEFT JOIN categories c ON r.category_id = c.id 
                        WHERE l.user_id = ? AND r.is_published = 1 
                        ORDER BY l.created_at DESC";
$stmt = mysqli_prepare($conn, $liked_recipes_query);
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$liked_recipes_result = mysqli_stmt_get_result($stmt);

// Get user's comments
$user_comments_query = "SELECT c.*, r.title as recipe_title 
                        FROM comments c 
                        JOIN recipes r ON c.recipe_id = r.id 
                        WHERE c.user_id = ? AND c.is_approved = 1 
                        ORDER BY c.created_at DESC 
                        LIMIT 10";
$stmt = mysqli_prepare($conn, $user_comments_query);
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$user_comments_result = mysqli_stmt_get_result($stmt);
?>

<div class="container">
    <div class="profile-header">
        <div class="profile-avatar">
            <img src="<?php echo $current_user['profile_image'] ?: '../assets/images/default-avatar.png'; ?>" 
                 alt="<?php echo htmlspecialchars($current_user['full_name']); ?>">
        </div>
        <div class="profile-info">
            <h1><?php echo htmlspecialchars($current_user['full_name']); ?></h1>
            <p class="username">@<?php echo htmlspecialchars($current_user['username']); ?></p>
            <?php if ($current_user['bio']): ?>
                <p class="bio"><?php echo nl2br(htmlspecialchars($current_user['bio'])); ?></p>
            <?php endif; ?>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-number"><?php echo mysqli_num_rows($user_recipes_result); ?></span>
                    <span class="stat-label">Recipes</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo mysqli_num_rows($liked_recipes_result); ?></span>
                    <span class="stat-label">Liked</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo mysqli_num_rows($user_comments_result); ?></span>
                    <span class="stat-label">Comments</span>
                </div>
            </div>
            <div class="profile-actions">
                <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
                <a href="upload_recipe.php" class="btn btn-secondary">Share Recipe</a>
            </div>
        </div>
    </div>
    
    <!-- Profile Tabs -->
    <div class="profile-tabs">
        <button class="tab-btn active" onclick="showTab('recipes')">My Recipes</button>
        <button class="tab-btn" onclick="showTab('liked')">Liked Recipes</button>
        <button class="tab-btn" onclick="showTab('comments')">My Comments</button>
    </div>
    
    <!-- My Recipes Tab -->
    <div id="recipes-tab" class="tab-content active">
        <div class="section-header">
            <h2>My Recipes</h2>
            <a href="upload_recipe.php" class="btn btn-primary">Add New Recipe</a>
        </div>
        
        <?php if (mysqli_num_rows($user_recipes_result) > 0): ?>
            <div class="recipe-grid">
                <?php 
                mysqli_data_seek($user_recipes_result, 0); // Reset result pointer
                while ($recipe = mysqli_fetch_assoc($user_recipes_result)): 
                ?>
                    <div class="recipe-card">
                        <img src="<?php echo $recipe['featured_image'] ?: '../assets/images/placeholder-recipe.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($recipe['title']); ?>" 
                             class="recipe-image">
                        <div class="recipe-content">
                            <div class="recipe-category"><?php echo $recipe['category_name']; ?></div>
                            <h3 class="recipe-title">
                                <a href="recipe_view.php?id=<?php echo $recipe['id']; ?>">
                                    <?php echo htmlspecialchars($recipe['title']); ?>
                                </a>
                            </h3>
                            <div class="recipe-meta">
                                <span>⏱️ <?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> min</span>
                                <span>📊 <?php echo $recipe['difficulty']; ?></span>
                                <span class="status <?php echo $recipe['is_published'] ? 'published' : 'pending'; ?>">
                                    <?php echo $recipe['is_published'] ? 'Published' : 'Pending'; ?>
                                </span>
                            </div>
                            <div class="recipe-actions">
                                <a href="pages/recipe_view.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary btn-sm">View</a>
                                <a href="edit_recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <button onclick="confirmDelete(<?php echo $recipe['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No recipes yet</h3>
                <p>Start sharing your favorite recipes with the community!</p>
                <a href="upload_recipe.php" class="btn btn-primary">Share Your First Recipe</a>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Liked Recipes Tab -->
    <div id="liked-tab" class="tab-content">
        <div class="section-header">
            <h2>Liked Recipes</h2>
        </div>
        
        <?php if (mysqli_num_rows($liked_recipes_result) > 0): ?>
            <div class="recipe-grid">
                <?php 
                mysqli_data_seek($liked_recipes_result, 0); // Reset result pointer
                while ($recipe = mysqli_fetch_assoc($liked_recipes_result)): 
                ?>
                    <div class="recipe-card">
                        <img src="<?php echo $recipe['featured_image'] ?: '../assets/images/placeholder-recipe.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($recipe['title']); ?>" 
                             class="recipe-image">
                        <div class="recipe-content">
                            <div class="recipe-category"><?php echo $recipe['category_name']; ?></div>
                            <h3 class="recipe-title">
                                <a href="recipe_view.php?id=<?php echo $recipe['id']; ?>">
                                    <?php echo htmlspecialchars($recipe['title']); ?>
                                </a>
                            </h3>
                            <div class="recipe-meta">
                                <span>👤 <?php echo htmlspecialchars($recipe['full_name']); ?></span>
                                <span>⏱️ <?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> min</span>
                            </div>
                            <div class="recipe-actions">
                                <a href="pages/recipe_view.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary btn-sm">View Recipe</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No liked recipes yet</h3>
                <p>Start exploring and liking recipes you enjoy!</p>
                <a href="recipes.php" class="btn btn-primary">Browse Recipes</a>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Comments Tab -->
    <div id="comments-tab" class="tab-content">
        <div class="section-header">
            <h2>My Comments</h2>
        </div>
        
        <?php if (mysqli_num_rows($user_comments_result) > 0): ?>
            <div class="comments-list">
                <?php 
                mysqli_data_seek($user_comments_result, 0); // Reset result pointer
                while ($comment = mysqli_fetch_assoc($user_comments_result)): 
                ?>
                    <div class="comment-item">
                        <div class="comment-content">
                            <div class="comment-header">
                                <span class="comment-recipe">On "<?php echo htmlspecialchars($comment['recipe_title']); ?>"</span>
                                <span class="comment-date"><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></span>
                            </div>
                            <div class="comment-text"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></div>
                        </div>
                        <div class="comment-actions">
                            <a href="recipe_view.php?id=<?php echo $comment['recipe_id']; ?>" class="btn btn-sm btn-secondary">View Recipe</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No comments yet</h3>
                <p>Start engaging with the community by commenting on recipes!</p>
                <a href="recipes.php" class="btn btn-primary">Browse Recipes</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Profile Page Specific Styles -->
<link rel="stylesheet" href="../styles/profile.css">

<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab content
    document.getElementById(tabName + '-tab').classList.add('active');
    
    // Add active class to clicked button
    event.target.classList.add('active');
}

function confirmDelete(recipeId) {
    if (confirm('Are you sure you want to delete this recipe? This action cannot be undone.')) {
        window.location.href = '../actions/delete_recipe.php?id=' + recipeId;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
