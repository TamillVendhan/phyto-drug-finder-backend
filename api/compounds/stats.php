<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

// Total compounds
$result = $conn->query("SELECT COUNT(*) as count FROM compounds");
$totalCompounds = $result->fetch_assoc()['count'];

// By chemical class
$result = $conn->query("
    SELECT chemical_class, COUNT(*) as count 
    FROM compounds 
    WHERE chemical_class IS NOT NULL 
    GROUP BY chemical_class 
    ORDER BY count DESC 
    LIMIT 10
");
$byClass = $result->fetch_all(MYSQLI_ASSOC);

// By activity
$result = $conn->query("
    SELECT activity, COUNT(*) as count 
    FROM compounds 
    WHERE activity IS NOT NULL 
    GROUP BY activity 
    ORDER BY count DESC 
    LIMIT 10
");
$byActivity = $result->fetch_all(MYSQLI_ASSOC);

// Most common compounds
$result = $conn->query("
    SELECT c.name, COUNT(pc.plant_id) as plant_count
    FROM compounds c
    JOIN plant_compounds pc ON c.id = pc.compound_id
    GROUP BY c.id
    ORDER BY plant_count DESC
    LIMIT 10
");
$mostCommon = $result->fetch_all(MYSQLI_ASSOC);

jsonResponse([
    'success' => true,
    'stats' => [
        'total' => $totalCompounds,
        'by_class' => $byClass,
        'by_activity' => $byActivity,
        'most_common' => $mostCommon
    ]
]);