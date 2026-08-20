<?php
require_once 'api_base.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
}

try {
    $stmt = $pdo->query("SELECT id, name, description FROM service_categories ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    send_json_response([
        'success' => true,
        'categories' => $categories
    ]);
} catch (PDOException $e) {
    send_json_response(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>