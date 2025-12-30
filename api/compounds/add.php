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

$name = sanitizeInput($data['name'] ?? '');
$chemicalClass = sanitizeInput($data['chemical_class'] ?? '');
$molecularFormula = sanitizeInput($data['molecular_formula'] ?? '');
$molecularWeight = $data['molecular_weight'] ?? null;
$activity = sanitizeInput($data['activity'] ?? '');
$description = sanitizeInput($data['description'] ?? '');
$pubchemId = sanitizeInput($data['pubchem_id'] ?? '');

if (empty($name)) {
    errorResponse('Compound name is required');
}

$stmt = $conn->prepare("
    INSERT INTO compounds (name, chemical_class, molecular_formula, molecular_weight, activity, description, pubchem_id)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sssdsss", $name, $chemicalClass, $molecularFormula, $molecularWeight, $activity, $description, $pubchemId);

if ($stmt->execute()) {
    $compoundId = $conn->insert_id;
    logActivity($conn, 'compound_add', 'compound', $compoundId, "Added compound: $name");
    successResponse(['id' => $compoundId], 'Compound added successfully');
} else {
    errorResponse('Failed to add compound');
}