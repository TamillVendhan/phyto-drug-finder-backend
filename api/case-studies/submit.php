<?php
require_once '../config/cors.php';
require_once '../config/db.php';
require_once '../config/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

$user_id = getCurrentUserId();
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$author_name = isset($_POST['author_name']) ? trim($_POST['author_name']) : '';
$institution = isset($_POST['institution']) ? trim($_POST['institution']) : '';
$abstract = isset($_POST['abstract']) ? trim($_POST['abstract']) : '';
$plant_id = isset($_POST['plant_id']) ? (int)$_POST['plant_id'] : 0;
$declaration = isset($_POST['declaration']) ? (bool)$_POST['declaration'] : false;

// Validation
if (empty($title) || empty($author_name) || empty($abstract) || $plant_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Title, author name, abstract, and plant are required"]);
    exit;
}

if (!$declaration) {
    http_response_code(400);
    echo json_encode(["error" => "You must declare this is original work"]);
    exit;
}

// Handle PDF upload
$pdf_path = null;
if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['application/pdf'];
    $fileType = mime_content_type($_FILES['pdf']['tmp_name']);
    
    if (!in_array($fileType, $allowed)) {
        http_response_code(400);
        echo json_encode(["error" => "Only PDF files are allowed"]);
        exit;
    }
    
    $maxSize = 10 * 1024 * 1024; // 10MB
    if ($_FILES['pdf']['size'] > $maxSize) {
        http_response_code(400);
        echo json_encode(["error" => "PDF file must be less than 10MB"]);
        exit;
    }
    
    $uploadDir = '../uploads/case-studies/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '_', $_FILES['pdf']['name']);
    $pdf_path = 'uploads/case-studies/' . $filename;
    
    if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $uploadDir . $filename)) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to upload PDF"]);
        exit;
    }
}

$sql = "INSERT INTO case_studies (user_id, plant_id, title, author_name, institution, abstract, pdf_path, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iisssss", $user_id, $plant_id, $title, $author_name, $institution, $abstract, $pdf_path);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Case study submitted successfully. Awaiting admin approval.",
        "id" => $conn->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to submit case study"]);
}