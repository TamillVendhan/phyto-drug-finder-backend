<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid user ID required"]);
    exit;
}

$sql = "SELECT id, name, email, role, status, created_at, last_login FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
    exit;
}

$user = $result->fetch_assoc();

// Get user's submissions
$caseStudies = $conn->query("SELECT id, title, status, created_at FROM case_studies WHERE user_id = $id ORDER BY created_at DESC LIMIT 10");
$user['recent_case_studies'] = [];
while ($row = $caseStudies->fetch_assoc()) {
    $user['recent_case_studies'][] = $row;
}

$images = $conn->query("SELECT id, caption, category, status, created_at FROM images WHERE user_id = $id ORDER BY created_at DESC LIMIT 10");
$user['recent_images'] = [];
while ($row = $images->fetch_assoc()) {
    $user['recent_images'][] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $user
]);