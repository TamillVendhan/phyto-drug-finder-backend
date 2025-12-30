<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireLogin();

$user_id = getCurrentUserId();

$sql = "SELECT b.*, p.common_name, p.scientific_name, p.slug, p.family, p.image 
        FROM bookmarks b 
        JOIN plants p ON b.plant_id = p.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookmarks = [];
while ($row = $result->fetch_assoc()) {
    $bookmarks[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $bookmarks
]);