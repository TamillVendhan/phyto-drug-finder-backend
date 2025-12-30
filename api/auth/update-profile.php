<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$name = sanitizeInput($data['name'] ?? '');
$bio = sanitizeInput($data['bio'] ?? '');
$institution = sanitizeInput($data['institution'] ?? '');

if (empty($name)) {
    errorResponse('Name is required');
}

$stmt = $conn->prepare("UPDATE users SET name = ?, bio = ?, institution = ?, updated_at = NOW() WHERE id = ?");
$stmt->bind_param("sssi", $name, $bio, $institution, $_SESSION['user_id']);

if ($stmt->execute()) {
    $_SESSION['name'] = $name;
    logActivity($conn, 'profile_update', 'user', $_SESSION['user_id']);
    successResponse(null, 'Profile updated successfully');
} else {
    errorResponse('Failed to update profile');
}