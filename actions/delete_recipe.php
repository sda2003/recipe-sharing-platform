<?php
require_once '../config/db.php';
include '../includes/functions.php';

// Debug: Log the request
error_log("Delete recipe request - Recipe ID: " . ($_GET['id'] ?? 'not set'));

// Check if user is logged in using the same method as other pages
if (!$current_user) {
    error_log("Delete recipe - User not logged in");
    header("Location: login.php");
    exit();
}

$recipe_id = (int)($_GET['id'] ?? 0);
error_log("Delete recipe - Parsed Recipe ID: " . $recipe_id);

if (!$recipe_id) {
    error_log("Delete recipe - Invalid recipe ID");
    header("Location: recipes.php");
    exit();
}

// Get recipe details to verify ownership
$recipe_query = "SELECT * FROM recipes WHERE id = ?";
$stmt = mysqli_prepare($conn, $recipe_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$recipe = mysqli_fetch_assoc($result);

if (!$recipe) {
    header("Location: recipes.php");
    exit();
}

// Check if user owns the recipe or is admin
if ($recipe['user_id'] != $current_user['id'] && !$current_user['is_admin']) {
    header("Location: recipe_view.php?id=" . $recipe_id);
    exit();
}

// Delete associated files (images)
if ($recipe['featured_image'] && $recipe['featured_image'] !== 'assets/images/placeholder-recipe.jpg') {
    if (file_exists($recipe['featured_image'])) {
        unlink($recipe['featured_image']);
    }
}

// Delete recipe images from database and filesystem
$images_query = "SELECT image_url FROM recipe_images WHERE recipe_id = ?";
$stmt = mysqli_prepare($conn, $images_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$images_result = mysqli_stmt_get_result($stmt);

while ($image = mysqli_fetch_assoc($images_result)) {
    if (file_exists($image['image_url'])) {
        unlink($image['image_url']);
    }
}

// Delete recipe images from database
$delete_images_query = "DELETE FROM recipe_images WHERE recipe_id = ?";
$stmt = mysqli_prepare($conn, $delete_images_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);

// Delete comments
$delete_comments_query = "DELETE FROM comments WHERE recipe_id = ?";
$stmt = mysqli_prepare($conn, $delete_comments_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);

// Delete likes
$delete_likes_query = "DELETE FROM likes WHERE recipe_id = ?";
$stmt = mysqli_prepare($conn, $delete_likes_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);

// Update live sessions that reference this recipe
$update_sessions_query = "UPDATE live_sessions SET recipe_id = NULL WHERE recipe_id = ?";
$stmt = mysqli_prepare($conn, $update_sessions_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);

// Finally, delete the recipe
$delete_recipe_query = "DELETE FROM recipes WHERE id = ?";
$stmt = mysqli_prepare($conn, $delete_recipe_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);

if (mysqli_stmt_execute($stmt)) {
    error_log("Delete recipe - Successfully deleted recipe ID: " . $recipe_id);
    $_SESSION['success_message'] = 'Recipe deleted successfully.';
    header("Location: recipes.php");
} else {
    error_log("Delete recipe - Error deleting recipe ID: " . $recipe_id . " - " . mysqli_error($conn));
    $_SESSION['error_message'] = 'Error deleting recipe. Please try again.';
    header("Location: recipe_view.php?id=" . $recipe_id);
}

exit();

