<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$stats = [];

// Content counts
$result = $conn->query("SELECT COUNT(*) as count FROM plants");
$stats['total_plants'] = (int)$result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM compounds");
$stats['total_compounds'] = (int)$result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['total_users'] = (int)$result->fetch_assoc()['count'];

// Pending approvals
$result = $conn->query("SELECT COUNT(*) as count FROM case_studies WHERE status = 'pending'");
$stats['pending_case_studies'] = (int)$result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM images WHERE status = 'pending'");
$stats['pending_images'] = (int)$result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM feedback WHERE read_status = 0");
$stats['unread_feedback'] = (int)$result->fetch_assoc()['count'];

// Recent activity
$result = $conn->query("SELECT action, details, created_at FROM activity_log ORDER BY created_at DESC LIMIT 10");
$stats['recent_activity'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['recent_activity'][] = $row;
}

// New users this week
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$stats['new_users_week'] = (int)$result->fetch_assoc()['count'];

// New case studies this week
$result = $conn->query("SELECT COUNT(*) as count FROM case_studies WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$stats['new_case_studies_week'] = (int)$result->fetch_assoc()['count'];

echo json_encode([
    "success" => true,
    "data" => $stats
]);