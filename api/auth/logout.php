<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/helpers.php';

if (isLoggedIn()) {
    logActivity($conn, 'logout', 'user', getCurrentUserId());
}

session_destroy();
$_SESSION = [];

jsonResponse(['success' => true, 'message' => 'Logged out successfully']);