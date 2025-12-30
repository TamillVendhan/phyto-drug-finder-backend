<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';

$stats = [];

// Total plants
$result = $conn->query("SELECT COUNT(*) as count FROM plants WHERE status = 'active'");
$stats['plants'] = (int)$result->fetch_assoc()['count'];

// Total compounds
$result = $conn->query("SELECT COUNT(*) as count FROM compounds");
$stats['compounds'] = (int)$result->fetch_assoc()['count'];

// Total case studies
$result = $conn->query("SELECT COUNT(*) as count FROM case_studies WHERE status = 'approved'");
$stats['case_studies'] = (int)$result->fetch_assoc()['count'];

// Total images
$result = $conn->query("SELECT COUNT(*) as count FROM images WHERE status = 'approved'");
$stats['images'] = (int)$result->fetch_assoc()['count'];

// Plant families count
$result = $conn->query("SELECT COUNT(DISTINCT family) as count FROM plants WHERE status = 'active'");
$stats['families'] = (int)$result->fetch_assoc()['count'];

echo json_encode([
    "success" => true,
    "data" => $stats
]);