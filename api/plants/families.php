<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$result = $conn->query("
    SELECT family, COUNT(*) as plant_count 
    FROM plants 
    WHERE family IS NOT NULL AND status = 'active'
    GROUP BY family 
    ORDER BY family ASC
");

$families = [];
while ($row = $result->fetch_assoc()) {
    $families[] = $row;
}

jsonResponse(['success' => true, 'families' => $families]);