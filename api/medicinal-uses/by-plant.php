<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$plantId = $_GET['plant_id'] ?? null;

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("SELECT * FROM medicinal_uses WHERE plant_id = ? ORDER BY evidence_level DESC");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$result = $stmt->get_result();

$uses = [];
while ($row = $result->fetch_assoc()) {
    $uses[] = $row;
}

jsonResponse(['success' => true, 'medicinal_uses' => $uses]);