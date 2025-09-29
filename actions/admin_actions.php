<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

$user_check = "SELECT is_admin FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $user_check);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user || !$user['is_admin']) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

switch ($action) {
    case 'approve_recipe':
        $recipe_id = (int)($input['recipe_id'] ?? 0);
        if (!$recipe_id) {
            echo json_encode(['success' => false, 'message' => 'Recipe ID required']);
            exit();
        }
        
        $update_query = "UPDATE recipes SET is_published = 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Recipe approved']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error approving recipe']);
        }
        break;
        
    case 'delete_recipe':
        $recipe_id = (int)($input['recipe_id'] ?? 0);
        if (!$recipe_id) {
            echo json_encode(['success' => false, 'message' => 'Recipe ID required']);
            exit();
        }
        
        $delete_query = "DELETE FROM recipes WHERE id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Recipe deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting recipe']);
        }
        break;
        
    case 'approve_comment':
        $comment_id = (int)($input['comment_id'] ?? 0);
        if (!$comment_id) {
            echo json_encode(['success' => false, 'message' => 'Comment ID required']);
            exit();
        }
        
        $update_query = "UPDATE comments SET is_approved = 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $comment_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Comment approved']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error approving comment']);
        }
        break;
        
    case 'reject_comment':
        $comment_id = (int)($input['comment_id'] ?? 0);
        if (!$comment_id) {
            echo json_encode(['success' => false, 'message' => 'Comment ID required']);
            exit();
        }
        
        $delete_query = "DELETE FROM comments WHERE id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $comment_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Comment rejected']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error rejecting comment']);
        }
        break;
        
    case 'ban_user':
        $user_id = (int)($input['user_id'] ?? 0);
        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            exit();
        }
        
        // Don't allow banning admin users
        $check_admin = "SELECT is_admin FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $check_admin);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        if ($user && $user['is_admin']) {
            echo json_encode(['success' => false, 'message' => 'Cannot ban admin users']);
            exit();
        }
        
        $update_query = "UPDATE users SET is_banned = 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'User banned']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error banning user']);
        }
        break;
        
    case 'unban_user':
        $user_id = (int)($input['user_id'] ?? 0);
        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            exit();
        }
        
        $update_query = "UPDATE users SET is_banned = 0 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'User unbanned']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error unbanning user']);
        }
        break;
        
    case 'add_category':
        $name = trim($input['name'] ?? '');
        $description = trim($input['description'] ?? '');
        $icon = trim($input['icon'] ?? '');
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name required']);
            exit();
        }
        
        $insert_query = "INSERT INTO categories (name, description, icon) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "sss", $name, $description, $icon);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Category added']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding category']);
        }
        break;
        
    case 'delete_category':
        $category_id = (int)($input['category_id'] ?? 0);
        if (!$category_id) {
            echo json_encode(['success' => false, 'message' => 'Category ID required']);
            exit();
        }
        
        // Check if category is in use
        $check_usage = "SELECT COUNT(*) as count FROM recipes WHERE category_id = ?";
        $stmt = mysqli_prepare($conn, $check_usage);
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $usage = mysqli_fetch_assoc($result);
        
        if ($usage['count'] > 0) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete category with existing recipes']);
            exit();
        }
        
        $delete_query = "DELETE FROM categories WHERE id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Category deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting category']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
