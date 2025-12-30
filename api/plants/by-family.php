<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$family = $_GET['family'] ?? null;

if (!$family) {
    errorResponse('Family name is required');
}

$stmt = $conn->prepare("
    SELECT id, common_name, scientific_name, slug, genus, species, image_url, description 
    FROM plants 
    WHERE family = ? AND status = 'active'
    ORDER BY common_name ASC
");
$stmt->bind_param("s", $family);
$stmt->execute();
$result = $stmt->get_result();

$plants = [];
while ($row = $result->fetch_assoc()) {
    $plants[] = $row;
}

jsonResponse(['success' => true, 'family' => $family, 'plants' => $plants]);