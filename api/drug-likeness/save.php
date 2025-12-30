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

$compoundId = $data['compound_id'] ?? null;
$plantId = $data['plant_id'] ?? null;
$molecularWeight = $data['molecular_weight'] ?? null;
$hBondDonors = $data['h_bond_donors'] ?? null;
$hBondAcceptors = $data['h_bond_acceptors'] ?? null;
$logP = $data['log_p'] ?? null;
$lipinskiPass = isset($data['lipinski_pass']) ? ($data['lipinski_pass'] ? 1 : 0) : 1;
$absorption = sanitizeInput($data['absorption'] ?? 'unknown');
$distribution = sanitizeInput($data['distribution'] ?? '');
$metabolism = sanitizeInput($data['metabolism'] ?? '');
$excretion = sanitizeInput($data['excretion'] ?? '');
$toxicityRisk = sanitizeInput($data['toxicity_risk'] ?? 'unknown');
$bioavailability = sanitizeInput($data['bioavailability'] ?? '');
$notes = sanitizeInput($data['notes'] ?? '');

if (!$compoundId && !$plantId) {
    errorResponse('Compound ID or Plant ID is required');
}

// Check if exists
$where = "";
if ($compoundId) {
    $where = "compound_id = $compoundId";
} else {
    $where = "plant_id = $plantId AND compound_id IS NULL";
}

$result = $conn->query("SELECT id FROM drug_likeness WHERE $where");
$existingId = $result->num_rows > 0 ? $result->fetch_assoc()['id'] : null;

if ($existingId) {
    $stmt = $conn->prepare("
        UPDATE drug_likeness SET 
            molecular_weight = ?, h_bond_donors = ?, h_bond_acceptors = ?, log_p = ?,
            lipinski_pass = ?, absorption = ?, distribution = ?, metabolism = ?,
            excretion = ?, toxicity_risk = ?, bioavailability = ?, notes = ?
        WHERE id = ?
    ");
    $stmt->bind_param("diidisssssssi", $molecularWeight, $hBondDonors, $hBondAcceptors, $logP, $lipinskiPass, $absorption, $distribution, $metabolism, $excretion, $toxicityRisk, $bioavailability, $notes, $existingId);
} else {
    $stmt = $conn->prepare("
        INSERT INTO drug_likeness (compound_id, plant_id, molecular_weight, h_bond_donors, h_bond_acceptors, log_p, lipinski_pass, absorption, distribution, metabolism, excretion, toxicity_risk, bioavailability, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iidiidissssss", $compoundId, $plantId, $molecularWeight, $hBondDonors, $hBondAcceptors, $logP, $lipinskiPass, $absorption, $distribution, $metabolism, $excretion, $toxicityRisk, $bioavailability, $notes);
}

if ($stmt->execute()) {
    logActivity($conn, 'drug_likeness_save', 'drug_likeness', $existingId ?? $conn->insert_id);
    successResponse(null, 'Drug likeness data saved successfully');
} else {
    errorResponse('Failed to save drug likeness data');
}