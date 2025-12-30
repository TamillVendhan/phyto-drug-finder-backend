<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$page = $_GET['page'] ?? 1;
$limit = $_GET['limit'] ?? 20;
$search = $_GET['search'] ?? '';
$family = $_GET['family'] ?? '';
$status = $_GET['status'] ?? 'active';

$pagination = paginate($page, $limit);

$where = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $where .= " AND (common_name LIKE ? OR scientific_name LIKE ?)";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if (!empty($family)) {
    $where .= " AND family = ?";
    $params[] = $family;
    $types .= "s";
}

if (!empty($status)) {
    $where .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM plants $where";
$stmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];

// Get plants
$query = "SELECT id, common_name, scientific_name, slug, kingdom, family, genus, species, 
          description, featured, image_url, status, created_at 
          FROM plants $where 
          ORDER BY common_name ASC 
          LIMIT ? OFFSET ?";

$params[] = $pagination['limit'];
$params[] = $pagination['offset'];
$types .= "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$plants = [];
while ($row = $result->fetch_assoc()) {
    $plants[] = $row;
}

jsonResponse([
    'success' => true,
    'plants' => $plants,
    'pagination' => [
        'page' => $pagination['page'],
        'limit' => $pagination['limit'],
        'total' => $total,
        'pages' => ceil($total / $pagination['limit'])
    ]
]);