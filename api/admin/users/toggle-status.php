<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid user ID required"]);
    exit;
}

// Prevent self-deactivation
if ($id === getCurrentUserId()) {
    http_response_code(400);
    echo json_encode(["error" => "Cannot deactivate your own account"]);
    exit;
}

$sql = "UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Get new status
    $result = $conn->query("SELECT status FROM users WHERE id = $id");
    $newStatus = $result->fetch_assoc()['status'];
    
    echo json_encode([
        "success" => true,
        "message" => "User status updated",
        "new_status" => $newStatus
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
}