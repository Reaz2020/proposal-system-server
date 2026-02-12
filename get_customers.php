<?php
// ----------------------
// Dynamic CORS headers
// ----------------------
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

$allowed_origins = [
    'http://localhost:5174',
    'http://127.0.0.1:5174',
    'http://10.190.102.25',
    'http://example.com'
];

if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json');

include_once "config.php";

/* ================================
   START SESSION
================================ */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================================
   VALIDATE SESSION USER (ADMIN)
================================ */
$sessionUser = $_SESSION['user'] ?? null;

if (!$sessionUser || $sessionUser['role'] !== 'admin') {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit;
}

/* ================================
   FETCH CUSTOMERS
================================ */
try {
    $stmt = $pdo->prepare("
        SELECT
            id,
            bolagsnamn,
            kundnr,
            organisationsnr,
            skattenr,
            adress,
            postnr,
            ort,
            land,
            kontaktperson,
            firmatecknare_namn,
            firmatecknare_roll,
            firmatecknare_mejl,
            firmatecknare_mobil
        FROM customers
        ORDER BY id DESC
    ");

    $stmt->execute();
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $customers
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error",
        "details" => $e->getMessage(),
    ]);
}
?>
