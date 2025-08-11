<?php
/**
 * Course Selection Entry Point
 * 
 * This file serves as the entry point for the course selection page.
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Include the CourseController
require_once __DIR__ . '/controllers/CourseController.php';

// Initialize the controller
$controller = new CourseController();

// Display the course selection page
$controller->selectCourses();