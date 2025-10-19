---
marp: true
theme: default
paginate: true
header: 'Student Management REST API'
footer: 'Security Features'
style: |
  section {
    font-size: 20px;
    padding: 35px;
  }
  h1 {
    font-size: 40px;
    margin-bottom: 15px;
  }
  h2 {
    font-size: 30px;
    margin-bottom: 10px;
  }
  pre {
    font-size: 13px;
    padding: 8px;
    margin: 8px 0;
  }
  code {
    font-size: 13px;
  }
  ul {
    margin-left: 20px;
  }
  li {
    margin-bottom: 5px;
  }
---

# Security Features
## Bearer Token Authentication

---

## How It Works

**Process:**
1. Client sends: 
   `Authorization: Bearer test_token_12345abcdef`
2. Server validates in database
3. Allow or deny (401)

**Token Storage:**
```sql
CREATE TABLE api_tokens (
    token VARCHAR(64) UNIQUE NOT NULL,
    user_type VARCHAR(50),
    expires_at TIMESTAMP NULL
);
```

---

## Authentication Code
```php
function authenticateRequest() {
    $headers = getallheaders();
    
    if (!isset($headers['Authorization'])) {
        sendResponse(401, 
          ['message' => 'Auth header missing']);
    }
    
    preg_match('/Bearer\s+(.*)$/i', 
      $headers['Authorization'], $matches);
    $token = $matches[1];
    
    $query = "SELECT * FROM api_tokens 
              WHERE token = :token";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        sendResponse(401, 
          ['message' => 'Invalid token']);
    }
}
```

---

## Security Checklist

**4 Secured Endpoints:** 
- POST `/enrollments.php`
- DELETE `/enrollments.php/{id}`
- GET `/enrollments.php`
- GET `/students/{id}/courses`

**Features:**
- Bearer tokens
- Database validation
- Token expiration
- Prepared statements
- Input validation
- Unique constraints
- Foreign keys
- Error handling