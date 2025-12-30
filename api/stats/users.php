<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$stats = [];

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['total'] = (int)$result->fetch_assoc()['count'];

// By role
$result = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$stats['by_role'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['by_role'][$row['role']] = (int)$row['count'];
}

// Active vs inactive
$result = $conn->query("SELECT status, COUNT(*) as count FROM users GROUP BY status");
$stats['by_status'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['by_status'][$row['status']] = (int)$row['count'];
}

// New registrations by month (last 6 months)
$result = $conn->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
                        FROM users 
                        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                        GROUP BY month 
                        ORDER BY month");
$stats['registrations_by_month'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['registrations_by_month'][] = $row;
}

// Top contributors
$result = $conn->query("SELECT u.id, u.name, u.email, 
                        (SELECT COUNT(*) FROM case_studies WHERE user_id = u.id AND status = 'approved') as case_studies,
                        (SELECT COUNT(*) FROM images WHERE user_id = u.id AND status = 'approved') as images
                        FROM users u 
                        HAVING case_studies > 0 OR images > 0
                        ORDER BY (case_studies + images) DESC 
                        LIMIT 10");
$stats['top_contributors'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['top_contributors'][] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $stats
]);