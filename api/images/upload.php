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
$plant_id = isset($_POST['plant_id']) ? (int)$_POST['plant_id'] : 0;
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$caption = isset($_POST['caption']) ? trim($_POST['caption']) : '';
$source = isset($_POST['source']) ? trim($_POST['source']) : '';

// Validation
if ($plant_id <= 0 || empty($category) || empty($caption)) {
    http_response_code(400);
    echo json_encode(["error" => "Plant, category, and caption are required"]);
    exit;
}

$validCategories = ['plant_photo', 'microscopic', 'artwork', 'herbarium'];
if (!in_array($category, $validCategories)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid category"]);
    exit;
}

// Handle image upload
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(["error" => "Image file is required"]);
    exit;
}

$allowed = ['image/jpeg', 'image/png', 'image/webp'];
$fileType = mime_content_type($_FILES['image']['tmp_name']);

if (!in_array($fileType, $allowed)) {
    http_response_code(400);
    echo json_encode(["error" => "Only JPG, PNG, and WebP images are allowed"]);
    exit;
}

$maxSize = 5 * 1024 * 1024; // 5MB
if ($_FILES['image']['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(["error" => "Image must be less than 5MB"]);
    exit;
}

$uploadDir = '../uploads/images/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '_' . time() . '.' . $ext;
$image_path = 'uploads/images/' . $filename;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to upload image"]);
    exit;
}

$sql = "INSERT INTO images (user_id, plant_id, category, image_path, caption, source, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iissss", $user_id, $plant_id, $category, $image_path, $caption, $source);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Image uploaded successfully. Awaiting admin approval.",
        "id" => $conn->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to save image data"]);
}