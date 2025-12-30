<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$plantId = $_GET['plant_id'] ?? null;

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("
    SELECT dl.*, c.name as compound_name, c.molecular_formula
    FROM drug_likeness dl
    LEFT JOIN compounds c ON dl.compound_id = c.id
    WHERE dl.plant_id = ?
");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

jsonResponse(['success' => true, 'drug_likeness' => $data]);