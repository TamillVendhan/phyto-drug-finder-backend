<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

$sql = "SELECT al.*, u.name as user_name, u.email as user_email 
        FROM activity_log al 
        LEFT JOIN users u ON al.user_id = u.id 
        ORDER BY al.created_at DESC 
        LIMIT ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $limit);
$stmt->execute();
$result = $stmt->get_result();

$activities = [];
while ($row = $result->fetch_assoc()) {
    $row['details'] = json_decode($row['details'], true);
    $activities[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $activities
]);