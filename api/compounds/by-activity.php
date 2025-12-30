<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$activity = $_GET['activity'] ?? null;

if (!$activity) {
    errorResponse('Activity is required');
}

$stmt = $conn->prepare("
    SELECT c.*, 
           GROUP_CONCAT(DISTINCT p.common_name) as plants,
           GROUP_CONCAT(DISTINCT p.slug) as plant_slugs
    FROM compounds c
    LEFT JOIN plant_compounds pc ON c.id = pc.compound_id
    LEFT JOIN plants p ON pc.plant_id = p.id
    WHERE c.activity LIKE ?
    GROUP BY c.id
    ORDER BY c.name
");
$activitySearch = "%{$activity}%";
$stmt->bind_param("s", $activitySearch);
$stmt->execute();
$result = $stmt->get_result();

$compounds = [];
while ($row = $result->fetch_assoc()) {
    $row['plants_list'] = $row['plants'] ? explode(',', $row['plants']) : [];
    $row['plant_slugs_list'] = $row['plant_slugs'] ? explode(',', $row['plant_slugs']) : [];
    $compounds[] = $row;
}

jsonResponse(['success' => true, 'activity' => $activity, 'compounds' => $compounds]);