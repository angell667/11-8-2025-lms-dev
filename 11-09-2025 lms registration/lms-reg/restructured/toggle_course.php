<?php
/**
 * Toggle Course Entry Point
 * 
 * This file serves as the entry point for AJAX requests to toggle course enrollment status.
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Include the CourseController
require_once __DIR__ . '/controllers/CourseController.php';

// Initialize the controller
$controller = new CourseController();

// Handle the AJAX request to toggle course enrollment
$controller->toggleCourse();