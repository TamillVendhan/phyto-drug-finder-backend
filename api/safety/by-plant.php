<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$plantId = $_GET['plant_id'] ?? null;

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("SELECT * FROM safety_info WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$result = $stmt->get_result();

$safety = $result->fetch_assoc();

if (!$safety) {
    jsonResponse([
        'success' => true, 
        'safety' => null,
        'message' => 'No safety information available'
    ]);
}

jsonResponse(['success' => true, 'safety' => $safety]);