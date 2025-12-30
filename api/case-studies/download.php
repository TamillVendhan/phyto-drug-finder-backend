<?php
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid case study ID required"]);
    exit;
}

$stmt = $conn->prepare("SELECT pdf_path, title FROM case_studies WHERE id = ? AND status = 'approved'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Case study not found"]);
    exit;
}

$row = $result->fetch_assoc();

if (empty($row['pdf_path']) || !file_exists('../' . $row['pdf_path'])) {
    http_response_code(404);
    echo json_encode(["error" => "PDF file not found"]);
    exit;
}

$filepath = '../' . $row['pdf_path'];
$filename = preg_replace('/[^a-zA-Z0-9]/', '_', $row['title']) . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: no-cache');

readfile($filepath);
exit;