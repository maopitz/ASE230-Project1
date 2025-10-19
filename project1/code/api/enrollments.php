<?php
require_once '../config/database.php';
require_once '../includes/helpers.php';
require_once '../includes/auth.php';

setJsonHeader();

// Authenticate all requests to this endpoint
authenticateRequest();

$database = new Database();
$db = $database->getConnection();

$method = getRequestMethod();
$request_uri = $_SERVER['REQUEST_URI'];

// Parse enrollment ID from URL if present
preg_match('/\/enrollments\.php\/(\d+)/', $request_uri, $matches);
if (!$matches) {
    preg_match('/\/enrollments\/(\d+)/', $request_uri, $matches);
}
$id = $matches[1] ?? null;

// Check for student courses endpoint (GET /students/{id}/courses)
if (preg_match('/\/students\/(\d+)\/courses/', $request_uri, $student_matches)) {
    $student_id = $student_matches[1];
    
    // Get all courses for a student
    $query = "SELECT c.*, e.id as enrollment_id, e.enrollment_date, e.grade 
              FROM courses c
              JOIN enrollments e ON c.id = e.course_id
              WHERE e.student_id = :student_id
              ORDER BY e.enrollment_date DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':student_id', $student_id);
    $stmt->execute();
    
    sendResponse(200, [
        'success' => true,
        'student_id' => (int)$student_id,
        'count' => $stmt->rowCount(),
        'data' => $stmt->fetchAll()
    ]);
}

switch($method) {
    case 'GET':
        // Get all enrollments
        $query = "SELECT e.*, 
                  s.first_name, s.last_name, s.email,
                  c.course_code, c.course_name, c.credits
                  FROM enrollments e
                  JOIN students s ON e.student_id = s.id
                  JOIN courses c ON e.course_id = c.id
                  ORDER BY e.enrollment_date DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        sendResponse(200, [
            'success' => true,
            'count' => $stmt->rowCount(),
            'data' => $stmt->fetchAll()
        ]);
        break;
        
    case 'POST':
        // Enroll student in course
        $data = getJsonInput();
        
        if (!validateRequired($data, ['student_id', 'course_id'])) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Missing required fields: student_id, course_id'
            ]);
        }
        
        // Check if student exists
        $check = "SELECT id FROM students WHERE id = :student_id";
        $stmt = $db->prepare($check);
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            sendResponse(404, [
                'success' => false,
                'message' => 'Student not found'
            ]);
        }
        
        // Check if course exists
        $check = "SELECT id FROM courses WHERE id = :course_id";
        $stmt = $db->prepare($check);
        $stmt->bindParam(':course_id', $data['course_id']);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            sendResponse(404, [
                'success' => false,
                'message' => 'Course not found'
            ]);
        }
        
        // Insert enrollment
        $query = "INSERT INTO enrollments (student_id, course_id, grade) 
                  VALUES (:student_id, :course_id, :grade)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->bindParam(':course_id', $data['course_id']);
        $grade = $data['grade'] ?? null;
        $stmt->bindParam(':grade', $grade);
        
        try {
            if ($stmt->execute()) {
                sendResponse(201, [
                    'success' => true,
                    'message' => 'Student enrolled successfully',
                    'id' => $db->lastInsertId()
                ]);
            }
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                sendResponse(409, [
                    'success' => false,
                    'message' => 'Student already enrolled in this course'
                ]);
            }
            sendResponse(500, [
                'success' => false,
                'message' => 'Failed to enroll student: ' . $e->getMessage()
            ]);
        }
        break;
        
    case 'DELETE':
        // Remove enrollment
        if (!$id) {
            sendResponse(400, [
                'success' => false,
                'message' => 'Enrollment ID required in URL'
            ]);
        }
        
        $query = "DELETE FROM enrollments WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute() && $stmt->rowCount() > 0) {
            sendResponse(200, [
                'success' => true,
                'message' => 'Enrollment removed successfully'
            ]);
        } else {
            sendResponse(404, [
                'success' => false,
                'message' => 'Enrollment not found'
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