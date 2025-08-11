<?php
/**
 * Course Controller
 * 
 * This controller handles course selection, registration, and management.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../includes/functions.php';

class CourseController {
    private $courseModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->courseModel = new Course();
    }
    
    /**
     * Display the course selection page
     */
    public function selectCourses() {
        // Check if session variables are set
        if (!isset($_SESSION['semester']) || !isset($_SESSION['batch']) || !isset($_SESSION['program'])) {
            redirect(BASE_URL . 'index.php');
        }
        
        // Get session variables
        $semester = $_SESSION['semester'];
        $batch = $_SESSION['batch'];
        $program = $_SESSION['program'];
        $start_date = $_SESSION['start_date'];
        $end_date = $_SESSION['end_date'];
        $year_code = $_SESSION['year_code'];
        $course_type = $_SESSION['course_type'] ?? 'regular';
        $current_semester = $_SESSION['current_semester'] ?? '';
        $special_csn = $_SESSION['special_csn'] ?? '';
        
        // Get available courses
        $courses = $this->courseModel->getAvailableCourses($semester, $batch, $program, $course_type);
        
        // Get enrolled courses (for checking already enrolled)
        $enrolled_courses = $this->courseModel->getEnrolledCourses($semester, $batch, $program, $year_code);
        
        // Check if form was submitted for preview
        $preview_courses = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['preview'])) {
            if (isset($_POST['selected_courses']) && is_array($_POST['selected_courses'])) {
                foreach ($_POST['selected_courses'] as $courseData) {
                    list($course_code, $course_title, $credit_hours) = explode('|', $courseData);
                    $preview_courses[] = [
                        'course_code' => $course_code,
                        'course_title' => $course_title,
                        'credit_hours' => $credit_hours
                    ];
                }
            } else {
                $_SESSION['error'] = "Please select at least one course.";
            }
        }
        
        // Include the view
        include __DIR__ . '/../views/course_selection.php';
    }
    
    /**
     * Process course registration
     */
    public function registerCourses() {
        // Check if session variables are set
        if (!isset($_SESSION['semester']) || !isset($_SESSION['batch']) || !isset($_SESSION['program'])) {
            redirect(BASE_URL . 'index.php');
        }
        
        // Check if form was submitted
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['register'])) {
            redirect(BASE_URL . 'course_selection.php');
        }
        
        // Get session variables
        $semester = $_SESSION['semester'];
        $batch = $_SESSION['batch'];
        $program = $_SESSION['program'];
        $start_date = $_SESSION['start_date'];
        $end_date = $_SESSION['end_date'];
        $year_code = $_SESSION['year_code'];
        $course_type = $_SESSION['course_type'] ?? 'regular';
        $current_semester = $_SESSION['current_semester'] ?? '';
        $special_csn = $_SESSION['special_csn'] ?? '';
        
        // Check if courses were selected
        if (!isset($_POST['selected_courses']) || !is_array($_POST['selected_courses']) || empty($_POST['selected_courses'])) {
            $_SESSION['error'] = "Please select at least one course.";
            redirect(BASE_URL . 'course_selection.php');
        }
        
        // Register courses
        $result = $this->courseModel->registerCourses(
            $_POST['selected_courses'],
            $semester,
            $current_semester,
            $batch,
            $program,
            $start_date,
            $end_date,
            $year_code,
            $special_csn,
            $course_type
        );
        
        if ($result) {
            $_SESSION['success'] = "Courses registered successfully!";
            $_SESSION['registration_success'] = true;
            
            // Clear session variables
            unset($_SESSION['semester']);
            unset($_SESSION['batch']);
            unset($_SESSION['program']);
            unset($_SESSION['start_date']);
            unset($_SESSION['end_date']);
            unset($_SESSION['year_code']);
            unset($_SESSION['course_type']);
            unset($_SESSION['current_semester']);
            unset($_SESSION['special_csn']);
            
            // Redirect to success page
            redirect(BASE_URL . 'submit_success.php');
        } else {
            $_SESSION['error'] = "Error registering courses. Please try again.";
            redirect(BASE_URL . 'course_selection.php');
        }
    }
    
    /**
     * Display the course edit page
     */
    public function editCourses() {
        // Check if session variables are set
        if (!isset($_SESSION['semester']) || !isset($_SESSION['batch']) || !isset($_SESSION['program'])) {
            redirect(BASE_URL . 'index.php');
        }
        
        // Get session variables
        $semester = $_SESSION['semester'];
        $batch = $_SESSION['batch'];
        $program = $_SESSION['program'];
        $year_code = $_SESSION['year_code'];
        
        // Get available courses
        $courses = $this->courseModel->getAvailableCourses($semester, $batch, $program);
        
        // Get enrolled courses
        $enrolled_courses = $this->courseModel->getEnrolledCourses($semester, $batch, $program, $year_code);
        
        // Include the view
        include __DIR__ . '/../views/edit_courses.php';
    }
    
    /**
     * Toggle course enrollment via AJAX
     */
    public function toggleCourse() {
        // Check if request is AJAX
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
            exit;
        }
        
        // Check if required parameters are set
        $required = ['course_code', 'course_title', 'credit_hours', 'semester', 'batch', 'program', 'year', 'checked'];
        foreach ($required as $param) {
            if (!isset($_POST[$param])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => "Missing parameter: {$param}"]);
                exit;
            }
        }
        
        // Get parameters
        $course_code = sanitize($_POST['course_code']);
        $course_title = sanitize($_POST['course_title']);
        $credit_hours = sanitize($_POST['credit_hours']);
        $semester = sanitize($_POST['semester']);
        $batch = sanitize($_POST['batch']);
        $program = sanitize($_POST['program']);
        $year = sanitize($_POST['year']);
        $checked = (bool)$_POST['checked'];
        
        // Toggle course enrollment
        $result = $this->courseModel->toggleCourseEnrollment(
            $course_code,
            $course_title,
            $credit_hours,
            $semester,
            $batch,
            $program,
            $year,
            $checked
        );
        
        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
    
    /**
     * Display the view courses page
     */
    public function viewCourses() {
        // Get all enrolled courses grouped by CSN
        $result = $this->courseModel->getAllEnrolledCoursesGrouped();
        
        if ($result) {
            $groupedData = $result['data'];
            $filterMap = $result['filterMap'];
        } else {
            $groupedData = [];
            $filterMap = [];
        }
        
        // Include the view
        include __DIR__ . '/../views/view_courses.php';
    }
    
    /**
     * Display the registration success page
     */
    public function showSuccessPage() {
        // Check if registration was successful
        if (!isset($_SESSION['registration_success']) || $_SESSION['registration_success'] !== true) {
            redirect(BASE_URL . 'index.php');
        }
        
        // Clear the flag
        unset($_SESSION['registration_success']);
        
        // Include the view
        include __DIR__ . '/../views/submit_success.php';
    }
}

// Handle AJAX requests if this file is accessed directly
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    $controller = new CourseController();
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'toggleCourse':
                $controller->toggleCourse();
                break;
            default:
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
                exit;
        }
    }
}