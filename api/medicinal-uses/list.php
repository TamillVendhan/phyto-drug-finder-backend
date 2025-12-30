<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$page = $_GET['page'] ?? 1;
$limit = $_GET['limit'] ?? 20;
$evidenceLevel = $_GET['evidence_level'] ?? '';

$pagination = paginate($page, $limit);

$where = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($evidenceLevel)) {
    $where .= " AND mu.evidence_level = ?";
    $params[] = $evidenceLevel;
    $types .= "s";
}

$query = "
    SELECT mu.*, p.common_name, p.scientific_name, p.slug as plant_slug
    FROM medicinal_uses mu
    JOIN plants p ON mu.plant_id = p.id
    $where
    ORDER BY mu.created_at DESC
    LIMIT ? OFFSET ?
";
$params[] = $pagination['limit'];
$params[] = $pagination['offset'];
$types .= "ii";

$stmt = $conn->prepare($query);
if (!empty($types)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$uses = [];
while ($row = $result->fetch_assoc()) {
    $uses[] = $row;
}

jsonResponse(['success' => true, 'medicinal_uses' => $uses]);