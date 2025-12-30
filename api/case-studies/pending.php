<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$sql = "SELECT cs.*, p.common_name as plant_name, p.slug as plant_slug, 
        u.name as submitter_name, u.email as submitter_email 
        FROM case_studies cs 
        LEFT JOIN plants p ON cs.plant_id = p.id 
        LEFT JOIN users u ON cs.user_id = u.id 
        WHERE cs.status = 'pending' 
        ORDER BY cs.created_at ASC";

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