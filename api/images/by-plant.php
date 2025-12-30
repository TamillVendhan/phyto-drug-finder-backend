<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$plant_id = isset($_GET['plant_id']) ? (int)$_GET['plant_id'] : 0;
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';

if ($plant_id <= 0 && empty($slug)) {
    http_response_code(400);
    echo json_encode(["error" => "Plant ID or slug required"]);
    exit;
}

if ($plant_id > 0) {
    $sql = "SELECT i.*, u.name as uploader_name 
            FROM images i 
            LEFT JOIN users u ON i.user_id = u.id 
            WHERE i.plant_id = ? AND i.status = 'approved' 
            ORDER BY i.category, i.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $plant_id);
} else {
    $sql = "SELECT i.*, u.name as uploader_name 
            FROM images i 
            LEFT JOIN plants p ON i.plant_id = p.id 
            LEFT JOIN users u ON i.user_id = u.id 
            WHERE p.slug = ? AND i.status = 'approved' 
            ORDER BY i.category, i.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $slug);
}

$stmt->execute();
$result = $stmt->get_result();

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $images
]);