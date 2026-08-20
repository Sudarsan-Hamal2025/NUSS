<?php
require_once '../config/database.php';

class Application {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Get all applications with pagination
    public function getAllApplications($page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            
            $stmt = $this->pdo->prepare("
                SELECT a.*, u.username as user_name, s.name as service_name
                FROM user_service_applications a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN services s ON a.service_id = s.id
                ORDER BY a.submitted_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->query("SELECT COUNT(*) as count FROM user_service_applications");
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $applications,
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

    // Search applications
    public function searchApplications($searchTerm, $page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            $searchParam = "%$searchTerm%"; // For LIKE query
            
            $stmt = $this->pdo->prepare("
                SELECT a.*, u.username as user_name, s.name as service_name
                FROM user_service_applications a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN services s ON a.service_id = s.id
                WHERE u.username LIKE ? OR s.name LIKE ? OR a.status LIKE ?
                ORDER BY a.submitted_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$searchParam, $searchParam, $searchParam, $limit, $offset]);
            $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count 
                FROM user_service_applications a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN services s ON a.service_id = s.id
                WHERE u.username LIKE ? OR s.name LIKE ? OR a.status LIKE ?
            ");
            $countStmt->execute([$searchParam, $searchParam, $searchParam]);
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $applications,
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

    // Get application by ID
    public function getApplicationById($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT a.*, u.username as user_name, s.name as service_name
                FROM user_service_applications a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN services s ON a.service_id = s.id
                WHERE a.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    // Update application status
    public function updateApplicationStatus($id, $status) {
        try {
            $validStatuses = ['pending', 'approved', 'rejected', 'completed'];
            if (!in_array($status, $validStatuses)) {
                return ['success' => false, 'message' => 'Invalid status'];
            }
            
            $stmt = $this->pdo->prepare("UPDATE user_service_applications SET status = ? WHERE id = ?");
            $result = $stmt->execute([$status, $id]);

            if ($result) {
                return ['success' => true, 'message' => 'Application status updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Application status update failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Delete an application
    public function deleteApplication($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM user_service_applications WHERE id = ?");
            $result = $stmt->execute([$id]);

            if ($result) {
                return ['success' => true, 'message' => 'Application deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Application deletion failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
?>