<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid feedback ID required"]);
    exit;
}

$sql = "SELECT f.*, p.common_name as plant_name, p.slug as plant_slug 
        FROM feedback f 
        LEFT JOIN plants p ON f.plant_id = p.id 
        WHERE f.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Feedback not found"]);
    exit;
}

// Mark as read
$conn->query("UPDATE feedback SET read_status = 1 WHERE id = $id");

echo json_encode([
    "success" => true,
    "data" => $result->fetch_assoc()
]);