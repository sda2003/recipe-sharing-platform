<?php
$page_title = "Upload Recipe";
$page_description = "Share your favorite recipe with the RecipeShare community";
require_once '../config/db.php';
include '../includes/header.php';

// Check if user is logged in
if (!$current_user) {
    header("Location: login.php?redirect=../pages/upload_recipe.php");
    exit();
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $prep_time = (int)($_POST['prep_time'] ?? 0);
    $cook_time = (int)($_POST['cook_time'] ?? 0);
    $servings = trim($_POST['servings'] ?? '');
    $difficulty = $_POST['difficulty'] ?? 'Easy';
    $category_id = (int)($_POST['category_id'] ?? 0);
    
    // Validation
    if (empty($title) || empty($ingredients) || empty($instructions)) {
        $error_message = 'Please fill in all required fields.';
    } elseif ($prep_time < 0 || $cook_time < 0 || empty($servings)) {
        $error_message = 'Please enter valid time and serving values.';
    } else {
        // Handle image upload
        $featured_image = '';
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'assets/images/recipes/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $filename = uniqid() . '.' . $file_extension;
                $file_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $file_path)) {
                    $featured_image = $file_path;
                }
            }
        }
        
        // Insert recipe
        $insert_query = "INSERT INTO recipes (title, description, ingredients, instructions, prep_time, cook_time, servings, difficulty, category_id, user_id, featured_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "ssssiisssis", $title, $description, $ingredients, $instructions, $prep_time, $cook_time, $servings, $difficulty, $category_id, $current_user['id'], $featured_image);
        
        if (mysqli_stmt_execute($stmt)) {
            $recipe_id = mysqli_insert_id($conn);
            $success_message = 'Recipe uploaded successfully! <a href="recipe_view.php?id=' . $recipe_id . '">View your recipe</a>';
        } else {
            $error_message = 'Error uploading recipe. Please try again.';
        }
    }
}

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<div class="container">
    <div class="upload-header">
        <h1>Share Your Recipe</h1>
        <p>Help others discover amazing dishes by sharing your favorite recipes</p>
    </div>
    
    <div class="upload-form-container">
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="upload-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="title" class="form-label">Recipe Title *</label>
                    <input type="text" id="title" name="title" class="form-input" 
                           placeholder="Enter recipe title" required 
                           value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="category_id" class="form-label">Category *</label>
                    <select id="category_id" name="category_id" class="form-input" required>
                        <option value="">Select Category</option>
                        <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php echo ($_POST['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-input form-textarea" 
                          placeholder="Describe your recipe, its origin, or any special notes..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="prep_time" class="form-label">Prep Time (minutes)</label>
                    <input type="number" id="prep_time" name="prep_time" class="form-input" 
                           min="0" value="<?php echo $_POST['prep_time'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="cook_time" class="form-label">Cook Time (minutes)</label>
                    <input type="number" id="cook_time" name="cook_time" class="form-input" 
                           min="0" value="<?php echo $_POST['cook_time'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="servings" class="form-label">Servings</label>
                    <input type="text" id="servings" name="servings" class="form-input" 
                           placeholder="e.g., 4 people, 6-8 servings" value="<?php echo htmlspecialchars($_POST['servings'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="difficulty" class="form-label">Difficulty</label>
                    <select id="difficulty" name="difficulty" class="form-input">
                        <option value="Easy" <?php echo ($_POST['difficulty'] ?? 'Easy') === 'Easy' ? 'selected' : ''; ?>>Easy</option>
                        <option value="Medium" <?php echo ($_POST['difficulty'] ?? '') === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="Hard" <?php echo ($_POST['difficulty'] ?? '') === 'Hard' ? 'selected' : ''; ?>>Hard</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="featured_image" class="form-label">Featured Image</label>
                <input type="file" id="featured_image" name="featured_image" class="form-input" 
                       accept="image/*">
                <small>Upload a photo of your finished dish (optional)</small>
            </div>
            
            <div class="form-group">
                <label for="ingredients" class="form-label">Ingredients *</label>
                <textarea id="ingredients" name="ingredients" class="form-input form-textarea" 
                          placeholder="List all ingredients with measurements..." required><?php echo htmlspecialchars($_POST['ingredients'] ?? ''); ?></textarea>
                <small>One ingredient per line, include measurements</small>
            </div>
            
            <div class="form-group">
                <label for="instructions" class="form-label">Instructions *</label>
                <textarea id="instructions" name="instructions" class="form-input form-textarea" 
                          placeholder="Step-by-step cooking instructions..." required><?php echo htmlspecialchars($_POST['instructions'] ?? ''); ?></textarea>
                <small>Number each step for clarity</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Upload Recipe</button>
                <a href="recipes.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<!-- Upload Recipe Page Specific Styles -->
<link rel="stylesheet" href="../styles/upload_recipe.css">

<?php include '../includes/footer.php'; ?>
