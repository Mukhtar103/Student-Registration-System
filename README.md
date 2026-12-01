
# EduRegister - Student Registration System

## Project Overview

EduRegister is a PHP and MySQL-based Student
Registration System developed as an academic
mini project for Lecture 07 of the
Web Development II course.

The project demonstrates database connectivity,
server-side validation, prepared statements,
and persistent student data storage using PDO.

## Project Objectives

- Understand PHP and MySQL database connectivity.
- Create a relational database and students table.
- Establish a database connection using PDO.
- Implement server-side input validation.
- Use prepared statements and named placeholders.
- Prevent SQL injection through parameter binding.
- Prevent duplicate email registrations.
- Store student information permanently.
- Retrieve automatically generated student IDs.
- Handle database exceptions safely.

## Features

- Modern and responsive user interface
- Student registration form
- Full name validation
- Email address validation
- Optional phone number
- Department selection
- PDO database connection
- Prepared SQL statements
- Named placeholders
- Duplicate email prevention
- Persistent database storage
- Automatic student ID generation
- Student registration statistics
- Database connection status
- Success and error messages
- Sticky form fields
- CSRF protection
- Safe HTML output
- Reset form functionality

## Technologies Used

| Technology | Purpose |
|------------|---------|
| PHP 8+ | Backend development |
| MySQL | Database management |
| PDO | Database connectivity |
| SQL | Database operations |
| HTML5 | Page structure |
| CSS3 | User interface design |
| XAMPP | Local development environment |
| Apache | Web server |
| phpMyAdmin | Database administration |
| Git | Version control |
| GitHub | Source code hosting |

## Project Structure

    php-student-registration-system/
    |
    |-- index.php
    |-- style.css
    |-- README.md

## File Description

### index.php

Contains the Database class, StudentRepository
class, validation functions, form processing,
database operations, session management,
and HTML structure.

### style.css

Contains the complete user interface design,
dashboard cards, registration form, buttons,
alert messages, and responsive layouts.

### README.md

Contains project documentation, database setup,
installation instructions, and test cases.

## Class Structure

| Class | Responsibility |
|-------|----------------|
| Database | Establishes the PDO connection |
| StudentRepository | Inserts and counts students |

Both classes are organized in a single PHP
file to meet the simplified project structure.

## Database Design

Database Name: webdev2

Table Name: students

| Column | Data Type | Constraint |
|--------|-----------|------------|
| id | INT UNSIGNED | Primary Key, Auto Increment |
| name | VARCHAR(100) | NOT NULL |
| email | VARCHAR(150) | NOT NULL, UNIQUE |
| phone | VARCHAR(30) | NULL |
| department | VARCHAR(100) | NOT NULL |
| created_at | TIMESTAMP | CURRENT_TIMESTAMP |

## Database Setup

Open phpMyAdmin and execute the following SQL:

```sql
CREATE DATABASE IF NOT EXISTS webdev2
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE webdev2;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
```

If the students table already exists from a
previous lab, inspect its structure.

If only the department column is missing,
execute the following SQL:

```sql
ALTER TABLE students
ADD COLUMN department VARCHAR(100)
NOT NULL DEFAULT 'Unspecified';
```

Run this command only if the department column
does not already exist.

Verify that the email column has a UNIQUE
constraint and that the remaining columns
match the required schema.

## Database Configuration

| Configuration | Value |
|---------------|-------|
| Host | 127.0.0.1 |
| Port | 3306 |
| Database | webdev2 |
| Username | root |
| Password | Empty |
| Character Set | utf8mb4 |

These settings are intended for local XAMPP
development only.

For other environments, configure:

- DB_HOST
- DB_PORT
- DB_NAME
- DB_USER
- DB_PASSWORD

Never commit real database credentials to GitHub.
Use a restricted database account outside the
local demonstration environment.

## System Workflow

1. The user enters student information.
2. The form submits data using the POST method.
3. PHP validates all submitted information.
4. The system checks the database connection.
5. PDO prepares the INSERT statement.
6. Student information is bound to parameters.
7. The SQL statement is executed.
8. MySQL stores the student record.
9. PHP retrieves the generated student ID.
10. The user is redirected to the success page.

## Installation and Setup

### Requirements

- PHP 8.0 or higher
- PDO MySQL extension
- MySQL or MariaDB
- XAMPP
- Apache Web Server
- Web Browser

### Step 1: Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/php-student-registration-system.git
```

### Step 2: Move the Project

Copy the project folder into the XAMPP
htdocs directory:

    C:\xampp\htdocs\php-student-registration-system

### Step 3: Start XAMPP

Open the XAMPP Control Panel.

Start the following services:

- Apache
- MySQL

### Step 4: Create the Database

Open phpMyAdmin:

    http://localhost/phpmyadmin/

Execute the SQL statements provided in
the Database Setup section.

### Step 5: Run the Application

Open the following URL in your browser:

    http://localhost/php-student-registration-system/

## Sample Test Data

| Field | Value |
|-------|-------|
| Full Name | Ahmad Rahimi |
| Email | ahmad@example.com |
| Phone | Leave empty |
| Department | Software Engineering |

Use fictional student information only.

## Expected Output

After successful registration, the system
displays a success message and the student ID
generated by MySQL.

Example:

    Registration Successful!
    Generated Student ID: #1

The actual ID depends on existing database records.

## Validation Rules

- Student name is required.
- Name must not exceed 100 characters.
- Email address must be valid.
- Email must not exceed 150 characters.
- Duplicate email addresses are not allowed.
- Phone number is optional.
- Phone must not exceed 30 characters.
- Department must be selected.
- Invalid information must not be inserted.

## Security Features

- PDO prepared statements
- Parameter binding
- Server-side validation
- UNIQUE email constraint
- CSRF token verification
- HTML output escaping
- Generic database error messages
- Post/Redirect/Get pattern

## Test Cases

| Test Case | Expected Result |
|-----------|-----------------|
| Valid student data | Successful registration |
| Empty name | Validation error |
| Invalid email | Validation error |
| Duplicate email | Registration rejected |
| Empty phone | Saved as NULL |
| Invalid phone | Validation error |
| Missing department | Validation error |
| Refresh success page | No duplicate insertion |
| MySQL stopped | Database error message |
| Restart MySQL | Previous records remain |

## Project Limitations

- No authentication system.
- No administrator accounts.
- No student editing functionality.
- No student deletion functionality.
- No search or filtering functionality.
- Department choices are examples.
- All PHP classes are in one PHP file.
- Designed for local academic demonstration.

## Testing Status

PHP syntax and validation logic were checked.

Live MySQL integration requires testing
in a local XAMPP environment.

GitHub Pages does not execute PHP code.

## Future Improvements

- Student management dashboard
- Student record listing
- Update and delete operations
- Search and filtering
- Authentication and authorization
- Department management
- Report generation
- Database relationships
- Separate configuration files

## Course Information

- Course: Web Development II
- Lecture: 07
- Topic: PHP + MySQL Database Connection
- Project: Student Registration System
- Faculty: Computer Science

## Conclusion

This project demonstrates the practical use
of PHP and MySQL for developing dynamic
database-driven web applications.

It implements PDO connections, prepared
statements, input validation, duplicate
email prevention, exception handling,
and persistent database storage.

## Author

Developed as an academic mini project
for the Web Development II course.

---

EduRegister | Web Development II | Lecture 07
