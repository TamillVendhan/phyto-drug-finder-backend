<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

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
    echo json_encode(["error" => "Valid case study ID required"]);
    exit;
}

$sql = "UPDATE case_studies SET status = 'approved', approved_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Log activity
    $admin_id = getCurrentUserId();
    $log_sql = "INSERT INTO activity_log (user_id, action, details, created_at) VALUES (?, 'approve_case_study', ?, NOW())";
    $log_stmt = $conn->prepare($log_sql);
    $details = json_encode(['case_study_id' => $id]);
    $log_stmt->bind_param("is", $admin_id, $details);
    $log_stmt->execute();
    
    echo json_encode([
        "success" => true,
        "message" => "Case study approved successfully"
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Case study not found or already processed"]);
}