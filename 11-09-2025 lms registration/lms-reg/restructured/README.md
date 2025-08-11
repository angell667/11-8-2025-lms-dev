# LMS Course Registration System

## Overview
This is a Learning Management System (LMS) Course Registration application that allows students to register for courses, view their enrollments, and manage their course selections. The system supports regular course registration as well as special cases like repeat, improve, and summer courses.

## Features
- Course registration with batch, program, and semester selection
- Support for regular and special course types (repeat, improve, summer)
- Course preview before final registration
- Edit existing course enrollments
- View all enrolled courses with filtering options
- Responsive design for all devices

## Project Structure
The project follows the MVC (Model-View-Controller) architecture:

```
├── assets/              # Static assets
│   ├── css/             # CSS stylesheets
│   ├── js/              # JavaScript files
│   └── images/          # Image files
├── config/              # Configuration files
│   ├── config.php       # Application configuration
│   └── database.php     # Database connection
├── controllers/         # Controllers
│   ├── HomeController.php     # Handles home page and initial form
│   └── CourseController.php   # Handles course operations
├── includes/            # Common includes
│   ├── header.php       # Common header
│   ├── footer.php       # Common footer
│   └── functions.php    # Utility functions
├── models/              # Data models
│   ├── Course.php       # Course model
│   └── Dropdown.php     # Dropdown data model
├── views/               # View templates
│   ├── home.php         # Home page view
│   ├── course_selection.php  # Course selection view
│   ├── edit_courses.php      # Edit courses view
│   ├── view_courses.php      # View courses view
│   └── submit_success.php    # Success page view
├── index.php            # Main entry point
├── course_selection.php # Course selection entry point
├── submit_course.php    # Course submission entry point
├── submit_success.php   # Success page entry point
├── edit.php             # Edit courses entry point
└── view.php             # View courses entry point
```

## Setup Instructions

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, etc.)

### Installation
1. Clone or download the repository to your web server directory
2. Import the database schema from `SQL_Imports/[7Aug-8-2025]lms_course_registration.sql`
3. Configure the database connection in `config/database.php`
4. Set the base URL in `config/config.php`
5. Ensure the web server has write permissions to the project directory
6. Access the application through your web browser

### Configuration
Edit the `config/config.php` file to customize:
- Application name
- Base URL
- Error reporting
- Session lifetime

## Usage
1. **Home Page**: Select batch, program, semester, and other details
2. **Course Selection**: Choose courses to register
3. **Preview**: Review selected courses before final registration
4. **Success**: Confirmation of successful registration
5. **View Courses**: View all enrolled courses with filtering options
6. **Edit Courses**: Modify existing course enrollments

## Security Features
- Input sanitization to prevent XSS attacks
- Prepared statements to prevent SQL injection
- Session management for secure user state
- Referrer validation for form submissions

## Credits
Developed as part of the LMS Course Registration System project.