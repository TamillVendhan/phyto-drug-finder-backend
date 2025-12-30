<?php
$host = "localhost";
$user = "root";
$pass = "1923^Erp@Web";
$db   = "smarthear";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$conn->set_charset("utf8mb4");
