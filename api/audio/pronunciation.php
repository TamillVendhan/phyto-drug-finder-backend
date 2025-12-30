<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$plant_id = isset($_GET['plant_id']) ? (int)$_GET['plant_id'] : 0;
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';
$type = isset($_GET['type']) ? $_GET['type'] : 'both'; // common, scientific, both

if ($plant_id <= 0 && empty($slug)) {
    http_response_code(400);
    echo json_encode(["error" => "Plant ID or slug required"]);
    exit;
}

if ($plant_id > 0) {
    $stmt = $conn->prepare("SELECT common_name, scientific_name FROM plants WHERE id = ?");
    $stmt->bind_param("i", $plant_id);
} else {
    $stmt = $conn->prepare("SELECT common_name, scientific_name FROM plants WHERE slug = ?");
    $stmt->bind_param("s", $slug);
}

$stmt->execute();
$plant = $stmt->get_result()->fetch_assoc();

if (!$plant) {
    http_response_code(404);
    echo json_encode(["error" => "Plant not found"]);
    exit;
}

// This returns data for browser's SpeechSynthesis API
$pronunciations = [];

if ($type === 'common' || $type === 'both') {
    $pronunciations['common'] = [
        'text' => $plant['common_name'],
        'lang' => 'en-US'
    ];
}

if ($type === 'scientific' || $type === 'both') {
    $pronunciations['scientific'] = [
        'text' => $plant['scientific_name'],
        'lang' => 'la' // Latin for scientific names
    ];
}

echo json_encode([
    "success" => true,
    "data" => $pronunciations,
    "note" => "Use browser's SpeechSynthesis API to play these"
]);

// Example JavaScript usage:
/*
const utterance = new SpeechSynthesisUtterance(text);
utterance.lang = lang;
speechSynthesis.speak(utterance);
*/  