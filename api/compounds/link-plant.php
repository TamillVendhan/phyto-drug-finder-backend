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
$compoundId = $data['compound_id'] ?? null;
$concentration = sanitizeInput($data['concentration'] ?? '');
$plantPart = sanitizeInput($data['plant_part'] ?? '');
$extractionMethod = sanitizeInput($data['extraction_method'] ?? '');

if (!$plantId || !$compoundId) {
    errorResponse('Plant ID and Compound ID are required');
}

// Check if already linked
$stmt = $conn->prepare("SELECT id FROM plant_compounds WHERE plant_id = ? AND compound_id = ?");
$stmt->bind_param("ii", $plantId, $compoundId);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    errorResponse('This compound is already linked to this plant');
}

$stmt = $conn->prepare("
    INSERT INTO plant_compounds (plant_id, compound_id, concentration, plant_part, extraction_method)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("iisss", $plantId, $compoundId, $concentration, $plantPart, $extractionMethod);

if ($stmt->execute()) {
    logActivity($conn, 'compound_link', 'plant_compounds', $conn->insert_id);
    successResponse(null, 'Compound linked to plant successfully');
} else {
    errorResponse('Failed to link compound');
}