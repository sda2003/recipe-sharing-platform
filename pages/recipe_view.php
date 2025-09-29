<?php
$page_title = "Recipe Details";
$page_description = "View recipe details, ingredients, and cooking instructions";
require_once '../config/db.php';
include '../includes/header.php';

$recipe_id = (int)($_GET['id'] ?? 0);

if (!$recipe_id) {
    header("Location: recipes.php");
    exit();
}

// Get recipe details
$recipe_query = "SELECT r.*, u.full_name, u.username, u.profile_image, c.name as category_name 
                 FROM recipes r 
                 LEFT JOIN users u ON r.user_id = u.id 
                 LEFT JOIN categories c ON r.category_id = c.id 
                 WHERE r.id = ? AND r.is_published = 1";
$stmt = mysqli_prepare($conn, $recipe_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$recipe = mysqli_fetch_assoc($result);

if (!$recipe) {
    header("Location: recipes.php");
    exit();
}

// Update view count
$update_views = "UPDATE recipes SET views_count = views_count + 1 WHERE id = ?";
$stmt = mysqli_prepare($conn, $update_views);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);

// Get comments
$comments_query = "SELECT c.*, u.full_name, u.username, u.profile_image 
                   FROM comments c 
                   LEFT JOIN users u ON c.user_id = u.id 
                   WHERE c.recipe_id = ? AND c.is_approved = 1 AND c.parent_id IS NULL 
                   ORDER BY c.created_at DESC";
$stmt = mysqli_prepare($conn, $comments_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$comments_result = mysqli_stmt_get_result($stmt);

// Check if user liked this recipe
$user_liked = false;
if ($current_user) {
    $like_query = "SELECT id FROM likes WHERE recipe_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $like_query);
    mysqli_stmt_bind_param($stmt, "ii", $recipe_id, $current_user['id']);
    mysqli_stmt_execute($stmt);
    $user_liked = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

$page_title = $recipe['title'];
?>

<div class="container">
    <div class="recipe-detail">
        <!-- Recipe Header -->
        <div class="recipe-header">
            <div class="recipe-image-container">
                <img src="<?php echo $recipe['featured_image'] ?: 'assets/images/placeholder-recipe.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($recipe['title']); ?>" 
                     class="recipe-main-image">
            </div>
            
            <div class="recipe-info">
                <div class="recipe-category"><?php echo $recipe['category_name']; ?></div>
                <h1 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h1>
                <p class="recipe-description"><?php echo nl2br(htmlspecialchars($recipe['description'])); ?></p>
                
                <div class="recipe-meta">
                    <div class="meta-item">
                        <span class="meta-icon">👤</span>
                        <span class="meta-text">by <a href="pages/profile.php?user=<?php echo $recipe['username']; ?>"><?php echo htmlspecialchars($recipe['full_name']); ?></a></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon">⏱️</span>
                        <span class="meta-text"><?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> minutes total</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon">👥</span>
                        <span class="meta-text">Serves <?php echo htmlspecialchars($recipe['servings']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon">📊</span>
                        <span class="meta-text"><?php echo $recipe['difficulty']; ?></span>
                    </div>
                </div>
                
                <div class="recipe-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $recipe['views_count']; ?></span>
                        <span class="stat-label">Views</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $recipe['likes_count']; ?></span>
                        <span class="stat-label">Likes</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo mysqli_num_rows($comments_result); ?></span>
                        <span class="stat-label">Comments</span>
                    </div>
                </div>
                
                <div class="recipe-actions">
                    <button class="like-btn <?php echo $user_liked ? 'liked' : ''; ?>" data-recipe-id="<?php echo $recipe['id']; ?>">
                        ❤️ <span class="like-count"><?php echo $recipe['likes_count']; ?></span>
                    </button>
                    <button class="btn btn-secondary" onclick="shareRecipe()">📤 Share</button>
                    <?php if ($current_user && ($current_user['id'] == $recipe['user_id'] || $current_user['is_admin'])): ?>
                        <a href="edit_recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-secondary">✏️ Edit</a>
                        <button onclick="confirmDelete(<?php echo $recipe['id']; ?>)" class="btn btn-danger">🗑️ Delete</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Recipe Content -->
        <div class="recipe-content-grid">
            <div class="ingredients-section">
                <h2>Ingredients</h2>
                <div class="ingredients-list">
                    <?php 
                    $ingredients = explode("\n", $recipe['ingredients']);
                    foreach ($ingredients as $ingredient): 
                        if (trim($ingredient)):
                    ?>
                        <div class="ingredient-item">
                            <input type="checkbox" id="ingredient-<?php echo $loop ?? 0; ?>">
                            <label for="ingredient-<?php echo $loop ?? 0; ?>"><?php echo htmlspecialchars(trim($ingredient)); ?></label>
                        </div>
                    <?php 
                        endif;
                        $loop = ($loop ?? 0) + 1;
                    endforeach; 
                    ?>
                </div>
            </div>
            
            <div class="instructions-section">
                <h2>Instructions</h2>
                <div class="instructions-list">
                    <?php 
                    $instructions = explode("\n", $recipe['instructions']);
                    $step_number = 1;
                    foreach ($instructions as $instruction): 
                        if (trim($instruction)):
                    ?>
                        <div class="instruction-step">
                            <div class="step-number"><?php echo $step_number; ?></div>
                            <div class="step-content"><?php echo nl2br(htmlspecialchars(trim($instruction))); ?></div>
                        </div>
                    <?php 
                            $step_number++;
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Comments Section -->
        <div class="comments-section">
            <h2>Comments</h2>
            
            <?php if ($current_user): ?>
                <form method="POST" action="actions/post_comment.php" class="comment-form">
                    <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
                    <div class="form-group">
                        <textarea name="content" placeholder="Share your thoughts about this recipe..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Post Comment</button>
                </form>
            <?php else: ?>
                <div class="login-prompt">
                    <p><a href="pages/login.php">Login</a> to leave a comment</p>
                </div>
            <?php endif; ?>
            
            <div class="comments-list">
                <?php 
                mysqli_data_seek($comments_result, 0); // Reset result pointer
                while ($comment = mysqli_fetch_assoc($comments_result)): 
                ?>
                    <div class="comment-item">
                        <div class="comment-avatar">
                            <img src="<?php echo $comment['profile_image'] ?: 'assets/images/default-avatar.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($comment['full_name']); ?>">
                        </div>
                        <div class="comment-content">
                            <div class="comment-header">
                                <span class="comment-author"><?php echo htmlspecialchars($comment['full_name']); ?></span>
                                <span class="comment-date"><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></span>
                            </div>
                            <div class="comment-text"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($comments_result) === 0): ?>
                    <div class="no-comments">
                        <p>No comments yet. Be the first to share your thoughts!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recipe View Page Specific Styles -->
<link rel="stylesheet" href="../styles/recipe_view.css">

<script>
function shareRecipe() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo addslashes($recipe['title']); ?>',
            text: 'Check out this amazing recipe!',
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Recipe link copied to clipboard!');
        });
    }
}

function confirmDelete(recipeId) {
    console.log('Delete button clicked for recipe ID:', recipeId);
    if (confirm('Are you sure you want to delete this recipe? This action cannot be undone.')) {
        console.log('User confirmed deletion, redirecting to:', '../actions/delete_recipe.php?id=' + recipeId);
        window.location.href = '../actions/delete_recipe.php?id=' + recipeId;
    } else {
        console.log('User cancelled deletion');
    }
}
</script>

<?php include '../includes/footer.php'; ?>
