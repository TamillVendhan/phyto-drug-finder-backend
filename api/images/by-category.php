<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

if (empty($category)) {
    http_response_code(400);
    echo json_encode(["error" => "Category required"]);
    exit;
}

$sql = "SELECT i.*, p.common_name as plant_name, p.slug as plant_slug, u.name as uploader_name 
        FROM images i 
        LEFT JOIN plants p ON i.plant_id = p.id 
        LEFT JOIN users u ON i.user_id = u.id 
        WHERE i.category = ? AND i.status = 'approved' 
        ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $images,
    "category" => $category
]);