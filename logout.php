<?php
// ----------------------
// Dynamic CORS headers & preflight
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

// ✅ Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
// ---------------------- logout logic ----------------------
header('Content-Type: application/json');
require_once 'session.php';
logout();