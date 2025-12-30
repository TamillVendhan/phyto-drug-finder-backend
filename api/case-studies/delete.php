<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "DELETE or POST method required"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid case study ID required"]);
    exit;
}

// Get PDF path before deleting
$stmt = $conn->prepare("SELECT pdf_path FROM case_studies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Delete from database
$sql = "DELETE FROM case_studies WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Delete PDF file if exists
    if ($row && $row['pdf_path'] && file_exists('../' . $row['pdf_path'])) {
        unlink('../' . $row['pdf_path']);
    }
    
    echo json_encode([
        "success" => true,
        "message" => "Case study deleted successfully"
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Case study not found"]);
}