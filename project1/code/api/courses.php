<?php
require_once '../config/database.php';
require_once '../includes/helpers.php';

setJsonHeader();

$database = new Database();
$db = $database->getConnection();

$method = getRequestMethod();

switch($method) {
    case 'GET':
        // Get all courses
        $query = "SELECT * FROM courses ORDER BY course_code";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        sendResponse(200, [
            'success' => true,
            'count' => $stmt->rowCount(),
            'data' => $stmt->fetchAll()
        ]);
        break;
        
    case 'POST':
        // Create new course
        $data = getJsonInput();
        
        if (!validateRequired($data, ['course_code', 'course_name', 'credits'])) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Missing required fields: course_code, course_name, credits'
            ]);
        }
        
        $query = "INSERT INTO courses (course_code, course_name, credits, instructor) 
                  VALUES (:course_code, :course_name, :credits, :instructor)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':course_code', $data['course_code']);
        $stmt->bindParam(':course_name', $data['course_name']);
        $stmt->bindParam(':credits', $data['credits']);
        $instructor = $data['instructor'] ?? null;
        $stmt->bindParam(':instructor', $instructor);
        
        try {
            if ($stmt->execute()) {
                sendResponse(201, [
                    'success' => true,
                    'message' => 'Course created successfully',
                    'id' => $db->lastInsertId()
                ]);
            }
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                sendResponse(409, [
                    'success' => false,
                    'message' => 'Course code already exists'
                ]);
            }
            sendResponse(500, [
                'success' => false,
                'message' => 'Failed to create course: ' . $e->getMessage()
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