<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Get total count
$countResult = $conn->query("SELECT COUNT(*) as total FROM case_studies WHERE status = 'approved'");
$total = $countResult->fetch_assoc()['total'];

$sql = "SELECT cs.*, p.common_name as plant_name, p.slug as plant_slug, u.name as submitter_name 
        FROM case_studies cs 
        LEFT JOIN plants p ON cs.plant_id = p.id 
        LEFT JOIN users u ON cs.user_id = u.id 
        WHERE cs.status = 'approved' 
        ORDER BY cs.created_at DESC 
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$caseStudies = [];
while ($row = $result->fetch_assoc()) {
    $caseStudies[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $caseStudies,
    "pagination" => [
        "page" => $page,
        "limit" => $limit,
        "total" => (int)$total,
        "pages" => ceil($total / $limit)
    ]
]);