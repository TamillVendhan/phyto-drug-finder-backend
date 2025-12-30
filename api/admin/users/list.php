<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';

requireAdmin();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$offset = ($page - 1) * $limit;
$role = isset($_GET['role']) ? $conn->real_escape_string($_GET['role']) : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$where = "1=1";
if (!empty($role)) $where .= " AND role = '$role'";
if (!empty($search)) $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";

$countSql = "SELECT COUNT(*) as total FROM users WHERE $where";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'];

$sql = "SELECT id, name, email, role, status, created_at, last_login,
        (SELECT COUNT(*) FROM case_studies WHERE user_id = users.id) as case_studies_count,
        (SELECT COUNT(*) FROM images WHERE user_id = users.id) as images_count
        FROM users 
        WHERE $where 
        ORDER BY created_at DESC 
        LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);

$users = [];
while ($row = $result->fetch_assoc()) {
    unset($row['password']); // Never expose password
    $users[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $users,
    "pagination" => [
        "page" => $page,
        "limit" => $limit,
        "total" => (int)$total,
        "pages" => ceil($total / $limit)
    ]
]);