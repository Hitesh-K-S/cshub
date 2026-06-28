# CS Hub — Computer Science Portal

A web-based portal for third-year Computer Science students and administrators to manage attendance, test results, study materials, and announcements.

## Features

### Student
- **Registration** — Create an account with roll number and password
- **Attendance View** — Monthly calendar view with color-coded present/absent days
- **Test Results** — View exam marks filtered by semester (1–6)
- **Study Materials** — Browse and download uploaded documents
- **Announcements** — Read admin-posted announcements

### Admin
- **Dashboard** — Paginated student list with delete option
- **Mark Attendance** — Record daily attendance for all students (Present/Absent)
- **View Attendance** — Query individual or whole-class attendance by date range
- **Manage Test Results** — Add, delete, and display results per semester
- **Manage Study Materials** — Upload and delete documents (PDF, DOCX, TXT, PNG, JPG)
- **Manage Announcements** — Post and delete announcements

## Tech Stack

- **Backend:** PHP 8.x
- **Frontend:** HTML5, CSS3, JavaScript (vanilla)
- **Database:** MySQL / MariaDB
- **Server:** Apache (XAMPP)

## Database

The `cshub` database contains 6 tables:

| Table | Description |
|---|---|
| `student_info` | Student personal details |
| `credentials` | Login credentials (bcrypt-hashed passwords) |
| `attendance` | Daily attendance records |
| `exam_results` | Per-subject marks per semester |
| `study_materials` | Uploaded file metadata |
| `announcements` | Admin announcements |

A SQL dump is included at [`cshub1.sql`](cshub1.sql) with sample data (25 students, attendance records, exam results, study materials, and announcements).

## Setup

1. Clone the repo into your web server directory (e.g., `htdocs` for XAMPP):
   ```bash
   git clone https://github.com/Hitesh-K-S/cshub.git
   ```

2. Import the database:
   ```bash
   mysql -u root -p cshub < cshub1.sql
   ```

3. Update database credentials in `db_connection.php` if needed.

4. Update the upload directory path in:
   - `student_dash/material/download.php`
   - `ad_dashboard/study_material/download.php`
   - `ad_dashboard/study_material/upload_study_material.php`
   
   Default: `C:/xampp/uploads/`

5. Start Apache and MySQL, then open `http://localhost/cshub` in your browser.

## Default Credentials

| Role | Username/ID | Password |
|---|---|---|
| Admin | `admin` | `123` |
| Student | (roll number from database) | as set during registration |

Sample roll numbers: `1`–`25` (passwords set during registration).

## Project Structure

```
cshub/
├── index.html                     # Landing page
├── about_us.html                  # About page
├── db_connection.php              # Shared DB connection
├── cshub1.sql                     # Database dump
├── bg_img/                        # Image assets
├── login/                         # Student & admin login
│   ├── login.html / login.php
│   └── admin_login.html / admin_login.php
├── registration/                  # Student registration
│   ├── register.html / register.php
│   ├── script.js
│   └── reg_styles.css
├── student_dash/                  # Student dashboard
│   ├── student_dashboard.php
│   ├── logout.php
│   ├── attendance/                # Monthly attendance calendar
│   ├── test_result/               # View test results
│   ├── material/                  # Download study materials
│   └── announcement/              # View announcements
└── ad_dashboard/                  # Admin panel
    ├── admin_dashboard.php
    ├── logout.php
    ├── delete_student.php
    ├── attendance/                # Mark & view attendance
    ├── test/                      # Manage test results
    ├── study_material/            # Upload & delete materials
    └── announcement/              # Post & delete announcements
```

## License

MIT
