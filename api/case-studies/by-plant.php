<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$plant_id = isset($_GET['plant_id']) ? (int)$_GET['plant_id'] : 0;
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';

if ($plant_id <= 0 && empty($slug)) {
    http_response_code(400);
    echo json_encode(["error" => "Plant ID or slug required"]);
    exit;
}

$where = $plant_id > 0 ? "p.id = ?" : "p.slug = ?";
$param = $plant_id > 0 ? $plant_id : $slug;
$type = $plant_id > 0 ? "i" : "s";

$sql = "SELECT cs.*, u.name as submitter_name 
        FROM case_studies cs 
        LEFT JOIN plants p ON cs.plant_id = p.id 
        LEFT JOIN users u ON cs.user_id = u.id 
        WHERE $where AND cs.status = 'approved' 
        ORDER BY cs.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($type, $param);
$stmt->execute();
$result = $stmt->get_result();

$caseStudies = [];
while ($row = $result->fetch_assoc()) {
    $caseStudies[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $caseStudies
]);