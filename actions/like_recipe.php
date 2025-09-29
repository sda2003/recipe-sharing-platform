<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to like recipes']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$recipe_id = (int)($input['recipe_id'] ?? 0);
$action = $input['action'] ?? 'like';
$user_id = $_SESSION['user_id'];

if (!$recipe_id) {
    echo json_encode(['success' => false, 'message' => 'Recipe ID is required']);
    exit();
}

// Check if recipe exists
$recipe_check = "SELECT id FROM recipes WHERE id = ? AND is_published = 1";
$stmt = mysqli_prepare($conn, $recipe_check);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Recipe not found']);
    exit();
}

if ($action === 'like') {
    // Check if already liked
    $check_like = "SELECT id FROM likes WHERE recipe_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $check_like);
    mysqli_stmt_bind_param($stmt, "ii", $recipe_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['success' => false, 'message' => 'Already liked this recipe']);
        exit();
    }
    
    // Add like
    $insert_like = "INSERT INTO likes (recipe_id, user_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $insert_like);
    mysqli_stmt_bind_param($stmt, "ii", $recipe_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        // Update recipe like count
        $update_count = "UPDATE recipes SET likes_count = likes_count + 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_count);
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        mysqli_stmt_execute($stmt);
        
        echo json_encode(['success' => true, 'message' => 'Recipe liked']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error liking recipe']);
    }
    
} elseif ($action === 'unlike') {
    // Remove like
    $delete_like = "DELETE FROM likes WHERE recipe_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $delete_like);
    mysqli_stmt_bind_param($stmt, "ii", $recipe_id, $user_id);
    
    if (mysqli_stmt_execute($stmt) && mysqli_affected_rows($conn) > 0) {
        // Update recipe like count
        $update_count = "UPDATE recipes SET likes_count = GREATEST(likes_count - 1, 0) WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_count);
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        mysqli_stmt_execute($stmt);
        
        echo json_encode(['success' => true, 'message' => 'Recipe unliked']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error unliking recipe']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
