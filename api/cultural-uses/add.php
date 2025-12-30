<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$plantId = $data['plant_id'] ?? null;
$systemType = sanitizeInput($data['system_type'] ?? '');
$description = sanitizeInput($data['description'] ?? '');
$historicalReference = sanitizeInput($data['historical_reference'] ?? '');
$ritualsCeremonies = sanitizeInput($data['rituals_ceremonies'] ?? '');

if (!$plantId || !$systemType || !$description) {
    errorResponse('Plant ID, system type, and description are required');
}

$stmt = $conn->prepare("
    INSERT INTO cultural_uses (plant_id, system_type, description, historical_reference, rituals_ceremonies)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("issss", $plantId, $systemType, $description, $historicalReference, $ritualsCeremonies);

if ($stmt->execute()) {
    logActivity($conn, 'cultural_use_add', 'cultural_uses', $conn->insert_id);
    successResponse(['id' => $conn->insert_id], 'Cultural use added successfully');
} else {
    errorResponse('Failed to add cultural use');
}