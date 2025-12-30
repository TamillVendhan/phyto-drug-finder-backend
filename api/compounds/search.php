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
    SELECT id, name, chemical_class, activity, molecular_formula
    FROM compounds 
    WHERE name LIKE ? OR chemical_class LIKE ? OR activity LIKE ?
    ORDER BY name ASC
    LIMIT ?
");
$stmt->bind_param("sssi", $searchTerm, $searchTerm, $searchTerm, $limit);
$stmt->execute();
$result = $stmt->get_result();

$compounds = [];
while ($row = $result->fetch_assoc()) {
    $compounds[] = $row;
}

jsonResponse(['success' => true, 'results' => $compounds]);