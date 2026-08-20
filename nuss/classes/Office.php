<?php
require_once '../config/database.php';

class Office {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Get all offices with pagination
    public function getAllOffices($page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            
            $stmt = $this->pdo->prepare("
                SELECT o.*, c.name as category_name 
                FROM government_offices o 
                LEFT JOIN service_categories c ON o.category_id = c.id 
                ORDER BY o.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            $offices = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->query("SELECT COUNT(*) as count FROM government_offices");
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $offices,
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

    // Search offices
    public function searchOffices($searchTerm, $page = 1, $limit = 10) {
        try {
            $offset = ($page - 1) * $limit;
            $searchParam = "%$searchTerm%"; // For LIKE query
            
            $stmt = $this->pdo->prepare("
                SELECT o.*, c.name as category_name 
                FROM government_offices o
                LEFT JOIN service_categories c ON o.category_id = c.id 
                WHERE o.name LIKE ? OR o.address LIKE ? OR c.name LIKE ?
                ORDER BY o.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$searchParam, $searchParam, $searchParam, $limit, $offset]);
            $offices = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count for pagination
            $countStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count 
                FROM government_offices o
                LEFT JOIN service_categories c ON o.category_id = c.id 
                WHERE o.name LIKE ? OR o.address LIKE ? OR c.name LIKE ?
            ");
            $countStmt->execute([$searchParam, $searchParam, $searchParam]);
            $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            return [
                'success' => true,
                'data' => $offices,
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

    // Get office by ID
    public function getOfficeById($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT o.*, c.name as category_name 
                FROM government_offices o 
                LEFT JOIN service_categories c ON o.category_id = c.id 
                WHERE o.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    // Create a new office
    public function createOffice($name, $category_id, $address, $phone, $email, $working_hours, $services_offered, $location_lat, $location_lng) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO government_offices (name, category_id, address, phone, email, working_hours, services_offered, location_lat, location_lng, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $result = $stmt->execute([$name, $category_id, $address, $phone, $email, $working_hours, $services_offered, $location_lat, $location_lng]);

            if ($result) {
                return ['success' => true, 'message' => 'Office created successfully', 'id' => $this->pdo->lastInsertId()];
            } else {
                return ['success' => false, 'message' => 'Office creation failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Update an office
    public function updateOffice($id, $name, $category_id, $address, $phone, $email, $working_hours, $services_offered, $location_lat, $location_lng) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE government_offices 
                SET name = ?, category_id = ?, address = ?, phone = ?, email = ?, working_hours = ?, services_offered = ?, location_lat = ?, location_lng = ? 
                WHERE id = ?
            ");
            $result = $stmt->execute([$name, $category_id, $address, $phone, $email, $working_hours, $services_offered, $location_lat, $location_lng, $id]);

            if ($result) {
                return ['success' => true, 'message' => 'Office updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Office update failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Delete an office
    public function deleteOffice($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM government_offices WHERE id = ?");
            $result = $stmt->execute([$id]);

            if ($result) {
                return ['success' => true, 'message' => 'Office deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Office deletion failed'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
?>