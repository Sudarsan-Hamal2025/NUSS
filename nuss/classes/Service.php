<?php
require_once '../config/database.php';

class Service {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Get all services
    public function getAllServices($page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            
            $stmt = $this->pdo->prepare("
                SELECT s.*, c.name as category_name 
                FROM services s 
                LEFT JOIN service_categories c ON s.category_id = c.id 
                ORDER BY s.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->query("SELECT COUNT(*) as count FROM services");
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $services,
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

    // Search services
    public function searchServices($searchTerm, $page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            $searchParam = "%$searchTerm%"; // For LIKE query
            
            $stmt = $this->pdo->prepare("
                SELECT s.*, c.name as category_name 
                FROM services s 
                LEFT JOIN service_categories c ON s.category_id = c.id 
                WHERE s.name LIKE ? OR s.description LIKE ? OR c.name LIKE ?
                ORDER BY s.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$searchParam, $searchParam, $searchParam, $limit, $offset]);
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count 
                FROM services s
                LEFT JOIN service_categories c ON s.category_id = c.id 
                WHERE s.name LIKE ? OR s.description LIKE ? OR c.name LIKE ?
            ");
            $countStmt->execute([$searchParam, $searchParam, $searchParam]);
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $services,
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

    // Get service by ID
    public function getServiceById($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT s.*, c.name as category_name 
                FROM services s 
                LEFT JOIN service_categories c ON s.category_id = c.id 
                WHERE s.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    // Get services by category
    public function getServicesByCategory($categoryId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT s.*, c.name as category_name 
                FROM services s 
                LEFT JOIN service_categories c ON s.category_id = c.id 
                WHERE s.category_id = ?
                ORDER BY s.created_at DESC
            ");
            $stmt->execute([$categoryId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Create a new service
    public function createService($name, $description, $category_id, $requirements, $process, $documents_needed, $fees) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO services (name, description, category_id, requirements, process, documents_needed, fees, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $result = $stmt->execute([$name, $description, $category_id, $requirements, $process, $documents_needed, $fees]);

            if ($result) {
                return ['success' => true, 'message' => 'Service created successfully', 'id' => $this->pdo->lastInsertId()];
            } else {
                return ['success' => false, 'message' => 'Service creation failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Update a service
    public function updateService($id, $name, $description, $category_id, $requirements, $process, $documents_needed, $fees) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE services 
                SET name = ?, description = ?, category_id = ?, requirements = ?, process = ?, documents_needed = ?, fees = ? 
                WHERE id = ?
            ");
            $result = $stmt->execute([$name, $description, $category_id, $requirements, $process, $documents_needed, $fees, $id]);

            if ($result) {
                return ['success' => true, 'message' => 'Service updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Service update failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Delete a service
    public function deleteService($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM services WHERE id = ?");
            $result = $stmt->execute([$id]);

            if ($result) {
                return ['success' => true, 'message' => 'Service deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Service deletion failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
?>