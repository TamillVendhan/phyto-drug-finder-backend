<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$regionId = $_GET['region_id'] ?? null;

if (!$regionId) {
    errorResponse('Region ID is required');
}

// Get region info
$stmt = $conn->prepare("SELECT * FROM regions WHERE id = ?");
$stmt->bind_param("i", $regionId);
$stmt->execute();
$region = $stmt->get_result()->fetch_assoc();

if (!$region) {
    errorResponse('Region not found', 404);
}

// Get plants in this region
$stmt = $conn->prepare("
    SELECT p.*, pr.native, pr.abundance
    FROM plants p
    JOIN plant_regions pr ON p.id = pr.plant_id
    WHERE pr.region_id = ? AND p.status = 'active'
    ORDER BY p.common_name
");
$stmt->bind_param("i", $regionId);
$stmt->execute();
$plants = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$region['plants'] = $plants;

jsonResponse(['success' => true, 'region' => $region]);