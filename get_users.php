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

include_once "config.php";
header('Content-Type: application/json');

try {
    // Fetch all columns you might need in the edit modal
    $stmt = $pdo->prepare("
        SELECT 
            id,
            name,
            email,
            password,
            role,
            is_active,
            base_package,
            energy_insights,
            production_package,
            high_res_data,
            api_export,
            sensors,
            gateways,
            repeaters,
            user_accounts,
            dashboards,
            created_at
        FROM users
        ORDER BY created_at DESC
    ");

    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "message" => "Users retrieved successfully",
        "users" => $users
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error",
        "details" => $e->getMessage()
    ]);
}
?>
