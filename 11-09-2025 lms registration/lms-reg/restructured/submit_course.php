<?php
/**
 * Submit Course Entry Point
 * 
 * This file serves as the entry point for course registration submission.
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Include the CourseController
require_once __DIR__ . '/controllers/CourseController.php';

// Initialize the controller
$controller = new CourseController();

// Process course registration
$controller->registerCourses();