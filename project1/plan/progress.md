---
marp: true
---

# Project 1 Progress Report

---

## Week 3 (Sept 28 - Oct 4): Database Design

**09/30/25 - Database Schema**
- Designed 4 tables: students, courses, enrollments, api_tokens
- Planned foreign key relationships
- Created entity-relationship diagram

**10/02/25 - SQL Implementation**
- Wrote SQL CREATE TABLE statements
- Added UNIQUE constraints (email, course_code)
- Implemented foreign keys with CASCADE delete

**10/04/25 - Sample Data (Milestone 1 - HW3)**
- Inserted 5 sample students
- Inserted 5 sample courses
- Inserted 2 test API tokens
- Tested database connections with PDO

---

## Week 4 (Oct 5-11): Core API Development

**10/06/25 - Helper Functions**
- Created database.php connection class
- Built helpers.php utility functions
- Implemented JSON header functions

**10/08/25 - Students API**
- Built GET all students endpoint
- Built GET single student endpoint
- Built POST create student endpoint

**10/10/25 - Students API Continued**
- Built PUT update student endpoint
- Built DELETE student endpoint
- Tested all 5 student endpoints with cURL

**10/11/25 - Courses API**
- Built GET all courses endpoint
- Built POST create course endpoint
- Tested course endpoints

---

## Week 5 (Oct 12-18): Security & Completion

**10/13/25 - Authentication Implementation**
- Created auth.php for Bearer token validation
- Implemented authenticateRequest() function
- Tested token validation against database

**10/14/25 - Enrollments API (Milestone 4)**
- Built GET all enrollments endpoint (secured)
- Built POST enroll student endpoint (secured)
- Built DELETE remove enrollment endpoint (secured)
- Built GET student's courses endpoint (secured)

**10/15/25 - Testing & Validation**
- Tested all secured endpoints with Bearer token
- Tested all secured endpoints without token (verified 401)
- Created test_commands.txt with all cURL examples
- Built HTML test interface (test.html)

**10/16/25 - Documentation Start**
- Started Marp slides for service description
- Created database structure slides
- Documented all API endpoints

**10/17/25 - Slides Completion**
- Completed all 5 Marp slide decks (30 slides total)
- Fixed formatting issues for PDF export
- Created main presentation (17 slides)
- Took screenshots of API responses

**10/18/25 - Final Submission**
- Created plan.md and progress.md
- Uploaded all code to GitHub
- Final testing of all 10 endpoints
- Verified all deliverables complete
- Submitted on Canvas

---

## Milestone Status

**Milestone 1 (HW3) - 10/04/25** 
- Database design complete
- Sample data inserted
- Status: 2 days late but complete

**Milestone 3 (Tutorials) - 10/15/25** 
- First draft of tutorials complete
- All documentation written
- Status: Late but complete before final deadline

**Milestone 4 (APIs) - 10/17/25** 
- All 10 REST APIs implemented
- Security features complete
- Status: 3 days late but fully functional

**Final Submission - 10/18/25** 
- All components complete
- Submitted on deadline

---