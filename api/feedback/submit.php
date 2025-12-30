<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$user_id = isLoggedIn() ? getCurrentUserId() : null;
$name = isset($data['name']) ? trim($data['name']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';
$type = isset($data['type']) ? trim($data['type']) : 'other';
$message = isset($data['message']) ? trim($data['message']) : '';
$plant_id = isset($data['plant_id']) ? (int)$data['plant_id'] : null;

// Validation
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(["error" => "Name, email, and message are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid email format"]);
    exit;
}

$validTypes = ['question', 'correction', 'collaboration', 'bug', 'suggestion', 'other'];
if (!in_array($type, $validTypes)) {
    $type = 'other';
}

$sql = "INSERT INTO feedback (user_id, plant_id, name, email, type, message, status, read_status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending', 0, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iissss", $user_id, $plant_id, $name, $email, $type, $message);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Feedback submitted successfully. We will respond soon."
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to submit feedback"]);
}