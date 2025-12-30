<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$plantId = $_GET['plant_id'] ?? null;

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("SELECT * FROM cultural_uses WHERE plant_id = ? ORDER BY system_type");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$result = $stmt->get_result();

$uses = [];
while ($row = $result->fetch_assoc()) {
    $uses[] = $row;
}

jsonResponse(['success' => true, 'cultural_uses' => $uses]);