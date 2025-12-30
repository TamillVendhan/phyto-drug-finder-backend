<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$compoundId = $_GET['compound_id'] ?? null;
$plantId = $_GET['plant_id'] ?? null;
$limit = $_GET['limit'] ?? 10;

if (!$compoundId && !$plantId) {
    errorResponse('Compound ID or Plant ID is required');
}

$similar = [];

if ($compoundId) {
    // Get compound activity
    $stmt = $conn->prepare("SELECT activity, chemical_class FROM compounds WHERE id = ?");
    $stmt->bind_param("i", $compoundId);
    $stmt->execute();
    $compound = $stmt->get_result()->fetch_assoc();
    
    if ($compound) {
        $stmt = $conn->prepare("
            SELECT c.*, p.common_name as found_in_plant, p.slug as plant_slug
            FROM compounds c
            JOIN plant_compounds pc ON c.id = pc.compound_id
            JOIN plants p ON pc.plant_id = p.id
            WHERE c.id != ? AND (c.activity LIKE ? OR c.chemical_class = ?)
            LIMIT ?
        ");
        $activitySearch = "%{$compound['activity']}%";
        $stmt->bind_param("issi", $compoundId, $activitySearch, $compound['chemical_class'], $limit);
        $stmt->execute();
        $similar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
} else if ($plantId) {
    $stmt = $conn->prepare("
        SELECT DISTINCT c.*, p.common_name as found_in_plant, p.slug as plant_slug
        FROM compounds c
        JOIN plant_compounds pc ON c.id = pc.compound_id
        JOIN plants p ON pc.plant_id = p.id
        WHERE c.activity IN (
            SELECT DISTINCT c2.activity 
            FROM compounds c2 
            JOIN plant_compounds pc2 ON c2.id = pc2.compound_id 
            WHERE pc2.plant_id = ?
        )
        AND pc.plant_id != ?
        LIMIT ?
    ");
    $stmt->bind_param("iii", $plantId, $plantId, $limit);
    $stmt->execute();
    $similar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

jsonResponse(['success' => true, 'similar_compounds' => $similar]);