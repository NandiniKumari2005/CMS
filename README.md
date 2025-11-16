# UIT – College Information System

University of Technology (UIT) Information System is a small, DBMS-focused web application built with **PHP** and **MySQL**. It provides an admin-first interface for managing departments, courses, students, faculty, notices, and documents, with read-only student and faculty views.

## 1. Tech Stack

- **Backend:** PHP (procedural, mysqli, prepared statements)
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **Database:** MySQL (`uit_college`)
- **Server:** XAMPP / Apache (tested with `http://localhost/UIT/`)

## 2. Features by Role

### Admin (fully functional)

- **Authentication**
  - Admin login with email + password (bcrypt hashed).
- **Department Management**
  - Add / Edit / Delete / List departments.
- **Course Management**
  - Add / Edit / Delete / List courses, linked to departments.
- **Student Records**
  - Add / Update / Delete / List students, linked to courses.
- **Faculty Records**
  - Add / Update / Delete / List faculty, linked to departments.
- **Notices**
  - Publish / Edit / Delete notices.
  - Homepage shows latest notices.
- **Documents / Timetables**
  - Upload PDF documents (e.g., timetables, calendars).
  - View / Delete uploaded documents.
- **Reports (Mini Analytics)**
  - Students per course.
  - Faculty per department.
  - Export each report as CSV.

### Student (view-only)

- **View Course Information**
  - Course name, department, duration, eligibility.
- **View Faculty Directory**
  - Faculty name, department, qualification, email.
- **Other modules** (Attendance, Assignments, Internal Marks, Profile, etc.)

## Technology Stack

- PHP 8.0+, MySQL 8.0+, Bootstrap 5
- Apache with mod_rewrite
- Responsive design, mobile-friendly

## File Structure
```
/
├── admin/              # Admin panel
├── assets/            # Static files  
├── faculty/           # Faculty portal
├── student/           # Student portal
├── partials/          # Shared templates
├── uploads/           # File uploads (needs write permission)
├── index.php          # Homepage
├── config.php         # Configuration
├── schema.sql         # Database structure
└── .htaccess          # Server rules
```

## Default Admin Access
After database setup, run `/admin/seed_admin.php` to create:
- Email: `admin@uit.edu`
- Password: `admin123`

**Delete `seed_admin.php` after use for security!**

## Security Features
- Environment-based configuration
- SQL injection prevention
- XSS protection
- File upload restrictions
- Sensitive file blocking

---
**Ready to deploy! 🚀** See [HOSTING-SETUP.md](HOSTING-SETUP.md) for deployment guide.
