<?php
$page_title = "Community";
$page_description = "Connect with fellow food lovers and discover trending recipes";
require_once '../config/db.php';
include '../includes/header.php';

// Get trending recipes (most liked in last 7 days)
$trending_query = "SELECT r.*, u.full_name, u.username, c.name as category_name 
                   FROM recipes r 
                   LEFT JOIN users u ON r.user_id = u.id 
                   LEFT JOIN categories c ON r.category_id = c.id 
                   WHERE r.is_published = 1 AND r.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                   ORDER BY r.likes_count DESC, r.views_count DESC 
                   LIMIT 8";
$trending_result = mysqli_query($conn, $trending_query);

// Get top users (most recipes)
$top_users_query = "SELECT u.*, COUNT(r.id) as recipe_count 
                    FROM users u 
                    LEFT JOIN recipes r ON u.id = r.user_id AND r.is_published = 1 
                    WHERE u.is_admin = 0 
                    GROUP BY u.id 
                    HAVING recipe_count > 0 
                    ORDER BY recipe_count DESC 
                    LIMIT 6";
$top_users_result = mysqli_query($conn, $top_users_query);

// Get recent comments
$recent_comments_query = "SELECT c.*, r.title as recipe_title, u.full_name, u.username 
                          FROM comments c 
                          JOIN recipes r ON c.recipe_id = r.id 
                          JOIN users u ON c.user_id = u.id 
                          WHERE c.is_approved = 1 
                          ORDER BY c.created_at DESC 
                          LIMIT 10";
$recent_comments_result = mysqli_query($conn, $recent_comments_query);
?>

<div class="container">
    <div class="social-header">
        <h1>Community Hub</h1>
        <p>Connect with fellow food lovers and discover what's trending</p>
    </div>
    
    <!-- Trending Recipes -->
    <section class="trending-section">
        <h2>🔥 Trending This Week</h2>
        <div class="recipe-grid">
            <?php while ($recipe = mysqli_fetch_assoc($trending_result)): ?>
                <div class="recipe-card fade-in">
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
                        <div class="recipe-stats">
                            <span>❤️ <?php echo $recipe['likes_count']; ?> likes</span>
                            <span>👁️ <?php echo $recipe['views_count']; ?> views</span>
                        </div>
                        <div class="recipe-actions">
                            <button class="like-btn" data-recipe-id="<?php echo $recipe['id']; ?>">
                                ❤️ <span class="like-count"><?php echo $recipe['likes_count']; ?></span>
                            </button>
                            <a href="recipe_view.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary btn-sm">View Recipe</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    
    <!-- Community Stats -->
    <section class="community-stats">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Active Cooks</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">📝</div>
                <div class="stat-content">
                    <div class="stat-number">1,250+</div>
                    <div class="stat-label">Recipes Shared</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">❤️</div>
                <div class="stat-content">
                    <div class="stat-number">2,500+</div>
                    <div class="stat-label">Recipe Likes</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">💬</div>
                <div class="stat-content">
                    <div class="stat-number">800+</div>
                    <div class="stat-label">Comments</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Top Contributors -->
    <section class="contributors-section">
        <h2>🌟 Top Contributors</h2>
        <div class="contributors-grid">
            <?php while ($user = mysqli_fetch_assoc($top_users_result)): ?>
                <div class="contributor-card fade-in">
                    <div class="contributor-avatar">
                        <img src="<?php echo $user['profile_image'] ?: '../assets/images/default-avatar.png'; ?>" 
                             alt="<?php echo htmlspecialchars($user['full_name']); ?>">
                    </div>
                    <div class="contributor-info">
                        <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                        <p>@<?php echo htmlspecialchars($user['username']); ?></p>
                        <div class="contributor-stats">
                            <span><?php echo $user['recipe_count']; ?> recipes</span>
                        </div>
                        <a href="profile.php?user=<?php echo $user['username']; ?>" class="btn btn-sm btn-secondary">View Profile</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    
    <!-- Recent Activity -->
    <section class="activity-section">
        <h2>💬 Recent Community Activity</h2>
        <div class="activity-feed">
            <?php while ($comment = mysqli_fetch_assoc($recent_comments_result)): ?>
                <div class="activity-item fade-in">
                    <div class="activity-avatar">
                        <img src="<?php echo $user['profile_image'] ?: '../assets/images/default-avatar.png'; ?>" 
                             alt="<?php echo htmlspecialchars($comment['full_name']); ?>">
                    </div>
                    <div class="activity-content">
                        <div class="activity-header">
                            <span class="activity-user"><?php echo htmlspecialchars($comment['full_name']); ?></span>
                            <span class="activity-action">commented on</span>
                            <a href="recipe_view.php?id=<?php echo $comment['recipe_id']; ?>" class="activity-recipe">
                                "<?php echo htmlspecialchars($comment['recipe_title']); ?>"
                            </a>
                        </div>
                        <div class="activity-text"><?php echo htmlspecialchars(substr($comment['content'], 0, 150)) . '...'; ?></div>
                        <div class="activity-time"><?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    
    <!-- Community Guidelines -->
    <section class="guidelines-section">
        <h2>📋 Community Guidelines</h2>
        <div class="guidelines-grid">
            <div class="guideline-item">
                <div class="guideline-icon">🤝</div>
                <h3>Be Respectful</h3>
                <p>Treat all community members with kindness and respect. We're all here to share our love for food.</p>
            </div>
            <div class="guideline-item">
                <div class="guideline-icon">🍽️</div>
                <h3>Share Quality Content</h3>
                <p>Post clear, detailed recipes with good photos. Help others recreate your delicious dishes.</p>
            </div>
            <div class="guideline-item">
                <div class="guideline-icon">💡</div>
                <h3>Be Helpful</h3>
                <p>Share tips, answer questions, and provide constructive feedback to help others improve.</p>
            </div>
            <div class="guideline-item">
                <div class="guideline-icon">🎉</div>
                <h3>Celebrate Success</h3>
                <p>Like, comment, and share recipes you enjoy. Celebrate the cooking achievements of others.</p>
            </div>
        </div>
    </section>
</div>

<!-- Social/Community Page Specific Styles -->
<link rel="stylesheet" href="../styles/social.css">

<?php include '../includes/footer.php'; ?>
