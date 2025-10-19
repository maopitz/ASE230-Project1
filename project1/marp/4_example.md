---
marp: true
theme: default
paginate: true
header: 'Student Management REST API'
footer: 'Usage Examples'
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
---

# API Usage Examples
## Testing with cURL and JavaScript

---

## Get & Create Students

**Get All:**
```bash
curl http://localhost/project1/code/api/students.php
```

**Response:**
```json
{"success": true, "count": 5, "data": [...]}
```

**Create:**
```bash
curl -X POST http://localhost/project1/code/api/students.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Sarah","last_name":"Miller",
       "email":"sarah@email.com"}'
```

**Response:**
```json
{"success": true, "id": 6}
```

---

## Update & Delete

**Update:**
```bash
curl -X PUT http://localhost/project1/code/api/students.php/1 \
  -H "Content-Type: application/json" \
  -d '{"first_name":"John","last_name":"Updated",
       "email":"john@email.com"}'
```

**Delete:**
```bash
curl -X DELETE \
  http://localhost/project1/code/api/students.php/6
```

**Get Courses:**
```bash
curl http://localhost/project1/code/api/courses.php
```

---

## Secured Enrollment 🔐

**Enroll (with token):**
```bash
curl -X POST \
  http://localhost/project1/code/api/enrollments.php \
  -H "Authorization: Bearer test_token_12345abcdef" \
  -H "Content-Type: application/json" \
  -d '{"student_id":1,"course_id":1}'
```

**Without token (fails):**
```json
{"success": false, 
 "message": "Authorization header missing"}
```

---

## JavaScript Examples

**GET:**
```javascript
async function getAllStudents() {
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

**Testing Tools:** cURL, Browser (GET only), Postman