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


// ✅ Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


// session.php
session_start();

// Check if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "User not logged in"
        ]);
        exit();
    }
}

// Login function
// Login function
function login($userNumber, $password) {
    include_once "config.php"; // $pdo

    // ✅ Use id instead of email
    $stmt = $pdo->prepare("SELECT id, name, role, password FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$userNumber]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // ✅ Plain password comparison instead of password_verify
    if ($user && $password === $user['password']) {
        $_SESSION['user'] = [
            "id"   => $user['id'],
            "name" => $user['name'],
            "role" => $user['role']
        ];
        return ["success" => true, "user" => $_SESSION['user']];
    } else {
        return ["success" => false, "message" => "Invalid credentials"];
    }
}


// Logout
function logout() {
    session_destroy();
    echo json_encode(["success" => true, "message" => "Logged out"]);
    exit();
}