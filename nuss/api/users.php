<?php
require_once 'api_base.php';
require_once '../classes/User.php';

$userObj = new User($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'], '/'));

// Extract potential user ID from the request
$userId = null;
if (isset($request[0]) && is_numeric($request[0])) {
    $userId = (int)$request[0];
}

// Check if it's an admin request
$isAdminRequest = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

switch ($method) {
    case 'GET':
        // Check if admin wants to get all users
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
        
        if ($isAdminRequest && !$userId) {
            // Admin requesting all users or search results
            if (!empty($search)) {
                $result = $userObj->searchUsers($search, $page);
            } else {
                $result = $userObj->getAllUsers($page);
            }
            send_json_response($result);
        } elseif ($userId) {
            // Get specific user by ID
            $user = $userObj->getUserById($userId);
            if ($user) {
                send_json_response(['success' => true, 'data' => $user]);
            } else {
                send_json_response(['success' => false, 'message' => 'User not found'], 404);
            }
        } else {
            send_json_response(['success' => false, 'message' => 'User ID required'], 400);
        }
        break;
        
    case 'POST':
        // Handle registration or login based on action parameter
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['action'])) {
            switch ($input['action']) {
                case 'register':
                    // Validate input
                    if (!isset($input['username']) || !isset($input['email']) || !isset($input['phone']) || !isset($input['password'])) {
                        send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
                    }
                    
                    $username = sanitize_input($input['username']);
                    $email = sanitize_input($input['email']);
                    $phone = sanitize_input($input['phone']);
                    $password = $input['password'];
                    
                    // Validate inputs
                    if (!is_valid_email($email)) {
                        send_json_response(['success' => false, 'message' => 'Invalid email format'], 400);
                    }
                    
                    if (!is_valid_phone($phone)) {
                        send_json_response(['success' => false, 'message' => 'Invalid phone number format'], 400);
                    }
                    
                    if (strlen($password) < 6) {
                        send_json_response(['success' => false, 'message' => 'Password must be at least 6 characters'], 400);
                    }
                    
                    // Register user
                    $result = $userObj->register($username, $email, $phone, $password);
                    send_json_response($result, $result['success'] ? 201 : 400);
                    break;
                    
                case 'login':
                    // Validate input
                    if (!isset($input['email']) || !isset($input['password'])) {
                        send_json_response(['success' => false, 'message' => 'Email and password required'], 400);
                    }
                    
                    $email = sanitize_input($input['email']);
                    $password = $input['password'];
                    
                    // Login user
                    $result = $userObj->login($email, $password);
                    
                    if ($result['success']) {
                        // Set session
                        $_SESSION['user_id'] = $result['user']['id'];
                        $_SESSION['username'] = $result['user']['username'];
                        $_SESSION['email'] = $result['user']['email'];
                    }
                    
                    send_json_response($result, $result['success'] ? 200 : 401);
                    break;
                    
                default:
                    send_json_response(['success' => false, 'message' => 'Invalid action'], 400);
            }
        } else {
            send_json_response(['success' => false, 'message' => 'Action parameter required'], 400);
        }
        break;
        
    case 'PUT':
        if ($isAdminRequest && $userId) {
            // Admin updating user
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['username']) || !isset($input['email']) || !isset($input['phone']) || !isset($input['is_admin'])) {
                send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
            }
            
            $username = sanitize_input($input['username']);
            $email = sanitize_input($input['email']);
            $phone = sanitize_input($input['phone']);
            $isAdmin = (int)$input['is_admin'];
            
            // Validate inputs
            if (!is_valid_email($email)) {
                send_json_response(['success' => false, 'message' => 'Invalid email format'], 400);
            }
            
            if (!is_valid_phone($phone)) {
                send_json_response(['success' => false, 'message' => 'Invalid phone number format'], 400);
            }
            
            // Update user as admin
            $result = $userObj->updateUserAsAdmin($userId, $username, $email, $phone, $isAdmin);
            send_json_response($result, $result['success'] ? 200 : 400);
        } else {
            // Regular user updating their own profile
            // Check if user is authenticated and authorized
            if (!is_logged_in() || get_current_user_id() != $userId) {
                send_json_response(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['username']) || !isset($input['email']) || !isset($input['phone'])) {
                send_json_response(['success' => false, 'message' => 'Missing required fields'], 400);
            }
            
            $username = sanitize_input($input['username']);
            $email = sanitize_input($input['email']);
            $phone = sanitize_input($input['phone']);
            
            // Validate inputs
            if (!is_valid_email($email)) {
                send_json_response(['success' => false, 'message' => 'Invalid email format'], 400);
            }
            
            if (!is_valid_phone($phone)) {
                send_json_response(['success' => false, 'message' => 'Invalid phone number format'], 400);
            }
            
            // Update user
            $result = $userObj->updateUser($userId, $username, $email, $phone);
            send_json_response($result, $result['success'] ? 200 : 400);
        }
        break;
        
    case 'DELETE':
        if ($isAdminRequest && $userId) {
            // Admin deleting user
            $result = $userObj->deleteUser($userId);
            send_json_response($result, $result['success'] ? 200 : 400);
        } else {
            send_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        }
        break;
        
    default:
        send_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
}
?>