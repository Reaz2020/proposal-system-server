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
   READ REQUEST BODY
================================ */
$data = json_decode(file_get_contents("php://input"), true);

/* ================================
   REQUIRED FIELDS
================================ */
$requiredFields = ['id', 'name', 'email', 'password', 'role'];

foreach ($requiredFields as $field) {
    if (!isset($data[$field]) || trim($data[$field]) === '') {
        echo json_encode([
            "success" => false,
            "message" => "Missing required field: $field"
        ]);
        exit;
    }
}

/* ================================
   SANITIZE INPUT
================================ */
$id       = trim($data['id']);          // Customer ID
$name     = trim($data['name']);        // Company name
$email    = trim(strtolower($data['email']));
$password = $data['password'];          // plain text
$role     = trim($data['role']);
$isActive = (int)($data['is_active'] ?? 1);

/* ================================
   VALID ROLE
================================ */
if (!in_array($role, ['admin', 'user'], true)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid role"
    ]);
    exit;
}

/* ================================
   CHECK DUPLICATE ID OR EMAIL
================================ */
$stmtCheck = $pdo->prepare("
    SELECT id FROM users WHERE id = :id OR email = :email LIMIT 1
");
$stmtCheck->execute([
    ':id' => $id,
    ':email' => $email
]);

if ($stmtCheck->fetch()) {
    echo json_encode([
        "success" => false,
        "message" => "User with same ID or email already exists"
    ]);
    exit;
}

/* ================================
   INSERT USER (EXACT DB MATCH)
================================ */
try {
    $stmt = $pdo->prepare("
        INSERT INTO users (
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
        ) VALUES (
            :id,
            :name,
            :email,
            :password,
            :role,
            :is_active,
            :base_package,
            :energy_insights,
            :production_package,
            :high_res_data,
            :api_export,
            :sensors,
            :gateways,
            :repeaters,
            :user_accounts,
            :dashboards,
            NOW()
        )
    ");

    $stmt->execute([
        ':id'                 => $id,
        ':name'               => $name,
        ':email'              => $email,
        ':password'           => $password,
        ':role'               => $role,
        ':is_active'          => $isActive,
        ':base_package'       => (int)($data['base_package'] ?? 0),
        ':energy_insights'    => (int)($data['energy_insights'] ?? 0),
        ':production_package' => (int)($data['production_package'] ?? 0),
        ':high_res_data'      => (int)($data['high_res_data'] ?? 0),
        ':api_export'         => (int)($data['api_export'] ?? 0),
        ':sensors'            => (int)($data['sensors'] ?? 0),
        ':gateways'           => (int)($data['gateways'] ?? 0),
        ':repeaters'          => (int)($data['repeaters'] ?? 0),
        ':user_accounts'      => (int)($data['user_accounts'] ?? 0),
        ':dashboards'         => (int)($data['dashboards'] ?? 0),
    ]);

    echo json_encode([
        "success" => true,
        "message" => "User created successfully",
        "user_id" => $id
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error",
        "details" => $e->getMessage()
    ]);
}
