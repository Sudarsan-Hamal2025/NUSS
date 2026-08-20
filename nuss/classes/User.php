<?php
require_once '../config/database.php';

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Register a new user
    public function register($username, $email, $phone, $password) {
        try {
            // Check if user already exists
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
            $stmt->execute([$email, $phone]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'User with this email or phone already exists'];
            }

            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $this->pdo->prepare("INSERT INTO users (username, email, phone, password, created_at) VALUES (?, ?, ?, ?, NOW())");
            $result = $stmt->execute([$username, $email, $phone, $hashedPassword]);

            if ($result) {
                return ['success' => true, 'message' => 'User registered successfully'];
            } else {
                return ['success' => false, 'message' => 'Registration failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Login user
    public function login($email, $password) {
        try {
            // Find user by email
            $stmt = $this->pdo->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Update last login
                $updateStmt = $this->pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $updateStmt->execute([$user['id']]);
                
                return [
                    'success' => true, 
                    'message' => 'Login successful',
                    'user' => [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'email' => $user['email']
                    ]
                ];
            } else {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Get user by ID
    public function getUserById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT id, username, email, phone, is_admin, created_at, last_login FROM users WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    // Update user profile
    public function updateUser($id, $username, $email, $phone) {
        try {
            // Check if another user already has this email or phone
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE (email = ? OR phone = ?) AND id != ?");
            $stmt->execute([$email, $phone, $id]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email or phone already in use by another user'];
            }

            $stmt = $this->pdo->prepare("UPDATE users SET username = ?, email = ?, phone = ? WHERE id = ?");
            $result = $stmt->execute([$username, $email, $phone, $id]);

            if ($result) {
                return ['success' => true, 'message' => 'Profile updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Profile update failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Change password
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            // Get current user password
            $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                return ['success' => false, 'message' => 'Current password is incorrect'];
            }

            // Update with new password
            $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $result = $stmt->execute([$hashedNewPassword, $userId]);

            if ($result) {
                return ['success' => true, 'message' => 'Password changed successfully'];
            } else {
                return ['success' => false, 'message' => 'Password change failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Update user profile (admin function)
    public function updateUserAsAdmin($id, $username, $email, $phone, $isAdmin) {
        try {
            // Check if another user already has this email
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email already in use by another user'];
            }

            $stmt = $this->pdo->prepare("UPDATE users SET username = ?, email = ?, phone = ?, is_admin = ? WHERE id = ?");
            $result = $stmt->execute([$username, $email, $phone, $isAdmin, $id]);

            if ($result) {
                return ['success' => true, 'message' => 'User updated successfully'];
            } else {
                return ['success' => false, 'message' => 'User update failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Delete user (admin function)
    public function deleteUser($id) {
        try {
            // Prevent deletion of own account
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE id = ? AND is_admin = 1");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && $user['id'] == $_SESSION['admin_id'] ?? null) {
                return ['success' => false, 'message' => 'Cannot delete your own admin account'];
            }
            
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
            $result = $stmt->execute([$id]);

            if ($result) {
                return ['success' => true, 'message' => 'User deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'User deletion failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Get all users (admin function)
    public function getAllUsers($page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            
            $stmt = $this->pdo->prepare("
                SELECT id, username, email, phone, is_admin, created_at, last_login 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->query("SELECT COUNT(*) as count FROM users");
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $users,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $totalCount,
                    'total_pages' => ceil($totalCount / $limit)
                ]
            ];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage(), 'data' => []];
        }
    }
    
    // Search users (admin function)
    public function searchUsers($searchTerm, $page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            $searchParam = "%$searchTerm%"; // For LIKE query
            
            $stmt = $this->pdo->prepare("
                SELECT id, username, email, phone, is_admin, created_at, last_login 
                FROM users 
                WHERE username LIKE ? OR email LIKE ? OR phone LIKE ?
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$searchParam, $searchParam, $searchParam, $limit, $offset]);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count 
                FROM users 
                WHERE username LIKE ? OR email LIKE ? OR phone LIKE ?
            ");
            $countStmt->execute([$searchParam, $searchParam, $searchParam]);
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $users,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $totalCount,
                    'total_pages' => ceil($totalCount / $limit)
                ]
            ];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage(), 'data' => []];
        }
    }
}
?>