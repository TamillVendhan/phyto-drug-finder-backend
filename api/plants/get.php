<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    errorResponse('Plant ID is required');
}

$stmt = $conn->prepare("SELECT * FROM plants WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    errorResponse('Plant not found', 404);
}

$plant = $result->fetch_assoc();

// Get compounds
$stmt = $conn->prepare("
    SELECT c.*, pc.concentration, pc.plant_part 
    FROM compounds c 
    JOIN plant_compounds pc ON c.id = pc.compound_id 
    WHERE pc.plant_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$compounds = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get medicinal uses
$stmt = $conn->prepare("SELECT * FROM medicinal_uses WHERE plant_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$medicinalUses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get safety info
$stmt = $conn->prepare("SELECT * FROM safety_info WHERE plant_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$safety = $stmt->get_result()->fetch_assoc();

// Get ecology
$stmt = $conn->prepare("SELECT * FROM ecology WHERE plant_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ecology = $stmt->get_result()->fetch_assoc();

// Get cultural uses
$stmt = $conn->prepare("SELECT * FROM cultural_uses WHERE plant_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$culturalUses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get images
$stmt = $conn->prepare("SELECT * FROM images WHERE plant_id = ? AND status = 'approved'");
$stmt->bind_param("i", $id);
$stmt->execute();
$images = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$plant['compounds'] = $compounds;
$plant['medicinal_uses'] = $medicinalUses;
$plant['safety'] = $safety;
$plant['ecology'] = $ecology;
$plant['cultural_uses'] = $culturalUses;
$plant['images'] = $images;

jsonResponse(['success' => true, 'plant' => $plant]);