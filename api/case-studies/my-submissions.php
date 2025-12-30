<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireLogin();

$user_id = getCurrentUserId();

$sql = "SELECT cs.*, p.common_name as plant_name, p.slug as plant_slug 
        FROM case_studies cs 
        LEFT JOIN plants p ON cs.plant_id = p.id 
        WHERE cs.user_id = ? 
        ORDER BY cs.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$submissions = [];
while ($row = $result->fetch_assoc()) {
    $submissions[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $submissions
]);