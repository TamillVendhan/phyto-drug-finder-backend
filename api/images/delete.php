<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid image ID required"]);
    exit;
}

// Get image path before deleting
$stmt = $conn->prepare("SELECT image_path FROM images WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$sql = "DELETE FROM images WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Delete file
    if ($row && $row['image_path'] && file_exists('../' . $row['image_path'])) {
        unlink('../' . $row['image_path']);
    }
    
    echo json_encode([
        "success" => true,
        "message" => "Image deleted successfully"
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Image not found"]);
}