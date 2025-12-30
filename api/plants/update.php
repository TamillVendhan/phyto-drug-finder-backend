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
    errorResponse('Plant ID is required');
}

$commonName = sanitizeInput($data['common_name'] ?? '');
$scientificName = sanitizeInput($data['scientific_name'] ?? '');
$kingdom = sanitizeInput($data['kingdom'] ?? 'Plantae');
$family = sanitizeInput($data['family'] ?? '');
$genus = sanitizeInput($data['genus'] ?? '');
$species = sanitizeInput($data['species'] ?? '');
$description = sanitizeInput($data['description'] ?? '');
$featured = isset($data['featured']) ? 1 : 0;
$imageUrl = sanitizeInput($data['image_url'] ?? '');
$status = sanitizeInput($data['status'] ?? 'active');

if (empty($commonName) || empty($scientificName)) {
    errorResponse('Common name and scientific name are required');
}

$stmt = $conn->prepare("
    UPDATE plants SET 
        common_name = ?, scientific_name = ?, kingdom = ?, family = ?, 
        genus = ?, species = ?, description = ?, featured = ?, image_url = ?, status = ?
    WHERE id = ?
");
$stmt->bind_param("sssssssisi", $commonName, $scientificName, $kingdom, $family, $genus, $species, $description, $featured, $imageUrl, $status, $id);

if ($stmt->execute()) {
    logActivity($conn, 'plant_update', 'plant', $id, "Updated plant: $commonName");
    successResponse(null, 'Plant updated successfully');
} else {
    errorResponse('Failed to update plant');
}