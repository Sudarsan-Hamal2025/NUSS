<?php
require_once 'api_base.php';
require_once '../classes/Service.php';

$serviceObj = new Service($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'], '/'));

// Extract potential service ID from the request
$serviceId = null;
if (isset($request[0]) && is_numeric($request[0])) {
    $serviceId = (int)$request[0];
}

// Check if it's an admin request
$isAdminRequest = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

switch ($method) {
    case 'GET':
        // Check if admin wants to get all services
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
        $categoryId = $_GET['category_id'] ?? null;
        
        if ($isAdminRequest && !$serviceId) {
            // Admin requesting all services or search results
            if (!empty($search)) {
                $result = $serviceObj->searchServices($search, $page);
                send_json_response($result);
            } else {
                $result = $serviceObj->getAllServices($page);
                send_json_response($result);
            }
        } elseif ($serviceId) {
            // Get specific service by ID
            $service = $serviceObj->getServiceById($serviceId);
            if ($service) {
                send_json_response(['success' => true, 'data' => $service]);
            } else {
                send_json_response(['success' => false, 'message' => 'Service not found'], 404);
            }
        } else {
            // Check for category filter (non-admin)
            if ($categoryId && is_numeric($categoryId)) {
                $services = $serviceObj->getServicesByCategory($categoryId);
                send_json_response(['success' => true, 'data' => $services]);
            } else {
                $services = $serviceObj->getAllServices(1, 100); // Default: get first 100 services
                send_json_response(['success' => true, 'data' => $services['data']]);
            }
        }
        break;
        
    case 'POST':
        // Only admin can create services
        if (!$isAdminRequest) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate input
        if (!isset($input['name']) || !isset($input['description']) || !isset($input['category_id'])) {
            send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
        }
        
        $name = sanitize_input($input['name']);
        $description = sanitize_input($input['description']);
        $category_id = (int)$input['category_id'];
        $requirements = sanitize_input($input['requirements'] ?? '');
        $process = sanitize_input($input['process'] ?? '');
        $documents_needed = sanitize_input($input['documents_needed'] ?? '');
        $fees = sanitize_input($input['fees'] ?? '');
        
        // Create service
        $result = $serviceObj->createService($name, $description, $category_id, $requirements, $process, $documents_needed, $fees);
        send_json_response($result, $result['success'] ? 201 : 400);
        break;
        
    case 'PUT':
        // Only admin can update services
        if (!$isAdminRequest || !$serviceId) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate input
        if (!isset($input['name']) || !isset($input['description']) || !isset($input['category_id'])) {
            send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
        }
        
        $name = sanitize_input($input['name']);
        $description = sanitize_input($input['description']);
        $category_id = (int)$input['category_id'];
        $requirements = sanitize_input($input['requirements'] ?? '');
        $process = sanitize_input($input['process'] ?? '');
        $documents_needed = sanitize_input($input['documents_needed'] ?? '');
        $fees = sanitize_input($input['fees'] ?? '');
        
        // Update service
        $result = $serviceObj->updateService($serviceId, $name, $description, $category_id, $requirements, $process, $documents_needed, $fees);
        send_json_response($result, $result['success'] ? 200 : 400);
        break;
        
    case 'DELETE':
        // Only admin can delete services
        if (!$isAdminRequest || !$serviceId) {
            send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $result = $serviceObj->deleteService($serviceId);
        send_json_response($result, $result['success'] ? 200 : 400);
        break;
        
    default:
        send_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
}
?>