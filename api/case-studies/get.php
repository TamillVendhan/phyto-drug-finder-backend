<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid case study ID required"]);
    exit;
}

$sql = "SELECT cs.*, p.common_name as plant_name, p.scientific_name, p.slug as plant_slug, 
        u.name as submitter_name, u.email as submitter_email 
        FROM case_studies cs 
        LEFT JOIN plants p ON cs.plant_id = p.id 
        LEFT JOIN users u ON cs.user_id = u.id 
        WHERE cs.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Case study not found"]);
    exit;
}

$caseStudy = $result->fetch_assoc();

echo json_encode([
    "success" => true,
    "data" => $caseStudy
]);