<?php
require_once '../config/cors.php';
require_once '../config/db.php';

$plant_id = isset($_GET['plant_id']) ? (int)$_GET['plant_id'] : 0;
$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'apa';

if ($plant_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Valid plant ID required"]);
    exit;
}

$stmt = $conn->prepare("SELECT common_name, scientific_name, slug FROM plants WHERE id = ?");
$stmt->bind_param("i", $plant_id);
$stmt->execute();
$plant = $stmt->get_result()->fetch_assoc();

if (!$plant) {
    http_response_code(404);
    echo json_encode(["error" => "Plant not found"]);
    exit;
}

$year = date('Y');
$accessed = date('F j, Y');
$url = "https://yourwebsite.com/plant/{$plant['slug']}";
$title = $plant['common_name'] . " ({$plant['scientific_name']})";

$citations = [];

// APA format
$citations['apa'] = "Phyto Drug Finder. ($year). $title. Retrieved $accessed, from $url";

// MLA format
$citations['mla'] = "\"$title.\" Phyto Drug Finder, $year, $url. Accessed $accessed.";

// Chicago format
$citations['chicago'] = "Phyto Drug Finder. \"$title.\" Accessed $accessed. $url.";

// Harvard format
$citations['harvard'] = "Phyto Drug Finder ($year) $title. Available at: $url (Accessed: $accessed).";

// BibTeX format
$citations['bibtex'] = "@misc{phyto_" . $plant['slug'] . ",
  title = {{$title}},
  author = {{Phyto Drug Finder}},
  year = {$year},
  url = {{$url}},
  note = {Accessed: $accessed}
}";

echo json_encode([
    "success" => true,
    "plant" => $plant['common_name'],
    "formats" => $citations,
    "requested_format" => isset($citations[$format]) ? $citations[$format] : $citations['apa']
]);