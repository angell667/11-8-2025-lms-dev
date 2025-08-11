<?php
/**
 * Course Model
 * 
 * This class handles all database operations related to courses.
 */

require_once __DIR__ . '/../config/database.php';

class Course {
    // Database connection and table name
    private $conn;
    private $table_enrolled = 'enrolled_courses';
    private $table_scheme = 'scheme_of_study';
    
    // Constructor with database connection
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Get available courses based on criteria
     * 
     * @param string $semester Semester identifier
     * @param string $batch Batch identifier
     * @param string $program Program name
     * @param string $course_type Course type (regular, repeat, etc.)
     * @return array|false Array of courses or false on failure
     */
    public function getAvailableCourses($semester, $batch, $program, $course_type = 'regular') {
        try {
            // If special type selected: show full scheme of study for the batch (no semester filter)
            if (in_array(strtolower($course_type), ['repeat', 'improve', 'summer', 'repeat/improve/summer'])) {
                $sql = "SELECT * FROM {$this->table_scheme} WHERE LOWER(batch) = LOWER(?) AND LOWER(program) = LOWER(?) ORDER BY semester ASC";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ss", $batch, $program);
            } else {
                // Regular (unchanged)
                $sql = "SELECT * FROM {$this->table_scheme} WHERE semester = ? AND LOWER(batch) = LOWER(?) AND LOWER(program) = LOWER(?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("sss", $semester, $batch, $program);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            $courses = [];
            while ($row = $result->fetch_assoc()) {
                $courses[] = $row;
            }
            
            return $courses;
        } catch (Exception $e) {
            error_log("Error fetching available courses: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get enrolled courses based on criteria
     * 
     * @param string $semester Semester identifier
     * @param string $batch Batch identifier
     * @param string $program Program name
     * @param string $year Year code
     * @return array|false Array of enrolled courses or false on failure
     */
    public function getEnrolledCourses($semester, $batch, $program, $year) {
        try {
            $sql_enrolled = "SELECT course_code FROM {$this->table_enrolled} WHERE semester = ? AND batch = ? AND program = ? AND CSN LIKE ?";
            $likeCSN = "%_" . $batch . "-" . strtolower($program) . "_S" . $semester . "_" . $year;
            $stmt = $this->conn->prepare($sql_enrolled);
            $stmt->bind_param("ssss", $semester, $batch, $program, $likeCSN);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $enrolled_courses = [];
            while ($row = $result->fetch_assoc()) {
                $enrolled_courses[] = $row['course_code'];
            }
            
            return $enrolled_courses;
        } catch (Exception $e) {
            error_log("Error fetching enrolled courses: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Register courses for a student
     * 
     * @param array $course_data Array of course data
     * @param string $semester Semester identifier
     * @param string $current_semester Current semester (for special cases)
     * @param string $batch Batch identifier
     * @param string $program Program name
     * @param string $start_date Start date
     * @param string $end_date End date
     * @param string $year Year code
     * @param string $csn_custom Custom CSN (optional)
     * @param string $course_type Course type
     * @return bool True on success, false on failure
     */
    public function registerCourses($course_data, $semester, $current_semester, $batch, $program, $start_date, $end_date, $year, $csn_custom = '', $course_type = 'regular') {
        try {
            $success = true;
            
            foreach ($course_data as $courseData) {
                list($course_code, $course_title, $credit_hours) = explode('|', $courseData);

                // For CSN generation: if repeat/improve/summer use new rules, otherwise keep old behavior
                $is_special = in_array(strtolower($course_type), ['repeat', 'improve', 'summer', 'repeat/improve/summer']);

                // Determine semester value to save/display:
                // - For special case, prefer current_semester if provided, else fall back to semester.
                $sem_to_save = $is_special ? ($current_semester ?: $semester) : $semester;

                if ($is_special) {
                    // If user provided csn_custom, honor it; else build special CSN.
                    if (!empty($csn_custom)) {
                        $final_csn = $csn_custom;
                    } else {
                        $final_csn = generate_special_csn($this->conn, $course_code, $batch, $program, $sem_to_save, $year);
                    }
                } else {
                    // Regular (unchanged)
                    $final_csn = !empty($csn_custom) 
                        ? $csn_custom 
                        : $course_code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . "_{$year}";
                }

                $stmt = $this->conn->prepare(
                    "INSERT INTO {$this->table_enrolled} (course_code, course_title, credit_hours, semester, batch, program, start_date, end_date, CSN) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("sssssssss", $course_code, $course_title, $credit_hours, $sem_to_save, $batch, $program, $start_date, $end_date, $final_csn);
                
                if (!$stmt->execute()) {
                    $success = false;
                    error_log("Error registering course {$course_code}: " . $stmt->error);
                }
            }
            
            return $success;
        } catch (Exception $e) {
            error_log("Error registering courses: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if enrollment exists for given criteria
     * 
     * @param string $batch Batch identifier
     * @param string $program Program name
     * @param string $semester Semester identifier
     * @return bool True if enrollment exists, false otherwise
     */
    public function checkEnrollmentExists($batch, $program, $semester) {
        try {
            $stmt = $this->conn->prepare("SELECT CSN FROM {$this->table_enrolled} WHERE batch = ? AND program = ? AND semester = ?");
            $stmt->bind_param("sss", $batch, $program, $semester);
            $stmt->execute();
            $result = $stmt->get_result();
            
            return $result->num_rows > 0;
        } catch (Exception $e) {
            error_log("Error checking enrollment: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Toggle course enrollment status
     * 
     * @param string $course_code Course code
     * @param string $course_title Course title
     * @param string $credit_hours Credit hours
     * @param string $semester Semester identifier
     * @param string $batch Batch identifier
     * @param string $program Program name
     * @param string $year Year code
     * @param bool $checked Whether to add (true) or remove (false) the course
     * @return array Status and message
     */
    public function toggleCourseEnrollment($course_code, $course_title, $credit_hours, $semester, $batch, $program, $year, $checked) {
        try {
            $csn = $course_code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . '_' . $year;
            $start_date = date("Y-m-d");
            $end_date = date("Y-m-d", strtotime("+4 months"));
            
            if ($checked) {
                $stmt = $this->conn->prepare("INSERT IGNORE INTO {$this->table_enrolled} (course_code, course_title, credit_hours, semester, batch, program, start_date, end_date, CSN) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssssss", $course_code, $course_title, $credit_hours, $semester, $batch, $program, $start_date, $end_date, $csn);
                $stmt->execute();
                return ["status" => "added", "message" => "✅ Course added successfully."];
            } else {
                $stmt = $this->conn->prepare("DELETE FROM {$this->table_enrolled} WHERE course_code = ? AND semester = ? AND batch = ? AND program = ? AND CSN = ?");
                $stmt->bind_param("sssss", $course_code, $semester, $batch, $program, $csn);
                $stmt->execute();
                return ["status" => "removed", "message" => "🗑️ Course removed successfully."];
            }
        } catch (Exception $e) {
            error_log("Error toggling course enrollment: " . $e->getMessage());
            return ["status" => "error", "message" => "❌ Error: " . $e->getMessage()];
        }
    }
    
    /**
     * Get all enrolled courses grouped by CSN
     * 
     * @return array|false Array of courses grouped by CSN or false on failure
     */
    public function getAllEnrolledCoursesGrouped() {
        try {
            $sql = "SELECT * FROM {$this->table_enrolled} WHERE CSN IS NOT NULL AND CSN != '' ORDER BY CSN";
            $result = $this->conn->query($sql);
            
            $data = [];
            $filterMap = []; // store unique filters
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $csn_parts = explode('_', $row['CSN'], 2);
                    if (count($csn_parts) < 2) continue;
            
                    $csn_suffix = $csn_parts[1]; // F22-bsciet_S3_F25
            
                    if (preg_match('/^([^-]+)-([^_]+)_([^_]+)_([^_]+)$/', $csn_suffix, $matches)) {
                        $batch = $matches[1];
                        $program = $matches[2];
                        $semester = $matches[3];
                        $academic_year = $matches[4];
            
                        // save unique filters
                        $filterMap[$batch][$program][$semester][$academic_year] = true;
                    }
            
                    $data[$csn_suffix][] = $row;
                }
            }
            
            return ['data' => $data, 'filterMap' => $filterMap];
        } catch (Exception $e) {
            error_log("Error fetching all enrolled courses: " . $e->getMessage());
            return false;
        }
    }
}