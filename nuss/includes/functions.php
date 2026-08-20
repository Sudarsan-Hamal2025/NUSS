<?php
session_start();

// Include database configuration
require_once '../config/database.php';

// Utility functions

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to generate a unique ID
function generate_unique_id() {
    return uniqid('uid_', true);
}

// Function to hash password
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Function to verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to get current user ID
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

// Function to redirect user
function redirect($page) {
    header("Location: $page");
    exit();
}

// Function to send JSON response
function send_json_response($data, $status_code = 200) {
    header('Content-Type: application/json');
    http_response_code($status_code);
    echo json_encode($data);
    exit();
}

// Function to validate email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate phone number
function is_valid_phone($phone) {
    // Simple Nepali phone number validation (can be enhanced)
    return preg_match('/^9\d{9}$|^1\d{7}$/', $phone); // For mobile or landline
}

// Function to generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to validate CSRF token
function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Function to validate admin access
function is_admin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Function to log admin activity
function log_activity($action, $details = '') {
    // In a production environment, you would log this to a database or file
    error_log("ADMIN ACTIVITY: " . date('Y-m-d H:i:s') . " - Action: $action - Details: $details");
}
?>