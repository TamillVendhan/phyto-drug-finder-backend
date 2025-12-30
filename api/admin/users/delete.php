<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';

requireAdmin();

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid user ID required"]);
    exit;
}

// Prevent self-deletion
if ($id === getCurrentUserId()) {
    http_response_code(400);
    echo json_encode(["error" => "Cannot delete your own account"]);
    exit;
}

// Check if user exists
$check = $conn->query("SELECT id FROM users WHERE id = $id");
if ($check->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
    exit;
}

// Delete user's content (optional - you might want to keep it)
// $conn->query("DELETE FROM case_studies WHERE user_id = $id");
// $conn->query("DELETE FROM images WHERE user_id = $id");
// $conn->query("DELETE FROM bookmarks WHERE user_id = $id");

// Alternatively, anonymize the content
$conn->query("UPDATE case_studies SET user_id = NULL WHERE user_id = $id");
$conn->query("UPDATE images SET user_id = NULL WHERE user_id = $id");

$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode([
        "success" => true,
        "message" => "User deleted successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to delete user"]);
}