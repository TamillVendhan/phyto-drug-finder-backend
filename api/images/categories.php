<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$sql = "SELECT category, COUNT(*) as count 
        FROM images 
        WHERE status = 'approved' 
        GROUP BY category 
        ORDER BY count DESC";

$result = $conn->query($sql);

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Add predefined categories with 0 count if not exists
$predefined = ['plant_photo', 'microscopic', 'artwork', 'herbarium'];
foreach ($predefined as $cat) {
    $found = false;
    foreach ($categories as $c) {
        if ($c['category'] === $cat) {
            $found = true;
            break;
        }
    }
    if (!$found) {
        $categories[] = ['category' => $cat, 'count' => 0];
    }
}

echo json_encode([
    "success" => true,
    "data" => $categories
]);