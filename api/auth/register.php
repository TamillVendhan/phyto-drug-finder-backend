<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$name = sanitizeInput($data['name'] ?? '');
$email = sanitizeInput($data['email'] ?? '');
$password = $data['password'] ?? '';
$institution = sanitizeInput($data['institution'] ?? '');

if (empty($name) || empty($email) || empty($password)) {
    errorResponse('Name, email and password are required');
}

if (!validateEmail($email)) {
    errorResponse('Invalid email format');
}

if (strlen($password) < 6) {
    errorResponse('Password must be at least 6 characters');
}

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    errorResponse('Email already registered');
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password, institution) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hashedPassword, $institution);

if ($stmt->execute()) {
    successResponse(['id' => $conn->insert_id], 'Registration successful');
} else {
    errorResponse('Registration failed');
}