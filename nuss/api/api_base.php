<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../includes/functions.php';

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Rate limiting check (basic implementation)
if (!isset($_SESSION['request_count'])) {
    $_SESSION['request_count'] = 0;
    $_SESSION['request_time'] = time();
}

// Reset counter every minute
if (time() - $_SESSION['request_time'] > 60) {
    $_SESSION['request_count'] = 0;
    $_SESSION['request_time'] = time();
}

// Check for rate limit (100 requests per minute)
if ($_SESSION['request_count'] > 100) {
    http_response_code(429);
    send_json_response(['success' => false, 'message' => 'Rate limit exceeded'], 429);
}

$_SESSION['request_count']++;

// For POST, PUT, DELETE requests, check if it's coming from our domain
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    
    $allowed_origins = [
        'http://' . $_SERVER['HTTP_HOST'],
        'https://' . $_SERVER['HTTP_HOST'],
        'http://localhost',
        'http://127.0.0.1'
    ];
    
    if (!in_array($origin, $allowed_origins) && 
        !in_array(parse_url($referer, PHP_URL_HOST), [$_SERVER['HTTP_HOST'], 'localhost', '127.0.0.1'])) {
        http_response_code(403);
        send_json_response(['success' => false, 'message' => 'Forbidden'], 403);
    }
}

// Validate content type for JSON requests
if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $input = file_get_contents('php://input');
    if ($input && json_decode($input) === null && json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        send_json_response(['success' => false, 'message' => 'Invalid JSON'], 400);
    }
}

?>