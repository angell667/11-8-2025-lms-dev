<?php
/**
 * Edit Courses Entry Point
 * 
 * This file serves as the entry point for editing enrolled courses.
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Include the CourseController
require_once __DIR__ . '/controllers/CourseController.php';

// Initialize the controller
$controller = new CourseController();

// Display the edit courses page
$controller->editCourses();