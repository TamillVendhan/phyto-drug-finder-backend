<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireLogin();

$user_id = getCurrentUserId();

$sql = "SELECT i.*, p.common_name as plant_name, p.slug as plant_slug 
        FROM images i 
        LEFT JOIN plants p ON i.plant_id = p.id 
        WHERE i.user_id = ? 
        ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$uploads = [];
while ($row = $result->fetch_assoc()) {
    $uploads[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $uploads
]);