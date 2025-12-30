<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$sql = "SELECT f.*, p.common_name as plant_name 
        FROM feedback f 
        LEFT JOIN plants p ON f.plant_id = p.id 
        WHERE f.read_status = 0 
        ORDER BY f.created_at DESC";

$result = $conn->query($sql);

$unread = [];
while ($row = $result->fetch_assoc()) {
    $unread[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $unread,
    "count" => count($unread)
]);