---
marp: true
theme: default
paginate: true
header: 'Student Management REST API'
footer: 'MySQL Database'
style: |
  section {
    font-size: 22px;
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
    font-size: 14px;
    padding: 10px;
    overflow: hidden;
  }
  code {
    font-size: 14px;
  }
---

# MySQL Database
## Database Schema

**Database:** `student_management`

**4 Tables:** students, courses, enrollments, api_tokens

**Relationships:** Students ↔ Courses (Many-to-Many)

---

## Table Structures

**Students:**
```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    enrollment_date DATE
);
```

**Enrollments:**
```sql
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    FOREIGN KEY (student_id) 
      REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE (student_id, course_id)
);
```

---

## Database Features

**Security & Integrity:**
- Unique constraints
- Foreign keys with CASCADE
- Prepared statements

**API-to-Table:**
- students → 5 endpoints
- courses → 2 endpoints  
- enrollments → 4 secured
- api_tokens → Authentication

**Sample Data:** 5 students, 5 courses