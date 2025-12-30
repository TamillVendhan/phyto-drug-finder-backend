<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$page = $_GET['page'] ?? 1;
$limit = $_GET['limit'] ?? 20;
$search = $_GET['search'] ?? '';
$activity = $_GET['activity'] ?? '';

$pagination = paginate($page, $limit);

$where = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $where .= " AND (name LIKE ? OR chemical_class LIKE ?)";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if (!empty($activity)) {
    $where .= " AND activity LIKE ?";
    $params[] = "%{$activity}%";
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM compounds $where";
$stmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];

// Get compounds
$query = "SELECT * FROM compounds $where ORDER BY name ASC LIMIT ? OFFSET ?";
$params[] = $pagination['limit'];
$params[] = $pagination['offset'];
$types .= "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$compounds = [];
while ($row = $result->fetch_assoc()) {
    // Get plant count
    $countStmt = $conn->prepare("SELECT COUNT(*) as count FROM plant_compounds WHERE compound_id = ?");
    $countStmt->bind_param("i", $row['id']);
    $countStmt->execute();
    $row['plant_count'] = $countStmt->get_result()->fetch_assoc()['count'];
    $compounds[] = $row;
}

jsonResponse([
    'success' => true,
    'compounds' => $compounds,
    'pagination' => [
        'page' => $pagination['page'],
        'limit' => $pagination['limit'],
        'total' => $total,
        'pages' => ceil($total / $pagination['limit'])
    ]
]);