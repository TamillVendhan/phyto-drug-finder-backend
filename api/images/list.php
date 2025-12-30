<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$offset = ($page - 1) * $limit;

$countResult = $conn->query("SELECT COUNT(*) as total FROM images WHERE status = 'approved'");
$total = $countResult->fetch_assoc()['total'];

$sql = "SELECT i.*, p.common_name as plant_name, p.slug as plant_slug, u.name as uploader_name 
        FROM images i 
        LEFT JOIN plants p ON i.plant_id = p.id 
        LEFT JOIN users u ON i.user_id = u.id 
        WHERE i.status = 'approved' 
        ORDER BY i.created_at DESC 
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $images,
    "pagination" => [
        "page" => $page,
        "limit" => $limit,
        "total" => (int)$total,
        "pages" => ceil($total / $limit)
    ]
]);