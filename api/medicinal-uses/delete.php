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
    errorResponse('Medicinal use ID is required');
}

$stmt = $conn->prepare("DELETE FROM medicinal_uses WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    logActivity($conn, 'medicinal_use_delete', 'medicinal_uses', $id);
    successResponse(null, 'Medicinal use deleted successfully');
} else {
    errorResponse('Failed to delete medicinal use');
}