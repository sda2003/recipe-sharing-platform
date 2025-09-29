<?php
$page_title = "Home";
$page_description = "Discover and share amazing recipes from around the world. Join our community of food lovers!";
include 'includes/header_homepage.php';

// Get featured recipes
$featured_query = "SELECT r.*, u.full_name, u.username, c.name as category_name 
                   FROM recipes r 
                   LEFT JOIN users u ON r.user_id = u.id 
                   LEFT JOIN categories c ON r.category_id = c.id 
                   WHERE r.is_published = 1 
                   ORDER BY r.likes_count DESC, r.views_count DESC 
                   LIMIT 6";
$featured_result = mysqli_query($conn, $featured_query);

// Get recent recipes
$recent_query = "SELECT r.*, u.full_name, u.username, c.name as category_name 
                 FROM recipes r 
                 LEFT JOIN users u ON r.user_id = u.id 
                 LEFT JOIN categories c ON r.category_id = c.id 
                 WHERE r.is_published = 1 
                 ORDER BY r.created_at DESC 
                 LIMIT 8";
$recent_result = mysqli_query($conn, $recent_query);

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Discover Amazing Recipes</h1>
        <p>Join thousands of food lovers sharing their favorite recipes, cooking tips, and culinary adventures.</p>
        <div class="hero-buttons">
            <a href="pages/recipes.php" class="btn btn-primary">Browse Recipes</a>
            <?php if (!$current_user): ?>
                <a href="pages/register.php" class="btn btn-secondary">Join Community</a>
            <?php else: ?>
                <a href="pages/upload_recipe.php" class="btn btn-secondary">Share Recipe</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title fade-in">Popular Categories</h2>
        <div class="categories-grid fade-in">
            <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                <a href="pages/recipes.php?category=<?php echo urlencode($category['name']); ?>" class="category-card">
                    <div class="category-icon"><?php echo $category['icon']; ?></div>
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Recipes Section -->
<section class="section" style="background-color: var(--bg-white);">
    <div class="container">
        <h2 class="section-title fade-in">Featured Recipes</h2>
        <div class="recipe-grid fade-in">
            <?php while ($recipe = mysqli_fetch_assoc($featured_result)): ?>
                <div class="recipe-card">
                    <img src="<?php echo $recipe['featured_image'] ?: 'assets/images/placeholder-recipe.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($recipe['title']); ?>" 
                         class="recipe-image">
                    <div class="recipe-content">
                        <div class="recipe-category"><?php echo $recipe['category_name']; ?></div>
                        <h3 class="recipe-title">
                            <a href="pages/recipe_view.php?id=<?php echo $recipe['id']; ?>">
                                <?php echo htmlspecialchars($recipe['title']); ?>
                            </a>
                        </h3>
                        <div class="recipe-meta">
                            <span>👤 <?php echo htmlspecialchars($recipe['full_name']); ?></span>
                            <span>⏱️ <?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> min</span>
                        </div>
                        <p class="recipe-description">
                            <?php echo htmlspecialchars(substr($recipe['description'], 0, 100)) . '...'; ?>
                        </p>
                        <div class="recipe-actions">
                            <button class="like-btn" data-recipe-id="<?php echo $recipe['id']; ?>">
                                ❤️ <span class="like-count"><?php echo $recipe['likes_count']; ?></span>
                            </button>
                            <a href="pages/recipe_view.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary btn-sm">View Recipe</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center fade-in">
            <a href="pages/recipes.php" class="btn btn-secondary">View All Recipes</a>
        </div>
    </div>
</section>

<!-- Auto Slider Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title fade-in">Recipe Gallery</h2>
        <div class="auto-slider fade-in">
            <div class="slider-list">
                <?php 
                mysqli_data_seek($recent_result, 0); // Reset result pointer
                while ($recipe = mysqli_fetch_assoc($recent_result)): 
                ?>
                    <div class="slider-item">
                        <img src="<?php echo $recipe['featured_image'] ?: 'assets/images/placeholder-recipe.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                        <div class="slider-overlay">
                            <h4><?php echo htmlspecialchars($recipe['title']); ?></h4>
                            <p>by <?php echo htmlspecialchars($recipe['full_name']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<!-- Live Sessions Section -->
<section class="section" style="background-color: var(--bg-white);">
    <div class="container">
        <h2 class="section-title fade-in">Live Cooking Sessions</h2>
        <div class="live-sessions-preview fade-in">
            <div class="session-card">
                <div class="session-time">Today, 7:00 PM</div>
                <h3>Italian Pasta Masterclass</h3>
                <p>Learn to make authentic Italian pasta from scratch with Chef Maria</p>
                <div class="session-meta">
                    <span>👥 25 participants</span>
                    <span>⏱️ 60 minutes</span>
                </div>
                <a href="pages/live_sessions.php" class="btn btn-primary">Join Session</a>
            </div>
            
            <div class="session-card">
                <div class="session-time">Tomorrow, 6:00 PM</div>
                <h3>Asian Fusion Cooking</h3>
                <p>Explore the flavors of Asia with modern cooking techniques</p>
                <div class="session-meta">
                    <span>👥 18 participants</span>
                    <span>⏱️ 45 minutes</span>
                </div>
                <a href="pages/live_sessions.php" class="btn btn-primary">Join Session</a>
            </div>
            
            <div class="session-card">
                <div class="session-time">This Weekend</div>
                <h3>Baking Basics Workshop</h3>
                <p>Master the fundamentals of baking with step-by-step guidance</p>
                <div class="session-meta">
                    <span>👥 32 participants</span>
                    <span>⏱️ 90 minutes</span>
                </div>
                <a href="pages/live_sessions.php" class="btn btn-primary">Join Session</a>
            </div>
        </div>
        <div class="text-center fade-in">
            <a href="pages/live_sessions.php" class="btn btn-secondary">View All Sessions</a>
        </div>
    </div>
</section>

<!-- Community Stats Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title fade-in">Join Our Growing Community</h2>
        <div class="stats-grid fade-in">
            <div class="stat-item">
                <div class="stat-number">1,250+</div>
                <div class="stat-label">Recipes Shared</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Active Cooks</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Live Sessions</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">2,500+</div>
                <div class="stat-label">Recipe Likes</div>
            </div>
        </div>
    </div>
</section>

<!-- Homepage Specific Styles -->
<link rel="stylesheet" href="styles/homepage.css">

<?php include 'includes/footer_homepage.php'; ?>
