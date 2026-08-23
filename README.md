# Planora – Study Planner

Planora is a web-based **Study Planner and Academic Resource Management System** designed to help students organize their studies, manage tasks, and access useful academic resources in one place.

The project provides a simple platform where users can create and manage study tasks, track completed work, maintain personal tasks, and access uploaded notes and Previous Year Questions (PYQs).

## 🎯 Project Objective

The main objective of Planora is to provide students with a centralized platform for:

- Managing academic and personal study tasks
- Tracking task completion
- Organizing study-related resources
- Accessing notes and Previous Year Questions (PYQs)
- Maintaining a simple and easy-to-use study dashboard
- Providing user authentication through registration and login

## ✨ Features

### 👤 User Management
- User registration
- User login and logout
- Session-based authentication
- User management

### 📋 Task Management
- Add new study tasks
- View tasks
- Edit tasks
- Delete tasks
- Mark tasks as completed
- Manage academic tasks

### 📝 Personal Tasks
- Add personal study tasks
- View personal tasks
- Edit personal tasks
- Delete personal tasks

### 📚 Study Resources
- Upload study notes
- View uploaded notes
- Delete notes
- Upload Previous Year Questions (PYQs)
- View PYQs
- Delete PYQs
- Store uploaded files in the project

### 📊 Dashboard
- Central dashboard for accessing major features
- Task and study-resource management from one place

## 🛠️ Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP

### Database
- MySQL / MariaDB

### Development Environment
- XAMPP
- phpMyAdmin
- Apache
- MySQL

## 💻 System Requirements

Before running the project, install:

1. **XAMPP**
   - Apache
   - MySQL

2. **Web Browser**
   - Google Chrome, Microsoft Edge, Firefox, or any modern browser

3. **PHP**
   - PHP 8.x recommended

4. **MySQL / MariaDB**
   - MySQL or the MariaDB version bundled with XAMPP

## 📁 Project Structure

```text
Study_Planner_Project/
│
├── add_personal_task.php
├── add_task.php
├── complete_task.php
├── dashboard.php
├── database.sql
├── db.php
├── delete_notes.php
├── delete_personal_task.php
├── delete_pyq.php
├── delete_task.php
├── edit_personal_task.php
├── edit_task.php
├── login.php
├── logout.php
├── manage_tasks.php
├── register.php
├── upload_notes.php
├── upload_pyq.php
├── users.php
├── view_notes.php
├── view_pyq.php
├── view_tasks.php
│
└── uploads/
    └── Uploaded notes, PYQs and other study resources
```

## ⚙️ Installation and Setup

### 1. Install XAMPP

Download and install XAMPP on your computer.

Start:

- Apache
- MySQL

### 2. Copy the Project

Copy the `Study_Planner_Project` folder into:

```text
C:/xampp/htdocs/
```

The project should be available at:

```text
C:/xampp/htdocs/Study_Planner_Project/
```

### 3. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Create a database for the project.

For example:

```text
study_planner
```

Then import:

```text
database.sql
```

into the newly created database.

### 4. Configure Database Connection

Open:

```text
db.php
```

Update the database configuration according to your XAMPP/MySQL setup.

Typical local XAMPP configuration:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "study_planner";
```

Use the actual variable names already present in your `db.php` file if they differ.

### 5. Run the Project

Open your browser and visit:

```text
http://localhost/Study_Planner_Project/
```

You can register a new account and start using the Study Planner.

## 🗄️ Database

The database structure is provided in:

```text
database.sql
```

The database is used to store application data such as:

- User information
- Study tasks
- Personal tasks
- Notes
- Previous Year Questions
- Task completion information

## 🔐 Authentication

Planora uses PHP-based authentication and sessions to manage logged-in users.

The main authentication pages are:

- `register.php` – Create an account
- `login.php` – Login
- `logout.php` – Logout
- `users.php` – User management

## 📖 Main Modules

| Module | Purpose |
|---|---|
| Authentication | Registration, login and logout |
| Dashboard | Main project interface |
| Tasks | Create, edit, delete and complete study tasks |
| Personal Tasks | Manage personal study activities |
| Notes | Upload and view study notes |
| PYQs | Upload and access Previous Year Questions |
| User Management | Manage registered users |

## 🔄 Basic Workflow

```text
User
  ↓
Register / Login
  ↓
Dashboard
  ↓
 ┌───────────────┬────────────────┬────────────────┐
 ↓               ↓                ↓
Study Tasks   Personal Tasks   Study Resources
 ↓               ↓                ↓
Add/Edit/      Add/Edit/       Notes / PYQs
Delete         Delete              ↓
 ↓                                View
Complete
```

## 🚀 Future Enhancements

The project can be extended with:

- Admin, Teacher and Student role-based access
- Task deadlines and reminders
- Calendar integration
- Email notifications
- Search and filtering
- Subject-wise task organization
- Progress statistics and charts
- Mobile responsive UI
- File type and file size validation
- Password hashing and stronger authentication
- AJAX-based task updates
- REST API integration
- Cloud deployment
- Online database hosting

## 🔒 Security Improvements

For a production version, the following should be implemented:

- Password hashing using `password_hash()`
- Password verification using `password_verify()`
- Prepared statements for database queries
- CSRF protection
- Server-side validation
- File upload validation
- File size restrictions
- Secure session configuration
- Access control for uploaded resources

## 📌 Project Type

**Academic Mini Project**

**Project Name:** Planora – Study Planner

**Category:** Web Application / Student Productivity System

**Backend:** PHP

**Database:** MySQL / MariaDB

## 👩‍💻 Development

This project is developed as an academic web development project to demonstrate:

- PHP programming
- MySQL database connectivity
- CRUD operations
- Authentication and sessions
- File uploads
- Database-driven web applications
- Frontend and backend integration

## 📄 License

This project is intended primarily for academic and educational purposes.
