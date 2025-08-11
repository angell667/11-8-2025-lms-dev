<?php
/**
 * Home Controller
 * 
 * This controller handles the main registration page and initial form submission.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Dropdown.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../includes/functions.php';

class HomeController {
    private $dropdownModel;
    private $courseModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->dropdownModel = new Dropdown();
        $this->courseModel = new Course();
    }
    
    /**
     * Display the home page with registration form
     */
    public function index() {
        // Get dropdown data
        $batches = $this->dropdownModel->getBatches();
        $programs = $this->dropdownModel->getPrograms();
        $semesters = $this->dropdownModel->getSemesters();
        $terms = $this->dropdownModel->getTerms();
        
        // Check if form was submitted
        $showEnrollmentModal = false;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
            $this->processFormSubmission();
        }
        
        // Include the view
        include __DIR__ . '/../views/home.php';
    }
    
    /**
     * Process the form submission
     */
    private function processFormSubmission() {
        // Sanitize and validate input
        $semester = sanitize($_POST['semester'] ?? '');
        $batch = sanitize($_POST['batch'] ?? '');
        $program = sanitize($_POST['program'] ?? '');
        $start_date = sanitize($_POST['start_date'] ?? '');
        $end_date = sanitize($_POST['end_date'] ?? '');
        $year_code = sanitize($_POST['year_code'] ?? '');
        $course_type = sanitize($_POST['course_type'] ?? 'regular');
        $current_semester = sanitize($_POST['current_semester'] ?? '');
        $special_csn = sanitize($_POST['special_csn'] ?? '');
        
        // Validate required fields
        if (empty($semester) || empty($batch) || empty($program) || empty($start_date) || empty($end_date) || empty($year_code)) {
            $_SESSION['error'] = "All fields are required.";
            return;
        }
        
        // Check if enrollment exists for regular courses
        if ($course_type === 'regular' && $this->courseModel->checkEnrollmentExists($batch, $program, $semester)) {
            $_SESSION['show_enrollment_modal'] = true;
            return;
        }
        
        // Store form data in session
        $_SESSION['semester'] = $semester;
        $_SESSION['batch'] = $batch;
        $_SESSION['program'] = $program;
        $_SESSION['start_date'] = $start_date;
        $_SESSION['end_date'] = $end_date;
        $_SESSION['year_code'] = $year_code;
        $_SESSION['course_type'] = $course_type;
        $_SESSION['current_semester'] = $current_semester;
        $_SESSION['special_csn'] = $special_csn;
        
        // Redirect to course selection page
        redirect(BASE_URL . 'course_selection.php');
    }
}

// Initialize the controller if this file is accessed directly
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    $controller = new HomeController();
    $controller->index();
}