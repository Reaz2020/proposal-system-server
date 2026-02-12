<?php
// ----------------------
// ✅ Dynamic CORS headers
// ----------------------

// Previous static header (for reference)
// header("Access-Control-Allow-Origin: http://localhost:5174");

$origin = $_SERVER['HTTP_ORIGIN'] ?? ''; // Get the request origin dynamically

// List of allowed origins (local dev + server + optional domain)
$allowed_origins = [
    'http://localhost:5174',   // React dev server
    'http://127.0.0.1:5174',   // Alternative local host
    'http://10.190.102.25',    // Server IP
    'http://example.com'        // Optional domain for future deployment
];

// ✅ Only allow requests from allowed origins
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin"); // Dynamically set origin
    header("Access-Control-Allow-Credentials: true"); // Allow cookies/session
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allowed methods
    header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allowed headers
}

// ----------------------
// ✅ Handle preflight OPTIONS request
// ----------------------
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Browser sends OPTIONS before actual request (CORS preflight)
    http_response_code(200); // Respond OK and exit
    exit();
}

// ----------------------
// ✅ Session logic
// ----------------------
if (session_status() === PHP_SESSION_NONE) session_start(); // Start session if not started

if (isset($_SESSION['user'])) {
    echo json_encode(["success" => true, "user" => $_SESSION['user']]);
} else {
    echo json_encode(["success" => false, "message" => "No session found"]);
}
