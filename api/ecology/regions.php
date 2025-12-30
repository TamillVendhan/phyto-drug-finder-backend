<?php
require_once '../../config/cors.php';
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$result = $conn->query("SELECT * FROM regions ORDER BY continent, country, name");

$regions = [];
while ($row = $result->fetch_assoc()) {
    $regions[] = $row;
}

jsonResponse(['success' => true, 'regions' => $regions]);