<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

if (!isLoggedIn()) {
    jsonResponse(['authenticated' => false]);
}

$stmt = $conn->prepare("SELECT id, name, email, role, status, avatar, institution, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    session_destroy();
    jsonResponse(['authenticated' => false]);
}

$user = $result->fetch_assoc();

if ($user['status'] !== 'active') {
    session_destroy();
    jsonResponse(['authenticated' => false, 'reason' => 'Account inactive']);
}

jsonResponse([
    'authenticated' => true,
    'user' => $user
]);