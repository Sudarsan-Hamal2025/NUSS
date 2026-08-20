<?php
require_once 'api_base.php';
require_once '../classes/Office.php';

$officeObj = new Office($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'], '/'));

// Extract potential office ID from the request
$officeId = null;
if (isset($request[0]) && is_numeric($request[0])) {
    $officeId = (int)$request[0];
}

// Check if it's an admin request
$isAdminRequest = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

switch ($method) {
    case 'GET':
        // Check if admin wants to get all offices
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
        
        if ($isAdminRequest && !$officeId) {
            // Admin requesting all offices or search results
            if (!empty($search)) {
                $result = $officeObj->searchOffices($search, $page);
                send_json_response($result);
            } else {
                $result = $officeObj->getAllOffices($page);
                send_json_response($result);
            }
        } elseif ($officeId) {
            // Get specific office by ID
            $office = $officeObj->getOfficeById($officeId);
            if ($office) {
                send_json_response(['success' => true, 'data' => $office]);
            } else {
                send_json_response(['success' => false, 'message' => 'Office not found'], 404);
            }
        } else {
            send_json_response(['success' => false, 'message' => 'Office ID required'], 400);
        }
        break;
        
    case 'POST':
        // Only admin can create offices
        if (!$isAdminRequest) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate input
        if (!isset($input['name']) || !isset($input['category_id']) || !isset($input['address'])) {
            send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
        }
        
        $name = sanitize_input($input['name']);
        $category_id = (int)$input['category_id'];
        $address = sanitize_input($input['address']);
        $phone = sanitize_input($input['phone'] ?? '');
        $email = sanitize_input($input['email'] ?? '');
        $working_hours = sanitize_input($input['working_hours'] ?? '');
        $services_offered = sanitize_input($input['services_offered'] ?? '');
        $location_lat = sanitize_input($input['location_lat'] ?? null);
        $location_lng = sanitize_input($input['location_lng'] ?? null);
        
        // Create office
        $result = $officeObj->createOffice($name, $category_id, $address, $phone, $email, $working_hours, $services_offered, $location_lat, $location_lng);
        send_json_response($result, $result['success'] ? 201 : 400);
        break;
        
    case 'PUT':
        // Only admin can update offices
        if (!$isAdminRequest || !$officeId) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate input
        if (!isset($input['name']) || !isset($input['category_id']) || !isset($input['address'])) {
            send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
        }
        
        $name = sanitize_input($input['name']);
        $category_id = (int)$input['category_id'];
        $address = sanitize_input($input['address']);
        $phone = sanitize_input($input['phone'] ?? '');
        $email = sanitize_input($input['email'] ?? '');
        $working_hours = sanitize_input($input['working_hours'] ?? '');
        $services_offered = sanitize_input($input['services_offered'] ?? '');
        $location_lat = sanitize_input($input['location_lat'] ?? null);
        $location_lng = sanitize_input($input['location_lng'] ?? null);
        
        // Update office
        $result = $officeObj->updateOffice($officeId, $name, $category_id, $address, $phone, $email, $working_hours, $services_offered, $location_lat, $location_lng);
        send_json_response($result, $result['success'] ? 200 : 400);
        break;
        
    case 'DELETE':
        // Only admin can delete offices
        if (!$isAdminRequest || !$officeId) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $result = $officeObj->deleteOffice($officeId);
        send_json_response($result, $result['success'] ? 200 : 400);
        break;
        
    default:
        send_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
}
?>