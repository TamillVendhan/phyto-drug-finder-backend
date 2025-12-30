<?php
require_once '../config/cors.php';

$types = [
    ['id' => 'question', 'label' => 'Question about plant'],
    ['id' => 'correction', 'label' => 'Correction request'],
    ['id' => 'collaboration', 'label' => 'Collaboration request'],
    ['id' => 'bug', 'label' => 'Bug report'],
    ['id' => 'suggestion', 'label' => 'Suggestion'],
    ['id' => 'other', 'label' => 'Other']
];

echo json_encode([
    "success" => true,
    "data" => $types
]);