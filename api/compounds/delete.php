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
    errorResponse('Compound ID is required');
}

$stmt = $conn->prepare("SELECT name FROM compounds WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$compound = $stmt->get_result()->fetch_assoc();

if (!$compound) {
    errorResponse('Compound not found', 404);
}

$stmt = $conn->prepare("DELETE FROM compounds WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    logActivity($conn, 'compound_delete', 'compound', $id, "Deleted compound: " . $compound['name']);
    successResponse(null, 'Compound deleted successfully');
} else {
    errorResponse('Failed to delete compound');
}