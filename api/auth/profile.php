<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

requireLogin();

$stmt = $conn->prepare("SELECT id, name, email, role, status, avatar, bio, institution, created_at, last_login FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    errorResponse('User not found', 404);
}

$user = $result->fetch_assoc();

// Get user stats
$stats = [];

// Case studies count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM case_studies WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['case_studies'] = $stmt->get_result()->fetch_assoc()['count'];

// Images count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM images WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['images'] = $stmt->get_result()->fetch_assoc()['count'];

// Bookmarks count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM bookmarks WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats['bookmarks'] = $stmt->get_result()->fetch_assoc()['count'];

$user['stats'] = $stats;

jsonResponse(['success' => true, 'user' => $user]);