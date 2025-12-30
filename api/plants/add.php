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

$commonName = sanitizeInput($data['common_name'] ?? '');
$scientificName = sanitizeInput($data['scientific_name'] ?? '');
$kingdom = sanitizeInput($data['kingdom'] ?? 'Plantae');
$family = sanitizeInput($data['family'] ?? '');
$genus = sanitizeInput($data['genus'] ?? '');
$species = sanitizeInput($data['species'] ?? '');
$description = sanitizeInput($data['description'] ?? '');
$featured = isset($data['featured']) ? 1 : 0;
$imageUrl = sanitizeInput($data['image_url'] ?? '');

if (empty($commonName) || empty($scientificName)) {
    errorResponse('Common name and scientific name are required');
}

$slug = generateSlug($commonName);

// Check if slug exists
$stmt = $conn->prepare("SELECT id FROM plants WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    $slug = $slug . '-' . time();
}

$stmt = $conn->prepare("
    INSERT INTO plants (common_name, scientific_name, slug, kingdom, family, genus, species, description, featured, image_url, created_by)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssssssssis", $commonName, $scientificName, $slug, $kingdom, $family, $genus, $species, $description, $featured, $imageUrl, $_SESSION['user_id']);

if ($stmt->execute()) {
    $plantId = $conn->insert_id;
    logActivity($conn, 'plant_add', 'plant', $plantId, "Added plant: $commonName");
    successResponse(['id' => $plantId, 'slug' => $slug], 'Plant added successfully');
} else {
    errorResponse('Failed to add plant');
}