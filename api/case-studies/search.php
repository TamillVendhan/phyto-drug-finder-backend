<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$query = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

if (strlen($query) < 2) {
    http_response_code(400);
    echo json_encode(["error" => "Search query must be at least 2 characters"]);
    exit;
}

$searchTerm = "%$query%";

$sql = "SELECT cs.*, p.common_name as plant_name, p.slug as plant_slug, u.name as submitter_name 
        FROM case_studies cs 
        LEFT JOIN plants p ON cs.plant_id = p.id 
        LEFT JOIN users u ON cs.user_id = u.id 
        WHERE cs.status = 'approved' 
        AND (cs.title LIKE ? OR cs.author_name LIKE ? OR cs.institution LIKE ? OR cs.abstract LIKE ?)
        ORDER BY cs.created_at DESC 
        LIMIT 50";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$caseStudies = [];
while ($row = $result->fetch_assoc()) {
    $caseStudies[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $caseStudies,
    "query" => $query,
    "count" => count($caseStudies)
]);