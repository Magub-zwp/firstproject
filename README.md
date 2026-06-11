# 🚀 MaGub - Project & Task Management System (Refactored)

A modern, responsive, and secure project management system built with PHP and MySQL. 

**Note for Reviewers/Interviewers:** This project originated as a Year 2 university assignment and has been **heavily refactored** to demonstrate modern software engineering practices, including Object-Oriented PHP, prepared statements (PDO) for security, and a completely revamped UI using Bootstrap 5.

## 🌟 Project Evolution & Refactoring Journey
- **Architecture Upgrade:** Transitioned from legacy Procedural PHP to a clean **Object-Oriented Programming (OOP)** approach, separating logic into manageable classes (`Auth`, `Database`, `Project`, `Task`, `Notification`).
- **Security Enhancements:** Implemented PDO Prepared Statements to completely prevent SQL Injection. Added CSRF (Cross-Site Request Forgery) token validation on all forms to secure user interactions.
- **Modern UI/UX:** Replaced the old design with a premium **Dark Theme & Glassmorphism** aesthetic using Bootstrap 5 and custom CSS (featuring heartbeat animations and responsive layouts).
- **Database Optimization:** Fixed compatibility issues with MySQL 8.0 strict mode (`ONLY_FULL_GROUP_BY`) and established proper relational structures (Foreign Keys with Cascade mapping).
- **New Features:** Added a dynamic Dashboard with Chart.js analytics, a task commenting system for team collaboration, and a smart notification system.

## 💻 Tech Stack
* **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript (Vanilla ES6), Chart.js
* **Backend:** PHP (v7.x / 8.x) - OOP architecture
* **Database:** MySQL / MariaDB (InnoDB) via PDO

## 🚀 Key Features
* **Role-based Access Control (RBAC):** Distinct permissions for `admin` and `employee`.
* **Dashboard Analytics:** Visual breakdown of project status and pending tasks.
* **Project & Task CRUD:** Full management lifecycle for projects and their sub-tasks.
* **Real-time Progress Calculation:** Project progress automatically updates based on completed tasks.
* **Collaboration:** Task-specific commenting system.
* **Notification System:** Alerts for assigned tasks and impending deadlines.
* **Data Export:** Generate CSV reports for projects.

## 🛠️ Installation & Setup (For Local Development)
1. Clone this repository: 
   ```bash
   git clone https://github.com/Magub-zwp/firstproject.git
   ```
2. Move the folder to your local server directory (e.g., `htdocs` for XAMPP).
3. Create a database named `projectX` in MySQL/phpMyAdmin.
4. Import the `worktaskdb.sql` file into your database.
5. Update the database credentials in `class/Database.php`:
   ```php
   private $host = "localhost";
   private $db_name = "projectX";
   private $username = "root";
   private $password = "";
   ```
6. Open your browser and navigate to `http://localhost/firstproject`.

### 🔑 Default Admin Account
- **Username:** `admin`
- **Password:** `admin1234`
