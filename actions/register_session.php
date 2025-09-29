<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to register for sessions']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$session_id = (int)($input['session_id'] ?? 0);
$user_id = $_SESSION['user_id'];

if (!$session_id) {
    echo json_encode(['success' => false, 'message' => 'Session ID is required']);
    exit();
}

// Check if session exists and is available
$session_check = "SELECT id, max_participants, status FROM live_sessions WHERE id = ? AND status = 'scheduled'";
$stmt = mysqli_prepare($conn, $session_check);
mysqli_stmt_bind_param($stmt, "i", $session_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$session = mysqli_fetch_assoc($result);

if (!$session) {
    echo json_encode(['success' => false, 'message' => 'Session not found or not available for registration']);
    exit();
}

// Check current participant count
$count_query = "SELECT COUNT(*) as count FROM session_participants WHERE session_id = ?";
$stmt = mysqli_prepare($conn, $count_query);
mysqli_stmt_bind_param($stmt, "i", $session_id);
mysqli_stmt_execute($stmt);
$count_result = mysqli_stmt_get_result($stmt);
$count = mysqli_fetch_assoc($count_result)['count'];

if ($count >= $session['max_participants']) {
    echo json_encode(['success' => false, 'message' => 'Session is full']);
    exit();
}

// Check if user is already registered
$check_registration = "SELECT id FROM session_participants WHERE session_id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $check_registration);
mysqli_stmt_bind_param($stmt, "ii", $session_id, $user_id);
mysqli_stmt_execute($stmt);
$registration_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($registration_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'You are already registered for this session']);
    exit();
}

// Register user for session
$insert_query = "INSERT INTO session_participants (session_id, user_id) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $insert_query);
mysqli_stmt_bind_param($stmt, "ii", $session_id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Successfully registered for the session']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error registering for session']);
}
?>
