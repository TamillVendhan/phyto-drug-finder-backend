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
$humanSafe = sanitizeInput($data['human_safe'] ?? 'unknown');
$animalSafe = sanitizeInput($data['animal_safe'] ?? 'unknown');
$toxicDosage = sanitizeInput($data['toxic_dosage'] ?? '');
$pregnancyWarning = sanitizeInput($data['pregnancy_warning'] ?? '');
$contraindications = sanitizeInput($data['contraindications'] ?? '');
$sideEffects = sanitizeInput($data['side_effects'] ?? '');
$drugInteractions = sanitizeInput($data['drug_interactions'] ?? '');
$notes = sanitizeInput($data['notes'] ?? '');

if (!$plantId) {
    errorResponse('Plant ID is required');
}

// Check if exists
$stmt = $conn->prepare("SELECT id FROM safety_info WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;

if ($exists) {
    $stmt = $conn->prepare("
        UPDATE safety_info SET 
            human_safe = ?, animal_safe = ?, toxic_dosage = ?, pregnancy_warning = ?,
            contraindications = ?, side_effects = ?, drug_interactions = ?, notes = ?
        WHERE plant_id = ?
    ");
    $stmt->bind_param("ssssssssi", $humanSafe, $animalSafe, $toxicDosage, $pregnancyWarning, $contraindications, $sideEffects, $drugInteractions, $notes, $plantId);
} else {
    $stmt = $conn->prepare("
        INSERT INTO safety_info (plant_id, human_safe, animal_safe, toxic_dosage, pregnancy_warning, contraindications, side_effects, drug_interactions, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("issssssss", $plantId, $humanSafe, $animalSafe, $toxicDosage, $pregnancyWarning, $contraindications, $sideEffects, $drugInteractions, $notes);
}

if ($stmt->execute()) {
    logActivity($conn, 'safety_save', 'safety_info', $plantId);
    successResponse(null, 'Safety information saved successfully');
} else {
    errorResponse('Failed to save safety information');
}