<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$limit = $_GET['limit'] ?? 6;

$stmt = $conn->prepare("
    SELECT id, common_name, scientific_name, slug, family, description, image_url 
    FROM plants 
    WHERE featured = 1 AND status = 'active' 
    ORDER BY RAND() 
    LIMIT ?
");
$stmt->bind_param("i", $limit);
$stmt->execute();
$result = $stmt->get_result();

$plants = [];
while ($row = $result->fetch_assoc()) {
    // Get compound count
    $countStmt = $conn->prepare("SELECT COUNT(*) as count FROM plant_compounds WHERE plant_id = ?");
    $countStmt->bind_param("i", $row['id']);
    $countStmt->execute();
    $row['compound_count'] = $countStmt->get_result()->fetch_assoc()['count'];
    
    $plants[] = $row;
}

jsonResponse(['success' => true, 'plants' => $plants]);