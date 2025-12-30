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

$plantId = $data['plant_id'] ?? null;
$compoundId = $data['compound_id'] ?? null;

if (!$plantId || !$compoundId) {
    errorResponse('Plant ID and Compound ID are required');
}

$stmt = $conn->prepare("DELETE FROM plant_compounds WHERE plant_id = ? AND compound_id = ?");
$stmt->bind_param("ii", $plantId, $compoundId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        logActivity($conn, 'compound_unlink', 'plant_compounds', null);
        successResponse(null, 'Compound unlinked from plant successfully');
    } else {
        errorResponse('Link not found', 404);
    }
} else {
    errorResponse('Failed to unlink compound');
}