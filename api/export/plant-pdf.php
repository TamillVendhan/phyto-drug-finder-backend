<?php
require_once '../config/db.php';

// Note: For proper PDF generation, you'd use a library like TCPDF or Dompdf
// This is a simplified version that returns formatted data

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';

if ($id <= 0 && empty($slug)) {
    http_response_code(400);
    echo json_encode(["error" => "Plant ID or slug required"]);
    exit;
}

// Get plant data
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM plants WHERE id = ?");
    $stmt->bind_param("i", $id);
} else {
    $stmt = $conn->prepare("SELECT * FROM plants WHERE slug = ?");
    $stmt->bind_param("s", $slug);
}
$stmt->execute();
$plant = $stmt->get_result()->fetch_assoc();

if (!$plant) {
    http_response_code(404);
    echo json_encode(["error" => "Plant not found"]);
    exit;
}

$plant_id = $plant['id'];

// Get compounds
$compounds = [];
$result = $conn->query("SELECT c.* FROM compounds c 
                        JOIN plant_compounds pc ON c.id = pc.compound_id 
                        WHERE pc.plant_id = $plant_id");
while ($row = $result->fetch_assoc()) {
    $compounds[] = $row;
}

// Get medicinal uses
$medicinal_uses = [];
$result = $conn->query("SELECT * FROM medicinal_uses WHERE plant_id = $plant_id");
while ($row = $result->fetch_assoc()) {
    $medicinal_uses[] = $row;
}

// Get safety
$safety = $conn->query("SELECT * FROM safety WHERE plant_id = $plant_id")->fetch_assoc();

// Get ecology
$ecology = $conn->query("SELECT * FROM ecology WHERE plant_id = $plant_id")->fetch_assoc();

// Get cultural uses
$cultural_uses = [];
$result = $conn->query("SELECT * FROM cultural_uses WHERE plant_id = $plant_id");
while ($row = $result->fetch_assoc()) {
    $cultural_uses[] = $row;
}

// Return as JSON (in real implementation, generate PDF)
header('Content-Type: application/json');
echo json_encode([
    "success" => true,
    "message" => "PDF data prepared",
    "data" => [
        "plant" => $plant,
        "compounds" => $compounds,
        "medicinal_uses" => $medicinal_uses,
        "safety" => $safety,
        "ecology" => $ecology,
        "cultural_uses" => $cultural_uses,
        "generated_at" => date('Y-m-d H:i:s')
    ]
]);

// For actual PDF generation, you would use:
/*
require_once '../vendor/autoload.php'; // If using Composer

use Dompdf\Dompdf;

$html = "<h1>{$plant['common_name']}</h1>";
$html .= "<p><em>{$plant['scientific_name']}</em></p>";
// ... build complete HTML

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream($plant['slug'] . '.pdf');
*/