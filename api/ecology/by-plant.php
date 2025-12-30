<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$plantId = $_GET['plant_id'] ?? null;

if (!$plantId) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("SELECT * FROM ecology WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$ecology = $stmt->get_result()->fetch_assoc();

// Get regions
$stmt = $conn->prepare("
    SELECT r.*, pr.native, pr.abundance
    FROM regions r
    JOIN plant_regions pr ON r.id = pr.region_id
    WHERE pr.plant_id = ?
");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$regions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if ($ecology) {
    $ecology['regions'] = $regions;
}

jsonResponse(['success' => true, 'ecology' => $ecology, 'regions' => $regions]);