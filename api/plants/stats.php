<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

// Total plants
$result = $conn->query("SELECT COUNT(*) as count FROM plants WHERE status = 'active'");
$totalPlants = $result->fetch_assoc()['count'];

// Total compounds
$result = $conn->query("SELECT COUNT(*) as count FROM compounds");
$totalCompounds = $result->fetch_assoc()['count'];

// Total case studies
$result = $conn->query("SELECT COUNT(*) as count FROM case_studies WHERE status = 'approved'");
$totalCaseStudies = $result->fetch_assoc()['count'];

// Total families
$result = $conn->query("SELECT COUNT(DISTINCT family) as count FROM plants WHERE family IS NOT NULL");
$totalFamilies = $result->fetch_assoc()['count'];

// Total images
$result = $conn->query("SELECT COUNT(*) as count FROM images WHERE status = 'approved'");
$totalImages = $result->fetch_assoc()['count'];

jsonResponse([
    'success' => true,
    'stats' => [
        'plants' => $totalPlants,
        'compounds' => $totalCompounds,
        'case_studies' => $totalCaseStudies,
        'families' => $totalFamilies,
        'images' => $totalImages
    ]
]);