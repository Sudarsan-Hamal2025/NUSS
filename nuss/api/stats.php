<?php
require_once 'api_base.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
}

try {
    // Get user count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Get service count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM services");
    $serviceCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Get application count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM user_service_applications");
    $applicationCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Get office count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM government_offices");
    $officeCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    send_json_response([
        'success' => true,
        'stats' => [
            'users' => (int)$userCount,
            'services' => (int)$serviceCount,
            'applications' => (int)$applicationCount,
            'offices' => (int)$officeCount
        ]
    ]);
} catch (PDOException $e) {
    send_json_response(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>