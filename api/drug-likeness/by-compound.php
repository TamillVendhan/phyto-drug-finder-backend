<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$compoundId = $_GET['compound_id'] ?? null;

if (!$compoundId) {
    errorResponse('Compound ID is required');
}

$stmt = $conn->prepare("SELECT * FROM drug_likeness WHERE compound_id = ?");
$stmt->bind_param("i", $compoundId);
$stmt->execute();
$result = $stmt->get_result();

$drugLikeness = $result->fetch_assoc();

jsonResponse(['success' => true, 'drug_likeness' => $drugLikeness]);