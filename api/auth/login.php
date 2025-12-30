<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$email = sanitizeInput($data['email'] ?? '');
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    errorResponse('Email and password are required');
}

$stmt = $conn->prepare("SELECT id, name, email, password, role, status, avatar, institution FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    errorResponse('Invalid credentials', 401);
}

$user = $result->fetch_assoc();

if ($user['status'] !== 'active') {
    errorResponse('Account is inactive or banned', 403);
}

if (!password_verify($password, $user['password'])) {
    errorResponse('Invalid credentials', 401);
}

// Update last login
$updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
$updateStmt->bind_param("i", $user['id']);
$updateStmt->execute();

// Set session
$_SESSION['user_id'] = $user['id'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['name'];

unset($user['password']);

logActivity($conn, 'login', 'user', $user['id']);

jsonResponse([
    'success' => true,
    'message' => 'Login successful',
    'user' => $user
]);