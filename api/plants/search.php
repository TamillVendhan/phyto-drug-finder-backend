<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$query = $_GET['q'] ?? '';
$limit = $_GET['limit'] ?? 10;

if (strlen($query) < 2) {
    jsonResponse(['success' => true, 'results' => []]);
}

$searchTerm = "%{$query}%";

$stmt = $conn->prepare("
    SELECT id, common_name, scientific_name, slug, family, image_url 
    FROM plants 
    WHERE status = 'active' 
    AND (common_name LIKE ? OR scientific_name LIKE ? OR family LIKE ?)
    ORDER BY 
        CASE 
            WHEN common_name LIKE ? THEN 1
            WHEN scientific_name LIKE ? THEN 2
            ELSE 3
        END
    LIMIT ?
");
$stmt->bind_param("sssssi", $searchTerm, $searchTerm, $searchTerm, $query . '%', $query . '%', $limit);
$stmt->execute();
$result = $stmt->get_result();

$plants = [];
while ($row = $result->fetch_assoc()) {
    $plants[] = $row;
}

jsonResponse(['success' => true, 'results' => $plants]);