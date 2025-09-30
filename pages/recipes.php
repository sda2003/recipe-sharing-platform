<?php
$page_title = "Recipes";
$page_description = "Browse and discover amazing recipes from our community";
require_once '../config/db.php';
include '../includes/header.php';

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$difficulty = $_GET['difficulty'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

// Build query
$where_conditions = ["r.is_published = 1"];
$params = [];
$param_types = "";

if ($category) {
    $where_conditions[] = "c.name = ?";
    $params[] = $category;
    $param_types .= "s";
}

if ($search) {
    $where_conditions[] = "(r.title LIKE ? OR r.description LIKE ? OR r.ingredients LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $param_types .= "sss";
}

if ($difficulty) {
    $where_conditions[] = "r.difficulty = ?";
    $params[] = $difficulty;
    $param_types .= "s";
}

$where_clause = implode(" AND ", $where_conditions);

// Sort options
$sort_options = [
    'newest' => 'r.created_at DESC',
    'oldest' => 'r.created_at ASC',
    'popular' => 'r.likes_count DESC, r.views_count DESC',
    'name' => 'r.title ASC',
    'time' => '(r.prep_time + r.cook_time) ASC'
];

$order_by = $sort_options[$sort] ?? $sort_options['newest'];

$query = "SELECT r.*, u.full_name, u.username, c.name as category_name 
          FROM recipes r 
          LEFT JOIN users u ON r.user_id = u.id 
          LEFT JOIN categories c ON r.category_id = c.id 
          WHERE $where_clause 
          ORDER BY $order_by";

$stmt = mysqli_prepare($conn, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $param_types, ...$params);
}
mysqli_stmt_execute($stmt);
$recipes_result = mysqli_stmt_get_result($stmt);

// Get categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<div class="container">
    <div class="recipes-header">
        <h1>Recipe Collection</h1>
        <p>Discover amazing recipes from our community</p>
    </div>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>
    
    <!-- Filters -->
    <div class="filters-section">
        <form method="GET" class="filters-form">
            <div class="filter-group">
                <label for="search">Search Recipes</label>
                <input type="text" id="search" name="search" placeholder="Search by title, ingredients..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <div class="filter-group">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">All Categories</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                        <option value="<?php echo htmlspecialchars($cat['name']); ?>" 
                                <?php echo $category === $cat['name'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    <option value="">All Levels</option>
                    <option value="Easy" <?php echo $difficulty === 'Easy' ? 'selected' : ''; ?>>Easy</option>
                    <option value="Medium" <?php echo $difficulty === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                    <option value="Hard" <?php echo $difficulty === 'Hard' ? 'selected' : ''; ?>>Hard</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="sort">Sort By</label>
                <select id="sort" name="sort">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                    <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                    <option value="time" <?php echo $sort === 'time' ? 'selected' : ''; ?>>Quickest</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="recipes.php" class="btn btn-secondary">Clear Filters</a>
        </form>
    </div>
    
    <!-- Results -->
    <div class="recipes-section">
        <?php if (mysqli_num_rows($recipes_result) > 0): ?>
            <div class="recipe-grid">
                <?php while ($recipe = mysqli_fetch_assoc($recipes_result)): ?>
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
                                <span>📊 <?php echo $recipe['difficulty']; ?></span>
                            </div>
                            <p class="recipe-description">
                                <?php echo htmlspecialchars(substr($recipe['description'], 0, 120)) . '...'; ?>
                            </p>
                            <div class="recipe-stats">
                                <span>👁️ <?php echo $recipe['views_count']; ?> views</span>
                                <span>❤️ <?php echo $recipe['likes_count']; ?> likes</span>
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
        <?php else: ?>
            <div class="no-results">
                <h3>No recipes found</h3>
                <p>Try adjusting your search criteria or <a href="upload_recipe.php">share a new recipe</a>!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Recipes Page Specific Styles -->
<link rel="stylesheet" href="../styles/recipes.css">

<?php include '../includes/footer.php'; ?>
