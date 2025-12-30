<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;
$reply = isset($data['reply']) ? trim($data['reply']) : '';

if ($id <= 0 || empty($reply)) {
    http_response_code(400);
    echo json_encode(["error" => "Feedback ID and reply are required"]);
    exit;
}

$sql = "UPDATE feedback SET reply = ?, status = 'replied', replied_at = NOW(), read_status = 1 WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $reply, $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode([
        "success" => true,
        "message" => "Reply saved successfully"
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Feedback not found"]);
}