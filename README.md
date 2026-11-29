
# EduManage - OOP Student Management System

## Project Overview

EduManage is a PHP-based Student Management System
developed as a mini project for Lecture 06 of the
Web Development II course.

The project demonstrates the practical implementation
of Object-Oriented Programming (OOP) principles
in PHP through a modern and responsive dashboard.

## Project Objectives

- Understand Object-Oriented Programming in PHP.
- Implement classes and objects.
- Apply encapsulation and abstraction.
- Use interfaces and polymorphism.
- Implement constructors and typed properties.
- Validate user input before creating objects.
- Manage students, courses, and enrollments.
- Display dynamic information using PHP and HTML.

## Features

- Modern and responsive dashboard
- Student registration
- Multiple record registration
- Course management
- Enrollment management
- Student and course statistics
- Server-side input validation
- Email address validation
- Duplicate enrollment prevention
- Conflicting record detection
- Dynamic HTML tables
- Temporary array-based data storage
- Polymorphism demonstration
- Success and error messages
- Reset functionality

## Technologies Used

| Technology | Purpose |
|------------|---------|
| PHP 8+ | Backend development and OOP |
| HTML5 | Web page structure |
| CSS3 | User interface design |
| JavaScript | Dynamic form interaction |
| XAMPP | Local development environment |
| Apache | Web server |
| Git | Version control |
| GitHub | Source code hosting |

## Object-Oriented Programming Concepts

The project implements the following OOP concepts:

- Classes and Objects
- Constructors
- Typed Properties
- Access Modifiers
- Encapsulation
- Abstraction
- Interfaces
- Polymorphism
- Object Relationships
- Getter Methods
- Static Methods
- Class Constants
- Namespaces

## Class Structure

| Class / Interface | Responsibility |
|-------------------|----------------|
| Student | Manages student information |
| Course | Manages course information |
| Enrollment | Connects students with courses |
| Printable | Defines a common display contract |
| Validator | Validates submitted information |
| Renderer | Safely displays object information |

## Project Structure

    oop-student-management-system/
    |
    |-- index.php
    |-- style.css
    |-- README.md

### File Description

- index.php:
  Contains PHP classes, interfaces, validation,
  application logic, HTML, and JavaScript.

- style.css:
  Contains all styling, dashboard design,
  form styling, tables, and responsive layouts.

- README.md:
  Contains project documentation and instructions.

## System Workflow

1. The user enters student and course information.
2. The form submits information using the POST method.
3. The Validator class checks the submitted information.
4. Valid data is used to create Student and Course objects.
5. Enrollment objects connect students with courses.
6. Objects are temporarily stored in PHP arrays.
7. The system displays statistics and registration records.
8. The Renderer class demonstrates polymorphism
   through the Printable interface.

## Installation and Setup

### Requirements

- PHP 8.0 or higher
- XAMPP
- Apache Web Server
- Web Browser
- Visual Studio Code (Optional)

### Step 1: Clone the Repository

    git clone https://github.com/YOUR_USERNAME/oop-student-management-system.git

### Step 2: Move the Project

Copy the project folder into the XAMPP htdocs directory:

    C:\xampp\htdocs\oop-student-management-system

### Step 3: Start Apache

Open the XAMPP Control Panel and start Apache.

MySQL is not required for this project.

### Step 4: Run the Application

Open the following URL in your web browser:

    http://localhost/oop-student-management-system/

## Sample Test Data

| Student ID | Student Name | Email |
|------------|--------------|-------|
| 1001 | Ahmad Rahimi | ahmad@example.com |
| 1002 | Ali Karimi | ali@example.com |
| 1003 | Sara Ahmadi | sara@example.com |

| Student ID | Course Code | Course Title | Credits |
|------------|-------------|--------------|---------|
| 1001 | CS101 | Web Development | 3 |
| 1002 | CS102 | Artificial Intelligence | 4 |
| 1003 | CS101 | Web Development | 3 |

### Expected Output

- Total Students: 3
- Total Courses: 2
- Total Enrollments: 3

## Validation Rules

- Student ID must be a positive integer.
- Student name cannot be empty.
- Email address must be valid.
- Course code must be valid.
- Course title cannot be empty.
- Course credits must be between 1 and 6.
- Duplicate enrollments are not allowed.
- Conflicting student information is not allowed.
- Conflicting course information is not allowed.
- Maximum 50 records per submission.

## Data Storage

The application uses temporary PHP arrays to store
Student, Course, and Enrollment objects during
the current HTTP request.

No database or permanent storage is required.

## Test Cases

| Test Case | Expected Result |
|-----------|-----------------|
| Valid information | Successful registration |
| Empty student name | Validation error |
| Invalid email | Validation error |
| Negative student ID | Validation error |
| Invalid course credits | Validation error |
| Duplicate enrollment | Registration rejected |
| Multiple students | Records displayed |
| Shared course | Single Course object |
| Different Printable objects | Polymorphic output |

These are expected test results and should be verified
by running the application locally.

## Project Limitations

- No permanent data storage.
- No database integration.
- No authentication system.
- No administrator accounts.
- Records are temporary.
- All PHP classes are organized in a single PHP file.
- Separate class files and Composer autoloading
  are not implemented in this simplified version.

## Future Improvements

- MySQL database integration
- Student authentication
- Administrator dashboard
- Student record editing
- Student record deletion
- Course search and filtering
- Permanent enrollment storage
- Separate class files
- Composer autoloading
- Export reports to PDF

## Course Information

- Course: Web Development II
- Lecture: 06
- Topic: Object-Oriented Programming in PHP
- Project: Student Management System
- Faculty: Computer Science
- University: Kabul University

## Conclusion

This project demonstrates the practical application
of Object-Oriented Programming principles in PHP.

It provides a simple, organized, and responsive
student management system using classes, objects,
encapsulation, interfaces, polymorphism, validation,
and temporary array-based storage.

## Author

Developed as an academic mini project for the
Web Development II course.

---

EduManage | Web Development II | PHP OOP
