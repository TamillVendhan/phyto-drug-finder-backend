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
$growthStages = sanitizeInput($data['growth_stages'] ?? '');
$bestSeason = sanitizeInput($data['best_season'] ?? '');
$soilType = sanitizeInput($data['soil_type'] ?? '');
$climate = sanitizeInput($data['climate'] ?? '');
$altitudeRange = sanitizeInput($data['altitude_range'] ?? '');
$waterRequirement = sanitizeInput($data['water_requirement'] ?? '');
$sunlight = sanitizeInput($data['sunlight'] ?? '');
$propagationMethod = sanitizeInput($data['propagation_method'] ?? '');
$growthDuration = sanitizeInput($data['growth_duration'] ?? '');
$regions = $data['regions'] ?? [];

if (!$plantId) {
    errorResponse('Plant ID is required');
}

// Check if exists
$stmt = $conn->prepare("SELECT id FROM ecology WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;

if ($exists) {
    $stmt = $conn->prepare("
        UPDATE ecology SET 
            growth_stages = ?, best_season = ?, soil_type = ?, climate = ?,
            altitude_range = ?, water_requirement = ?, sunlight = ?, 
            propagation_method = ?, growth_duration = ?
        WHERE plant_id = ?
    ");
    $stmt->bind_param("sssssssssi", $growthStages, $bestSeason, $soilType, $climate, $altitudeRange, $waterRequirement, $sunlight, $propagationMethod, $growthDuration, $plantId);
} else {
    $stmt = $conn->prepare("
        INSERT INTO ecology (plant_id, growth_stages, best_season, soil_type, climate, altitude_range, water_requirement, sunlight, propagation_method, growth_duration)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isssssssss", $plantId, $growthStages, $bestSeason, $soilType, $climate, $altitudeRange, $waterRequirement, $sunlight, $propagationMethod, $growthDuration);
}

if (!$stmt->execute()) {
    errorResponse('Failed to save ecology data');
}

// Handle regions
$conn->query("DELETE FROM plant_regions WHERE plant_id = $plantId");

if (!empty($regions)) {
    $insertStmt = $conn->prepare("INSERT INTO plant_regions (plant_id, region_id, native, abundance) VALUES (?, ?, ?, ?)");
    foreach ($regions as $region) {
        $regionId = $region['region_id'];
        $native = $region['native'] ? 1 : 0;
        $abundance = $region['abundance'] ?? 'moderate';
        $insertStmt->bind_param("iiis", $plantId, $regionId, $native, $abundance);
        $insertStmt->execute();
    }
}

logActivity($conn, 'ecology_save', 'ecology', $plantId);
successResponse(null, 'Ecology data saved successfully');