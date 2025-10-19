---
marp: true
theme: default
paginate: true
header: 'Student Management REST API'
footer: 'Service Description'
style: |
  section {
    font-size: 24px;
    padding: 40px;
  }
  h1 {
    font-size: 42px;
    margin-bottom: 20px;
  }
  h2 {
    font-size: 32px;
    margin-bottom: 15px;
  }
  pre {
    font-size: 16px;
    padding: 10px;
  }
  code {
    font-size: 16px;
  }
  ul, ol {
    margin-left: 20px;
  }
  li {
    margin-bottom: 8px;
  }
---

# Student Management REST API
## Service Description

**Project 1 - REST API Foundations**

A REST API system for managing students, courses, and enrollments.

**Technologies:** PHP, MySQL, JSON, Bearer Token

**Total Endpoints:** 10 (4 secured)

---

## All 10 API Endpoints

**Students API:**
- GET `/students.php` - Get all
- GET `/students.php/{id}` - Get one
- POST `/students.php` - Create
- PUT `/students.php/{id}` - Update
- DELETE `/students.php/{id}` - Delete

**Courses API:**
- GET `/courses.php` - Get all
- POST `/courses.php` - Create

**Enrollments API (Secured)** 
- GET `/enrollments.php`
- POST `/enrollments.php`
- DELETE `/enrollments.php/{id}`
- GET `/students/{id}/courses`

---

## API Features & Responses

**Key Features:**
- Complete CRUD operations
- Bearer token authentication
- JSON responses
- Input validation

**Response Format:**
```json
{
  "success": true,
  "data": {},
  "message": "Success"
}
```

**Status Codes:** 200, 201, 400, 401, 404, 409

**Test Token:** `test_token_12345abcdef`