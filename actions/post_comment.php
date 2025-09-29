<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to post comments']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$recipe_id = (int)($_POST['recipe_id'] ?? 0);
$content = trim($_POST['content'] ?? '');
$user_id = $_SESSION['user_id'];

if (!$recipe_id || empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Recipe ID and content are required']);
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

// Insert comment
$insert_query = "INSERT INTO comments (recipe_id, user_id, content) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $insert_query);
mysqli_stmt_bind_param($stmt, "iis", $recipe_id, $user_id, $content);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Comment posted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error posting comment']);
}
?>
