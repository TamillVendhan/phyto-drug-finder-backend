<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$stats = [];

// Total
$result = $conn->query("SELECT COUNT(*) as count FROM feedback");
$stats['total'] = (int)$result->fetch_assoc()['count'];

// Unread
$result = $conn->query("SELECT COUNT(*) as count FROM feedback WHERE read_status = 0");
$stats['unread'] = (int)$result->fetch_assoc()['count'];

// By type
$result = $conn->query("SELECT type, COUNT(*) as count FROM feedback GROUP BY type ORDER BY count DESC");
$stats['by_type'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['by_type'][] = $row;
}

// By status
$result = $conn->query("SELECT status, COUNT(*) as count FROM feedback GROUP BY status");
$stats['by_status'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['by_status'][] = $row;
}

// Recent
$result = $conn->query("SELECT name, type, message, created_at FROM feedback ORDER BY created_at DESC LIMIT 5");
$stats['recent'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['recent'][] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $stats
]);