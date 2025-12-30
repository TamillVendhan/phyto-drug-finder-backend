<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$type = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$offset = ($page - 1) * $limit;

$where = "1=1";
if (!empty($type)) $where .= " AND type = '$type'";
if (!empty($status)) $where .= " AND status = '$status'";

$countSql = "SELECT COUNT(*) as total FROM feedback WHERE $where";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'];

$sql = "SELECT f.*, p.common_name as plant_name 
        FROM feedback f 
        LEFT JOIN plants p ON f.plant_id = p.id 
        WHERE $where 
        ORDER BY f.read_status ASC, f.created_at DESC 
        LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);

$feedback = [];
while ($row = $result->fetch_assoc()) {
    $feedback[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $feedback,
    "pagination" => [
        "page" => $page,
        "limit" => $limit,
        "total" => (int)$total,
        "pages" => ceil($total / $limit)
    ]
]);