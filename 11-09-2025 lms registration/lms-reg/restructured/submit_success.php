<?php
/**
 * Submit Success Entry Point
 * 
 * This file serves as the entry point for the success page after course registration.
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Include the CourseController
require_once __DIR__ . '/controllers/CourseController.php';

// Initialize the controller
$controller = new CourseController();

// Display the success page
$controller->showSuccessPage();