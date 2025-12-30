<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$system = $_GET['system'] ?? null;

if (!$system) {
    errorResponse('System type is required');
}

$stmt = $conn->prepare("
    SELECT cu.*, p.common_name, p.scientific_name, p.slug as plant_slug
    FROM cultural_uses cu
    JOIN plants p ON cu.plant_id = p.id
    WHERE cu.system_type = ? AND p.status = 'active'
    ORDER BY p.common_name
");
$stmt->bind_param("s", $system);
$stmt->execute();
$result = $stmt->get_result();

$uses = [];
while ($row = $result->fetch_assoc()) {
    $uses[] = $row;
}

jsonResponse(['success' => true, 'system' => $system, 'cultural_uses' => $uses]);