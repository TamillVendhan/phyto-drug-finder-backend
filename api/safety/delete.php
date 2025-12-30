<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$plantId = $data['plant_id'] ?? $_GET['plant_id'] ?? null;

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("DELETE FROM safety_info WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);

if ($stmt->execute()) {
    logActivity($conn, 'safety_delete', 'safety_info', $plantId);
    successResponse(null, 'Safety information deleted successfully');
} else {
    errorResponse('Failed to delete safety information');
}