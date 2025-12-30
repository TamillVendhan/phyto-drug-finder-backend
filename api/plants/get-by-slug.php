<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$slug = $_GET['slug'] ?? null;

if (!$slug) {
    errorResponse('Plant slug is required');
}

$stmt = $conn->prepare("SELECT * FROM plants WHERE slug = ? AND status = 'active'");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    errorResponse('Plant not found', 404);
}

$plant = $result->fetch_assoc();
$plantId = $plant['id'];

// Get compounds
$stmt = $conn->prepare("
    SELECT c.*, pc.concentration, pc.plant_part, pc.extraction_method
    FROM compounds c 
    JOIN plant_compounds pc ON c.id = pc.compound_id 
    WHERE pc.plant_id = ?
");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['compounds'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get similar compounds from other plants
$stmt = $conn->prepare("
    SELECT DISTINCT c.name, c.activity, p.common_name as plant_name, p.slug as plant_slug
    FROM compounds c
    JOIN plant_compounds pc ON c.id = pc.compound_id
    JOIN plants p ON pc.plant_id = p.id
    WHERE c.activity IN (
        SELECT DISTINCT c2.activity 
        FROM compounds c2 
        JOIN plant_compounds pc2 ON c2.id = pc2.compound_id 
        WHERE pc2.plant_id = ?
    )
    AND pc.plant_id != ?
    LIMIT 10
");
$stmt->bind_param("ii", $plantId, $plantId);
$stmt->execute();
$plant['similar_compounds'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get medicinal uses
$stmt = $conn->prepare("SELECT * FROM medicinal_uses WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['medicinal_uses'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get safety info
$stmt = $conn->prepare("SELECT * FROM safety_info WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['safety'] = $stmt->get_result()->fetch_assoc();

// Get drug likeness
$stmt = $conn->prepare("SELECT * FROM drug_likeness WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['drug_likeness'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get ecology
$stmt = $conn->prepare("
    SELECT e.*, GROUP_CONCAT(r.name) as regions
    FROM ecology e
    LEFT JOIN plant_regions pr ON e.plant_id = pr.plant_id
    LEFT JOIN regions r ON pr.region_id = r.id
    WHERE e.plant_id = ?
    GROUP BY e.id
");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['ecology'] = $stmt->get_result()->fetch_assoc();

// Get cultural uses
$stmt = $conn->prepare("SELECT * FROM cultural_uses WHERE plant_id = ?");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['cultural_uses'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get approved images
$stmt = $conn->prepare("SELECT * FROM images WHERE plant_id = ? AND status = 'approved' ORDER BY category");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['images'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get case studies
$stmt = $conn->prepare("SELECT id, title, author_name, institution, abstract, created_at FROM case_studies WHERE plant_id = ? AND status = 'approved' LIMIT 5");
$stmt->bind_param("i", $plantId);
$stmt->execute();
$plant['case_studies'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

jsonResponse(['success' => true, 'plant' => $plant]);