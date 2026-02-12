<?php

$data = json_decode(file_get_contents("php://input"), true);
error_log(print_r($data, true)); // check PHP logs

require_once "config.php"; // your DB connection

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
    exit;
}

// Start session safely
if (session_status() === PHP_SESSION_NONE) session_start();

// Get input JSON
$userNumber = trim($data['userNumber'] ?? '');
$password   = trim($data['password'] ?? '');

if (!$userNumber || !$password) {
    echo json_encode(["success" => false, "message" => "User number & password required"]);
    exit;
}

// Check user by id, plain password comparison
$stmt = $pdo->prepare("SELECT id, name, role, password FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$userNumber]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $password !== $user['password']) {
    echo json_encode(["success" => false, "message" => "Invalid credentials"]);
    exit;
}

// Login success
$_SESSION['user'] = [
    "id"   => $user['id'],
    "name" => $user['name'],
    "role" => $user['role']
];

echo json_encode(["success" => true, "message" => "Login success", "user" => $_SESSION['user']]);
