<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$currentPassword = $data['current_password'] ?? '';
$newPassword = $data['new_password'] ?? '';
$confirmPassword = $data['confirm_password'] ?? '';

if (empty($currentPassword) || empty($newPassword)) {
    errorResponse('All fields are required');
}

if ($newPassword !== $confirmPassword) {
    errorResponse('New passwords do not match');
}

if (strlen($newPassword) < 6) {
    errorResponse('Password must be at least 6 characters');
}

// Verify current password
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!password_verify($currentPassword, $user['password'])) {
    errorResponse('Current password is incorrect', 401);
}

// Update password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
$stmt->bind_param("si", $hashedPassword, $_SESSION['user_id']);

if ($stmt->execute()) {
    logActivity($conn, 'password_change', 'user', $_SESSION['user_id']);
    successResponse(null, 'Password changed successfully');
} else {
    errorResponse('Failed to change password');
}