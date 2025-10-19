<?php
require_once '../config/database.php';
require_once '../includes/helpers.php';

setJsonHeader();

$database = new Database();
$db = $database->getConnection();

$method = getRequestMethod();
$request_uri = $_SERVER['REQUEST_URI'];

// Parse ID from URL if present (e.g., /api/students/5)
preg_match('/\/students\.php\/(\d+)/', $request_uri, $matches);
if (!$matches) {
    preg_match('/\/students\/(\d+)/', $request_uri, $matches);
}
$id = $matches[1] ?? null;

switch($method) {
    case 'GET':
        if ($id) {
            // Get single student
            $query = "SELECT * FROM students WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                sendResponse(200, [
                    'success' => true,
                    'data' => $stmt->fetch()
                ]);
            } else {
                sendResponse(404, [
                    'success' => false,
                    'message' => 'Student not found'
                ]);
            }
        } else {
            // Get all students
            $query = "SELECT * FROM students ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            sendResponse(200, [
                'success' => true,
                'count' => $stmt->rowCount(),
                'data' => $stmt->fetchAll()
            ]);
        }
        break;
        
    case 'POST':
        // Create new student
        $data = getJsonInput();
        
        if (!validateRequired($data, ['first_name', 'last_name', 'email'])) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Missing required fields: first_name, last_name, email'
            ]);
        }
        
        $query = "INSERT INTO students (first_name, last_name, email, enrollment_date) 
                  VALUES (:first_name, :last_name, :email, :enrollment_date)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $enrollment_date = $data['enrollment_date'] ?? date('Y-m-d');
        $stmt->bindParam(':enrollment_date', $enrollment_date);
        
        try {
            if ($stmt->execute()) {
                sendResponse(201, [
                    'success' => true,
                    'message' => 'Student created successfully',
                    'id' => $db->lastInsertId()
                ]);
            }
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                sendResponse(409, [
                    'success' => false,
                    'message' => 'Email already exists'
                ]);
            }
            sendResponse(500, [
                'success' => false,
                'message' => 'Failed to create student: ' . $e->getMessage()
            ]);
        }
        break;
        
    case 'PUT':
        // Update student
        if (!$id) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Student ID required in URL'
            ]);
        }
        
        $data = getJsonInput();
        
        if (!validateRequired($data, ['first_name', 'last_name', 'email'])) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Missing required fields: first_name, last_name, email'
            ]);
        }
        
        $query = "UPDATE students SET 
                  first_name = :first_name,
                  last_name = :last_name,
                  email = :email
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':id', $id);
        
        try {
            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    sendResponse(200, [
                        'success' => true,
                        'message' => 'Student updated successfully'
                    ]);
                } else {
                    sendResponse(404, [
                        'success' => false,
                        'message' => 'Student not found or no changes made'
                    ]);
                }
            }
        } catch(PDOException $e) {
            sendResponse(500, [
                'success' => false,
                'message' => 'Failed to update student: ' . $e->getMessage()
            ]);
        }
        break;
        
    case 'DELETE':
        // Delete student
        if (!$id) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Student ID required in URL'
            ]);
        }
        
        $query = "DELETE FROM students WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute() && $stmt->rowCount() > 0) {
            sendResponse(200, [
                'success' => true,
                'message' => 'Student deleted successfully'
            ]);
        } else {
            sendResponse(404, [
                'success' => false,
                'message' => 'Student not found'
            ]);
        }
        break;
        
    default:
        sendResponse(405, [
            'success' => false,
            'message' => 'Method not allowed'
        ]);
}
?>