<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$stats = [];

// Plants by family
$result = $conn->query("SELECT family, COUNT(*) as count FROM plants GROUP BY family ORDER BY count DESC LIMIT 10");
$stats['plants_by_family'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['plants_by_family'][] = $row;
}

// Compounds by activity
$result = $conn->query("SELECT activity, COUNT(*) as count FROM compounds GROUP BY activity ORDER BY count DESC LIMIT 10");
$stats['compounds_by_activity'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['compounds_by_activity'][] = $row;
}

// Case studies by plant
$result = $conn->query("SELECT p.common_name, COUNT(cs.id) as count 
                        FROM case_studies cs 
                        JOIN plants p ON cs.plant_id = p.id 
                        WHERE cs.status = 'approved'
                        GROUP BY cs.plant_id 
                        ORDER BY count DESC LIMIT 10");
$stats['case_studies_by_plant'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['case_studies_by_plant'][] = $row;
}

// Images by category
$result = $conn->query("SELECT category, COUNT(*) as count FROM images WHERE status = 'approved' GROUP BY category");
$stats['images_by_category'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['images_by_category'][] = $row;
}

// Content created last 30 days
$result = $conn->query("SELECT 
    (SELECT COUNT(*) FROM plants WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as plants,
    (SELECT COUNT(*) FROM compounds WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as compounds,
    (SELECT COUNT(*) FROM case_studies WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as case_studies,
    (SELECT COUNT(*) FROM images WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as images");
$stats['last_30_days'] = $result->fetch_assoc();

echo json_encode([
    "success" => true,
    "data" => $stats
]);