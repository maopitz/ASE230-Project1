<?php
require_once '../config/database.php';

function authenticateRequest() {
    // Get Authorization header
    $headers = getallheaders();
    
    if (!isset($headers['Authorization'])) {
        sendResponse(401, [
            'success' => false,
            'message' => 'Authorization header missing'
        ]);
    }
    
    // Extract token (format: "Bearer TOKEN")
    $authHeader = $headers['Authorization'];
    if (!preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        sendResponse(401, [
            'success' => false,
            'message' => 'Invalid authorization format. Use: Bearer YOUR_TOKEN'
        ]);
    }
    
    $token = $matches[1];
    
    // Validate token in database
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM api_tokens WHERE token = :token AND (expires_at IS NULL OR expires_at > NOW())";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':token', $token);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        sendResponse(401, [
            'success' => false,
            'message' => 'Invalid or expired token'
        ]);
    }
    
    return $stmt->fetch();
}
?>