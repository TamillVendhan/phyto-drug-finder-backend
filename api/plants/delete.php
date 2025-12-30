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
    errorResponse('Plant ID is required');
}

// Get plant name for logging
$stmt = $conn->prepare("SELECT common_name FROM plants WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$plant = $stmt->get_result()->fetch_assoc();

if (!$plant) {
    errorResponse('Plant not found', 404);
}

$stmt = $conn->prepare("DELETE FROM plants WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    logActivity($conn, 'plant_delete', 'plant', $id, "Deleted plant: " . $plant['common_name']);
    successResponse(null, 'Plant deleted successfully');
} else {
    errorResponse('Failed to delete plant');
}