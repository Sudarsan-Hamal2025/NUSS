<?php
require_once 'api_base.php';
require_once '../classes/Application.php';

$appObj = new Application($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'], '/'));

// Extract potential application ID from the request
$appId = null;
if (isset($request[0]) && is_numeric($request[0])) {
    $appId = (int)$request[0];
}

// Check if it's an admin request
$isAdminRequest = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

switch ($method) {
    case 'GET':
        // Check if admin wants to get all applications
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
        
        if ($isAdminRequest && !$appId) {
            // Admin requesting all applications or search results
            if (!empty($search)) {
                $result = $appObj->searchApplications($search, $page);
                send_json_response($result);
            } else {
                $result = $appObj->getAllApplications($page);
                send_json_response($result);
            }
        } elseif ($appId) {
            // Get specific application by ID
            $application = $appObj->getApplicationById($appId);
            if ($application) {
                send_json_response(['success' => true, 'data' => $application]);
            } else {
                send_json_response(['success' => false, 'message' => 'Application not found'], 404);
            }
        } else {
            send_json_response(['success' => false, 'message' => 'Application ID required'], 400);
        }
        break;
        
    case 'PUT':
        // Only admin can update application status
        if (!$isAdminRequest || !$appId) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate input
        if (!isset($input['status'])) {
            send_json_response(['success' => false, 'message' => 'Status is required'], 400);
        }
        
        $status = sanitize_input($input['status']);
        
        // Update application status
        $result = $appObj->updateApplicationStatus($appId, $status);
        send_json_response($result, $result['success'] ? 200 : 400);
        break;
        
    case 'DELETE':
        // Only admin can delete applications
        if (!$isAdminRequest || !$appId) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $result = $appObj->deleteApplication($appId);
        send_json_response($result, $result['success'] ? 200 : 400);
        break;
        
    default:
        send_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
}
?>