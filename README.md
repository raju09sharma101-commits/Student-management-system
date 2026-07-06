# Student Management System

A simple **Student Management System** developed using **Core PHP (OOP)** and **MySQL**. The application provides secure login functionality and allows authenticated users to manage student records through Create, Read, Update, and Delete (CRUD) operations.

---

## Features

- User Login Authentication using PHP Sessions
- Secure Session Management
- Add New Student
- View All Students
- Edit Student Details
- Delete Student Records
- Logout Functionality
- Responsive HTML & CSS Interface
- Object-Oriented PHP Structure
- MySQL Database Integration

---

## Technologies Used

### Frontend
- HTML5
- CSS3

### Backend
- PHP (Object-Oriented Programming)

### Database
- MySQL

### Server
- XAMPP / Apache

---

## Student Information

The system stores the following details:

- Student Name
- Gender
- Date of Birth
- Email Address
- Phone Number
- Address
- Course
- Record Creation Date & Time

---

## Project Structure

```
Student-Management-System/
│
├── login.php
├── register.php
├── dashboard.php
├── logout.php
├── config.php
├── database.sql
├── README.md
└── assets/
    ├── css/
    └── images/
```

---

## Database

Database Name

```
Raju
```

Table Name

```
student_db
```

---

## Installation

### Step 1

Clone the repository.

```bash
git clone https://github.com/your-username/student-management-system.git
```

### Step 2

Move the project folder into the **htdocs** directory.

Example:

```
C:\xampp\htdocs\Student-Management-System
```

### Step 3

Start **Apache** and **MySQL** using XAMPP.

### Step 4

Create a MySQL database.

```
Raju
```

Import the SQL file into the database.

### Step 5

Update the database connection if required.

```php
$conn = mysqli_connect(
    "localhost",
    "root",
    "toor",
    "Raju"
);
```

### Step 6

Open your browser.

```
http://localhost/Student-Management-System/
```

---

## CRUD Operations

### Create
Add a new student record.

### Read
Display all students in a table.

### Update
Modify existing student information.

### Delete
Remove student records from the database.

---

## Login System

The application uses PHP Sessions for authentication.

Features include:

- Session Login
- Session Validation
- Logout
- Unauthorized Access Protection

---

## Screenshots

You can add screenshots here.

```
screenshots/
│
├── login-page.png
├── dashboard.png
├── add-student.png
├── edit-student.png
└── student-list.png
```

---

## Future Improvements

- Search Students
- Pagination
- Profile Picture Upload
- Password Encryption
- Email Verification
- Form Validation
- Student Attendance Module
- Student Marks Module
- Export to PDF & Excel

---

## Author

**Raju Sharma**

GitHub:
https://github.com/raju09sharma.101-commits

---

## License

This project is created for educational purposes and is free to use and modify.
