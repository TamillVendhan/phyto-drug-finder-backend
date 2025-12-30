<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$stats = [];

// Total approved
$result = $conn->query("SELECT COUNT(*) as count FROM case_studies WHERE status = 'approved'");
$stats['total_approved'] = (int)$result->fetch_assoc()['count'];

// Total pending
$result = $conn->query("SELECT COUNT(*) as count FROM case_studies WHERE status = 'pending'");
$stats['total_pending'] = (int)$result->fetch_assoc()['count'];

// By plant (top 5)
$result = $conn->query("SELECT p.common_name, COUNT(cs.id) as count 
                        FROM case_studies cs 
                        JOIN plants p ON cs.plant_id = p.id 
                        WHERE cs.status = 'approved' 
                        GROUP BY cs.plant_id 
                        ORDER BY count DESC LIMIT 5");
$stats['by_plant'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['by_plant'][] = $row;
}

// Recent submissions
$result = $conn->query("SELECT cs.title, cs.author_name, cs.created_at, p.common_name as plant_name 
                        FROM case_studies cs 
                        LEFT JOIN plants p ON cs.plant_id = p.id 
                        WHERE cs.status = 'approved' 
                        ORDER BY cs.created_at DESC LIMIT 5");
$stats['recent'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['recent'][] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $stats
]);