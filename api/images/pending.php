<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$sql = "SELECT i.*, p.common_name as plant_name, u.name as uploader_name, u.email as uploader_email 
        FROM images i 
        LEFT JOIN plants p ON i.plant_id = p.id 
        LEFT JOIN users u ON i.user_id = u.id 
        WHERE i.status = 'pending' 
        ORDER BY i.created_at ASC";

$result = $conn->query($sql);

$pending = [];
while ($row = $result->fetch_assoc()) {
    $pending[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $pending,
    "count" => count($pending)
]);