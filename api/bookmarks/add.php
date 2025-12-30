<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = getCurrentUserId();
$plant_id = isset($data['plant_id']) ? (int)$data['plant_id'] : 0;

if ($plant_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid plant ID required"]);
    exit;
}

// Check if already bookmarked
$check = $conn->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND plant_id = ?");
$check->bind_param("ii", $user_id, $plant_id);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode([
        "success" => true,
        "message" => "Already bookmarked"
    ]);
    exit;
}

$sql = "INSERT INTO bookmarks (user_id, plant_id, created_at) VALUES (?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $plant_id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Plant bookmarked successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to bookmark"]);
}