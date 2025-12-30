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
    errorResponse('Medicinal use ID is required');
}

$traditionalUse = sanitizeInput($data['traditional_use'] ?? '');
$modernUse = sanitizeInput($data['modern_use'] ?? '');
$evidenceLevel = sanitizeInput($data['evidence_level'] ?? 'traditional');
$conditionTreated = sanitizeInput($data['condition_treated'] ?? '');
$preparationMethod = sanitizeInput($data['preparation_method'] ?? '');
$dosage = sanitizeInput($data['dosage'] ?? '');
$references = sanitizeInput($data['references_text'] ?? '');

$stmt = $conn->prepare("
    UPDATE medicinal_uses SET 
        traditional_use = ?, modern_use = ?, evidence_level = ?, condition_treated = ?,
        preparation_method = ?, dosage = ?, references_text = ?
    WHERE id = ?
");
$stmt->bind_param("sssssssi", $traditionalUse, $modernUse, $evidenceLevel, $conditionTreated, $preparationMethod, $dosage, $references, $id);

if ($stmt->execute()) {
    logActivity($conn, 'medicinal_use_update', 'medicinal_uses', $id);
    successResponse(null, 'Medicinal use updated successfully');
} else {
    errorResponse('Failed to update medicinal use');
}