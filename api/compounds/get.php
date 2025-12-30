<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    errorResponse('Compound ID is required');
}

$stmt = $conn->prepare("SELECT * FROM compounds WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    errorResponse('Compound not found', 404);
}

$compound = $result->fetch_assoc();

// Get plants containing this compound
$stmt = $conn->prepare("
    SELECT p.id, p.common_name, p.scientific_name, p.slug, pc.concentration, pc.plant_part
    FROM plants p
    JOIN plant_compounds pc ON p.id = pc.plant_id
    WHERE pc.compound_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$compound['plants'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get drug likeness data
$stmt = $conn->prepare("SELECT * FROM drug_likeness WHERE compound_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$compound['drug_likeness'] = $stmt->get_result()->fetch_assoc();

jsonResponse(['success' => true, 'compound' => $compound]);