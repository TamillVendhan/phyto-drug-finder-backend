<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid image ID required"]);
    exit;
}

$sql = "SELECT i.*, p.common_name as plant_name, p.slug as plant_slug, u.name as uploader_name 
        FROM images i 
        LEFT JOIN plants p ON i.plant_id = p.id 
        LEFT JOIN users u ON i.user_id = u.id 
        WHERE i.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Image not found"]);
    exit;
}

echo json_encode([
    "success" => true,
    "data" => $result->fetch_assoc()
]);