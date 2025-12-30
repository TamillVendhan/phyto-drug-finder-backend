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
$role = isset($data['role']) ? trim($data['role']) : '';

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid user ID required"]);
    exit;
}

$validRoles = ['user', 'admin', 'moderator'];
if (!in_array($role, $validRoles)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid role"]);
    exit;
}

// Prevent self-demotion
if ($id === getCurrentUserId() && $role !== 'admin') {
    http_response_code(400);
    echo json_encode(["error" => "Cannot change your own role"]);
    exit;
}

$sql = "UPDATE users SET role = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $role, $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Log activity
    $admin_id = getCurrentUserId();
    $log_sql = "INSERT INTO activity_log (user_id, action, details, created_at) VALUES (?, 'update_user_role', ?, NOW())";
    $log_stmt = $conn->prepare($log_sql);
    $details = json_encode(['target_user_id' => $id, 'new_role' => $role]);
    $log_stmt->bind_param("is", $admin_id, $details);
    $log_stmt->execute();
    
    echo json_encode([
        "success" => true,
        "message" => "User role updated successfully"
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "User not found or role unchanged"]);
}