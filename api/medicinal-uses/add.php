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
$traditionalUse = sanitizeInput($data['traditional_use'] ?? '');
$modernUse = sanitizeInput($data['modern_use'] ?? '');
$evidenceLevel = sanitizeInput($data['evidence_level'] ?? 'traditional');
$conditionTreated = sanitizeInput($data['condition_treated'] ?? '');
$preparationMethod = sanitizeInput($data['preparation_method'] ?? '');
$dosage = sanitizeInput($data['dosage'] ?? '');
$references = sanitizeInput($data['references_text'] ?? '');

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("
    INSERT INTO medicinal_uses (plant_id, traditional_use, modern_use, evidence_level, condition_treated, preparation_method, dosage, references_text)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("isssssss", $plantId, $traditionalUse, $modernUse, $evidenceLevel, $conditionTreated, $preparationMethod, $dosage, $references);

if ($stmt->execute()) {
    logActivity($conn, 'medicinal_use_add', 'medicinal_uses', $conn->insert_id);
    successResponse(['id' => $conn->insert_id], 'Medicinal use added successfully');
} else {
    errorResponse('Failed to add medicinal use');
}