<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$ids = isset($_GET['ids']) ? $_GET['ids'] : '';
$id_array = array_filter(array_map('intval', explode(',', $ids)));

if (count($id_array) < 2) {
    http_response_code(400);
    echo json_encode(["error" => "At least 2 plant IDs required for comparison"]);
    exit;
}

if (count($id_array) > 4) {
    http_response_code(400);
    echo json_encode(["error" => "Maximum 4 plants can be compared"]);
    exit;
}

$placeholders = implode(',', array_fill(0, count($id_array), '?'));
$types = str_repeat('i', count($id_array));

$plants = [];

foreach ($id_array as $plant_id) {
    $plantData = [];
    
    // Get plant info
    $stmt = $conn->prepare("SELECT * FROM plants WHERE id = ?");
    $stmt->bind_param("i", $plant_id);
    $stmt->execute();
    $plantData['info'] = $stmt->get_result()->fetch_assoc();
    
    if (!$plantData['info']) continue;
    
    // Get compounds
    $result = $conn->query("SELECT c.name, c.activity FROM compounds c 
                            JOIN plant_compounds pc ON c.id = pc.compound_id 
                            WHERE pc.plant_id = $plant_id");
    $plantData['compounds'] = [];
    while ($row = $result->fetch_assoc()) {
        $plantData['compounds'][] = $row;
    }
    
    // Get medicinal uses
    $result = $conn->query("SELECT traditional_use, modern_use, evidence_level FROM medicinal_uses WHERE plant_id = $plant_id");
    $plantData['medicinal_uses'] = [];
    while ($row = $result->fetch_assoc()) {
        $plantData['medicinal_uses'][] = $row;
    }
    
    // Get safety
    $plantData['safety'] = $conn->query("SELECT human_safe, animal_safe FROM safety WHERE plant_id = $plant_id")->fetch_assoc();
    
    $plants[] = $plantData;
}

echo json_encode([
    "success" => true,
    "data" => $plants,
    "compared_at" => date('Y-m-d H:i:s')
]);