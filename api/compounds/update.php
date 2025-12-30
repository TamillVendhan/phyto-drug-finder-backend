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
    errorResponse('Compound ID is required');
}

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
    UPDATE compounds SET 
        name = ?, chemical_class = ?, molecular_formula = ?, molecular_weight = ?, 
        activity = ?, description = ?, pubchem_id = ?
    WHERE id = ?
");
$stmt->bind_param("sssdsssi", $name, $chemicalClass, $molecularFormula, $molecularWeight, $activity, $description, $pubchemId, $id);

if ($stmt->execute()) {
    logActivity($conn, 'compound_update', 'compound', $id, "Updated compound: $name");
    successResponse(null, 'Compound updated successfully');
} else {
    errorResponse('Failed to update compound');
}