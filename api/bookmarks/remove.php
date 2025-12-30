<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$user_id = getCurrentUserId();
$plant_id = isset($data['plant_id']) ? (int)$data['plant_id'] : 0;

if ($plant_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid plant ID required"]);
    exit;
}

$sql = "DELETE FROM bookmarks WHERE user_id = ? AND plant_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $plant_id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Bookmark removed"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to remove bookmark"]);
}