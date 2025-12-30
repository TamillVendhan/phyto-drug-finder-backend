<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? null;
if (!$id) {
    errorResponse('Cultural use ID is required');
}

$systemType = sanitizeInput($data['system_type'] ?? '');
$description = sanitizeInput($data['description'] ?? '');
$historicalReference = sanitizeInput($data['historical_reference'] ?? '');
$ritualsCeremonies = sanitizeInput($data['rituals_ceremonies'] ?? '');

$stmt = $conn->prepare("
    UPDATE cultural_uses SET 
        system_type = ?, description = ?, historical_reference = ?, rituals_ceremonies = ?
    WHERE id = ?
");
$stmt->bind_param("ssssi", $systemType, $description, $historicalReference, $ritualsCeremonies, $id);

if ($stmt->execute()) {
    logActivity($conn, 'cultural_use_update', 'cultural_uses', $id);
    successResponse(null, 'Cultural use updated successfully');
} else {
    errorResponse('Failed to update cultural use');
}