<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

if (!isLoggedIn()) {
    echo json_encode([
        "success" => true,
        "bookmarked" => false
    ]);
    exit;
}

$user_id = getCurrentUserId();
$plant_id = isset($_GET['plant_id']) ? (int)$_GET['plant_id'] : 0;

if ($plant_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid plant ID required"]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND plant_id = ?");
$stmt->bind_param("ii", $user_id, $plant_id);
$stmt->execute();
$result = $stmt->get_result();

echo json_encode([
    "success" => true,
    "bookmarked" => $result->num_rows > 0
]);