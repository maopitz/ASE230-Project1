---
marp: true
theme: default
paginate: true
header: 'Student Management REST API'
footer: 'Project 1'
style: |
  section {
    font-size: 22px;
    padding: 40px;
  }
  h1 {
    font-size: 44px;
    margin-bottom: 20px;
  }
  h2 {
    font-size: 34px;
    margin-bottom: 15px;
  }
  pre {
    font-size: 14px;
    padding: 10px;
    margin: 10px 0;
  }
  code {
    font-size: 14px;
  }
  ul, ol {
    margin-left: 20px;
  }
  li {
    margin-bottom: 6px;
  }
  table {
    font-size: 18px;
  }
---

# Student Management
# REST API
## Complete Team Tutorial

**Presenter:** Mason Opitz

PHP • MySQL • REST • Security • HTTP

---

# Overview

**Topics:**
1. PHP Basics
2. MySQL Database
3. REST APIs
4. Security
5. HTTP Requests

**Built:**
- 10 endpoints (4 secured)
- 4 database tables
- CRUD operations
- Bearer authentication

---

# Part 1: PHP Basics

**PHP:** Server-side scripting

**Syntax:**
```php
<?php
$name = "John";

function greet($name) {
    return "Hello, " . $name;
}

echo greet($name);
?>
```

**For APIs:**
```php
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(
  file_get_contents("php://input"), true
);
echo json_encode(["success" => true]);
```

---

## Database Connection
```php
class Database {
    private $host = "localhost";
    private $db_name = "student_management";
    private $username = "root";
    private $password = "";
    
    public function getConnection() {
        $conn = new PDO(
            "mysql:host=" . $this->host . 
            ";dbname=" . $this->db_name,
            $this->username,
            $this->password
        );
        $conn->setAttribute(
          PDO::ATTR_ERRMODE, 
          PDO::ERRMODE_EXCEPTION
        );
        return $conn;
    }
}
```

---

# Part 2: MySQL

**Database:** `student_management`

**Tables:**
- students (5 fields)
- courses (6 fields)
- enrollments (junction)
- api_tokens (auth)

**Features:**
- Foreign keys
- Unique constraints
- CASCADE delete

---

## CRUD Operations

**Create:**
```sql
INSERT INTO students (first_name, last_name, email) 
VALUES ('John', 'Doe', 'john@email.com');
```

**Read:**
```sql
SELECT * FROM students WHERE id = 1;
```

**Update:**
```sql
UPDATE students SET first_name = 'Jane' WHERE id = 1;
```

**Delete:**
```sql
DELETE FROM students WHERE id = 1;
```

---

## PHP + MySQL
```php
// Prepared statement
$query = "SELECT * FROM students WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();
$student = $stmt->fetch();

// Insert
$query = "INSERT INTO students 
          (first_name, last_name, email) 
          VALUES (:fn, :ln, :email)";
$stmt = $db->prepare($query);
$stmt->bindParam(':fn', $firstName);
$stmt->bindParam(':ln', $lastName);
$stmt->bindParam(':email', $email);
$stmt->execute();
```

---

# Part 3: REST APIs

**REST Principles:**
- HTTP methods
- Resource URLs
- Stateless
- JSON format

**Methods:**
- GET = Read
- POST = Create
- PUT = Update
- DELETE = Delete

**URLs:**
- `/api/students` - Collection
- `/api/students/1` - Item

---

## API Structure
```php
<?php
require_once '../config/database.php';
require_once '../includes/helpers.php';

setJsonHeader();
$db = (new Database())->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Handle GET
        break;
    case 'POST':
        // Handle POST
        break;
    case 'PUT':
        // Handle PUT
        break;
    case 'DELETE':
        // Handle DELETE
        break;
}
?>
```

---

## 10 Endpoints

**Students (5):**
GET all, GET one, POST, PUT, DELETE

**Courses (2):**
GET all, POST

**Enrollments (4)** 🔐
GET all, POST, DELETE, GET student courses

**Response:**
```json
{
  "success": true,
  "data": {}
}
```

---

# Part 4: Security

**Bearer Token Auth**

**How:**
1. `Authorization: Bearer TOKEN`
2. Validate in database
3. Allow or 401

**Secured:**
- POST `/enrollments.php`
- DELETE `/enrollments.php/{id}`
- GET `/enrollments.php`
- GET `/students/{id}/courses`

---

## Auth Implementation
```php
function authenticateRequest() {
    $headers = getallheaders();
    
    if (!isset($headers['Authorization'])) {
        sendResponse(401, 
          ['message' => 'Missing auth']);
    }
    
    preg_match('/Bearer\s+(.*)$/i', 
      $headers['Authorization'], $matches);
    
    $query = "SELECT * FROM api_tokens 
              WHERE token = :token";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':token', $matches[1]);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        sendResponse(401, 
          ['message' => 'Invalid token']);
    }
}
```

---

## Security Features

- Bearer tokens
- Database validation
- Token expiration
- Prepared statements
- Input validation
- Unique constraints
- Foreign keys
- Error handling
- Status codes

**Token:** `test_token_12345abcdef`

---

# Part 5: HTTP Requests

**Testing:**
1. cURL (command line)
2. JavaScript (Fetch)
3. Browser (GET only)
4. Postman (optional)

---

## cURL Examples

**GET:**
```bash
curl http://localhost/project1/code/api/students.php
```

**POST:**
```bash
curl -X POST \
  http://localhost/project1/code/api/students.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Sarah",
       "last_name":"Miller",
       "email":"sarah@email.com"}'
```

**With Token:**
```bash
curl -X POST \
  http://localhost/project1/code/api/enrollments.php \
  -H "Authorization: Bearer test_token_12345abcdef" \
  -H "Content-Type: application/json" \
  -d '{"student_id":1,"course_id":1}'
```

---

## JavaScript

**GET:**
```javascript
async function getStudents() {
    const res = await fetch(
      'http://localhost/project1/code/api/students.php'
    );
    const data = await res.json();
}
```

**POST with Token:**
```javascript
const res = await fetch(
  'http://localhost/project1/code/api/enrollments.php',
  {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': 'Bearer test_token_12345abcdef'
    },
    body: JSON.stringify({student_id: 1, course_id: 1})
  }
);
```

---

# Summary

**Built:**
- 10 REST APIs
- 4 database tables
- Bearer auth
- CRUD operations

**Tech:**
PHP, MySQL, PDO, JSON

**Learned:**
PHP, MySQL, REST, Security, HTTP

---

## Status Codes

| Code | Status | Usage |
|------|--------|-------|
| 200 | OK | Success |
| 201 | Created | POST |
| 400 | Bad Request | Invalid |
| 401 | Unauthorized | No token |
| 404 | Not Found | Missing |
| 409 | Conflict | Duplicate |

---

## Quick Reference
```bash
# Get students
curl http://localhost/project1/code/api/students.php

# Create
curl -X POST \
  http://localhost/project1/code/api/students.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Test",
       "last_name":"User",
       "email":"test@email.com"}'

# Enroll (secured)
curl -X POST \
  http://localhost/project1/code/api/enrollments.php \
  -H "Authorization: Bearer test_token_12345abcdef" \
  -H "Content-Type: application/json" \
  -d '{"student_id":1,"course_id":1}'
```

---

# Thank You!

**URLs:**
- API: `localhost/project1/code/api/students.php`

**Token:** `test_token_12345abcdef`

**Next:** Setup XAMPP, create DB, test APIs!