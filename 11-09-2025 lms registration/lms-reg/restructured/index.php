<?php
/**
 * Main Entry Point
 * 
 * This file serves as the entry point for the LMS Course Registration System.
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Include the HomeController
require_once __DIR__ . '/controllers/HomeController.php';

// Initialize the controller
$controller = new HomeController();

// Display the home page
$controller->index();