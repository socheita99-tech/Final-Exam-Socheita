# Student Management System

A web-based **Student Management System** developed using **Laravel 13** and **MySQL**. This project helps manage student information and departments efficiently.

## Project Information

| Item | Description |
|---|---|
| Project Name | Student Management System |
| Framework | Laravel 13 |
| PHP Version | PHP 8.3+ |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Project Type | Final Exam Project |
| Repository | [GitHub Repository](https://github.com/socheita99-tech/Final-Exam-Socheita) |

## Features

### 1. Authentication
- User Registration
- User Login
- User Logout

### 2. Student Management
- Add New Student
- View Student List
- View Student Details
- Edit Student Information
- Delete Student

### 3. Department Management
- Add New Department
- View Department List
- View Department Details
- Edit Department Information
- Delete Department

## Technologies Used

- Laravel 13
- PHP 8.3
- MySQL
- HTML5
- CSS3
- JavaScript
- Git
- GitHub

## Database Structure

The project includes the following database tables:

- `users`
- `departments`
- `students`
- `cache`
- `jobs`

## Installation Guide

### Step 1: Clone Repository

```bash
git clone https://github.com/socheita99-tech/Final-Exam-Socheita.git
```

### Step 2: Navigate to Project

```bash
cd Final-Exam-Socheita
```

### Step 3: Install Dependencies

```bash
composer install
npm install
npm run build
```

### Step 4: Configure Environment

Copy `.env.example` and rename the copy to `.env`.

```bash
php artisan key:generate
```

### Step 5: Configure MySQL Database

Open `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

Create the `student_management` database in MySQL before running migrations.

### Step 6: Run Migrations

```bash
php artisan migrate
```

### Step 7: Start the Application

```bash
php artisan serve
```

Open your browser:

http://127.0.0.1:8000

## Project Routes

| Module | URL |
|---|---|
| Login | `/` |
| Register | `/register` |
| Student List | `/students` |
| Add Student | `/students/create` |
| Department List | `/departments` |
| Add Department | `/departments/create` |

## GitHub Repository

[Final-Exam-Socheita](https://github.com/socheita99-tech/Final-Exam-Socheita)

## Author

**Student Management System – Final Exam Project**

Developed using Laravel 13 and MySQL.

## License

This project is developed for educational purposes.