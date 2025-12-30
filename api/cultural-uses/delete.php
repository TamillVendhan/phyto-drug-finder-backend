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
$id = $data['id'] ?? $_GET['id'] ?? null;

if (!$id) {
    errorResponse('Cultural use ID is required');
}

$stmt = $conn->prepare("DELETE FROM cultural_uses WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    logActivity($conn, 'cultural_use_delete', 'cultural_uses', $id);
    successResponse(null, 'Cultural use deleted successfully');
} else {
    errorResponse('Failed to delete cultural use');
}