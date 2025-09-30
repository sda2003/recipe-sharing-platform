<?php
$page_title = "Admin Panel";
$page_description = "Admin panel for managing recipes, users, and content";
require_once '../config/db.php';
include '../includes/header.php';

// Check if user is admin
if (!$current_user || !$current_user['is_admin']) {
    header("Location: ../index.php");
    exit();
}

// Get statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM recipes WHERE is_published = 1) as published_recipes,
    (SELECT COUNT(*) FROM recipes WHERE is_published = 0) as pending_recipes,
    (SELECT COUNT(*) FROM comments WHERE is_approved = 0) as pending_comments,
    (SELECT COUNT(*) FROM live_sessions) as total_sessions";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get recent users
$recent_users_query = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
$recent_users_result = mysqli_query($conn, $recent_users_query);

// Get pending recipes
$pending_recipes_query = "SELECT r.*, u.full_name, u.username FROM recipes r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         WHERE r.is_published = 0 ORDER BY r.created_at DESC LIMIT 5";
$pending_recipes_result = mysqli_query($conn, $pending_recipes_query);

// Get pending comments
$pending_comments_query = "SELECT c.*, r.title as recipe_title, u.full_name, u.username 
                          FROM comments c 
                          LEFT JOIN recipes r ON c.recipe_id = r.id 
                          LEFT JOIN users u ON c.user_id = u.id 
                          WHERE c.is_approved = 0 ORDER BY c.created_at DESC LIMIT 5";
$pending_comments_result = mysqli_query($conn, $pending_comments_query);
?>

<div class="container">
    <div class="admin-header">
        <h1>Admin Panel</h1>
        <p>Manage your RecipeShare platform</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['published_recipes']; ?></div>
                <div class="stat-label">Published Recipes</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['pending_recipes']; ?></div>
                <div class="stat-label">Pending Recipes</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['pending_comments']; ?></div>
                <div class="stat-label">Pending Comments</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">🎥</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['total_sessions']; ?></div>
                <div class="stat-label">Live Sessions</div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="actions-grid">
            <a href="admin_recipes.php" class="action-card">
                <div class="action-icon">📝</div>
                <h3>Manage Recipes</h3>
                <p>Approve, edit, or delete recipes</p>
            </a>
            
            <a href="admin_users.php" class="action-card">
                <div class="action-icon">👥</div>
                <h3>Manage Users</h3>
                <p>View and manage user accounts</p>
            </a>
            
            <a href="admin_comments.php" class="action-card">
                <div class="action-icon">💬</div>
                <h3>Moderate Comments</h3>
                <p>Review and approve comments</p>
            </a>
            
            <a href="admin_sessions.php" class="action-card">
                <div class="action-icon">🎥</div>
                <h3>Manage Sessions</h3>
                <p>Schedule and manage live sessions</p>
            </a>
            
            <a href="admin_categories.php" class="action-card">
                <div class="action-icon">🏷️</div>
                <h3>Manage Categories</h3>
                <p>Add, edit, or remove categories</p>
            </a>
            
            <a href="admin_analytics.php" class="action-card">
                <div class="action-icon">📊</div>
                <h3>Analytics</h3>
                <p>View platform statistics and reports</p>
            </a>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="recent-activity">
        <div class="activity-section">
            <h2>Recent Users</h2>
            <div class="activity-list">
                <?php while ($user = mysqli_fetch_assoc($recent_users_result)): ?>
                    <div class="activity-item">
                        <div class="activity-avatar">
                            <img src="<?php echo $user['profile_image'] ?: 'assets/images/default-avatar.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($user['full_name']); ?>">
                        </div>
                        <div class="activity-content">
                            <div class="activity-title"><?php echo htmlspecialchars($user['full_name']); ?></div>
                            <div class="activity-subtitle">@<?php echo htmlspecialchars($user['username']); ?></div>
                            <div class="activity-time"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></div>
                        </div>
                        <div class="activity-actions">
                            <a href="admin_user_detail.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-secondary">View</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        
        <div class="activity-section">
            <h2>Pending Recipes</h2>
            <div class="activity-list">
                <?php while ($recipe = mysqli_fetch_assoc($pending_recipes_result)): ?>
                    <div class="activity-item">
                        <div class="activity-image">
                            <img src="<?php echo $recipe['featured_image'] ?: '../assets/images/placeholder-recipe.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                        </div>
                        <div class="activity-content">
                            <div class="activity-title"><?php echo htmlspecialchars($recipe['title']); ?></div>
                            <div class="activity-subtitle">by <?php echo htmlspecialchars($recipe['full_name']); ?></div>
                            <div class="activity-time"><?php echo date('M j, Y', strtotime($recipe['created_at'])); ?></div>
                        </div>
                        <div class="activity-actions">
                            <button class="btn btn-sm btn-primary" onclick="approveRecipe(<?php echo $recipe['id']; ?>)">Approve</button>
                            <a href="admin_recipe_detail.php?id=<?php echo $recipe['id']; ?>" class="btn btn-sm btn-secondary">Review</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        
        <div class="activity-section">
            <h2>Pending Comments</h2>
            <div class="activity-list">
                <?php while ($comment = mysqli_fetch_assoc($pending_comments_result)): ?>
                    <div class="activity-item">
                        <div class="activity-avatar">
                            <img src="<?php echo $comment['profile_image'] ?: 'assets/images/default-avatar.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($comment['full_name']); ?>">
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">Comment on "<?php echo htmlspecialchars($comment['recipe_title']); ?>"</div>
                            <div class="activity-subtitle">by <?php echo htmlspecialchars($comment['full_name']); ?></div>
                            <div class="activity-text"><?php echo htmlspecialchars(substr($comment['content'], 0, 100)) . '...'; ?></div>
                            <div class="activity-time"><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></div>
                        </div>
                        <div class="activity-actions">
                            <button class="btn btn-sm btn-primary" onclick="approveComment(<?php echo $comment['id']; ?>)">Approve</button>
                            <button class="btn btn-sm btn-danger" onclick="rejectComment(<?php echo $comment['id']; ?>)">Reject</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<!-- Admin Panel Specific Styles -->
<link rel="stylesheet" href="../styles/admin.css">

<script>
function approveRecipe(recipeId) {
    if (confirm('Approve this recipe?')) {
        fetch('actions/admin_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'approve_recipe',
                recipe_id: recipeId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Recipe approved successfully!');
                location.reload();
            } else {
                alert(data.message || 'Error approving recipe');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error approving recipe');
        });
    }
}

function approveComment(commentId) {
    if (confirm('Approve this comment?')) {
        fetch('actions/admin_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'approve_comment',
                comment_id: commentId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Comment approved successfully!');
                location.reload();
            } else {
                alert(data.message || 'Error approving comment');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error approving comment');
        });
    }
}

function rejectComment(commentId) {
    if (confirm('Reject this comment? This action cannot be undone.')) {
        fetch('actions/admin_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'reject_comment',
                comment_id: commentId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Comment rejected successfully!');
                location.reload();
            } else {
                alert(data.message || 'Error rejecting comment');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error rejecting comment');
        });
    }
}
</script>

<?php include '../includes/footer.php'; ?>
