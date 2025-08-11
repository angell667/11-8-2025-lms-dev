<?php
/**
 * Dropdown Model
 * 
 * This class handles all database operations related to dropdown data.
 */

require_once __DIR__ . '/../config/database.php';

class Dropdown {
    // Database connection
    private $conn;
    
    // Constructor with database connection
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Get all batches
     * 
     * @return array|false Array of batches or false on failure
     */
    public function getBatches() {
        try {
            $sql = "SELECT * FROM batches ORDER BY batch_name ASC";
            $result = $this->conn->query($sql);
            
            $batches = [];
            while ($row = $result->fetch_assoc()) {
                $batches[] = $row;
            }
            
            return $batches;
        } catch (Exception $e) {
            error_log("Error fetching batches: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all programs
     * 
     * @return array|false Array of programs or false on failure
     */
    public function getPrograms() {
        try {
            $sql = "SELECT * FROM degree_programs ORDER BY program_name ASC";
            $result = $this->conn->query($sql);
            
            $programs = [];
            while ($row = $result->fetch_assoc()) {
                $programs[] = $row;
            }
            
            return $programs;
        } catch (Exception $e) {
            error_log("Error fetching programs: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all semesters
     * 
     * @return array|false Array of semesters or false on failure
     */
    public function getSemesters() {
        try {
            $sql = "SELECT * FROM semesters ORDER BY semester_id ASC";
            $result = $this->conn->query($sql);
            
            $semesters = [];
            while ($row = $result->fetch_assoc()) {
                $semesters[] = $row;
            }
            
            return $semesters;
        } catch (Exception $e) {
            error_log("Error fetching semesters: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all terms
     * 
     * @return array|false Array of terms or false on failure
     */
    public function getTerms() {
        try {
            $sql = "SELECT * FROM terms ORDER BY term_id ASC";
            $result = $this->conn->query($sql);
            
            $terms = [];
            while ($row = $result->fetch_assoc()) {
                $terms[] = $row;
            }
            
            return $terms;
        } catch (Exception $e) {
            error_log("Error fetching terms: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get unique batches from enrolled courses
     * 
     * @return array|false Array of unique batches or false on failure
     */
    public function getUniqueBatchesFromEnrolled() {
        try {
            $sql = "SELECT DISTINCT batch FROM enrolled_courses ORDER BY batch ASC";
            $result = $this->conn->query($sql);
            
            $batches = [];
            while ($row = $result->fetch_assoc()) {
                $batches[] = $row['batch'];
            }
            
            return $batches;
        } catch (Exception $e) {
            error_log("Error fetching unique batches: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get unique programs from enrolled courses
     * 
     * @param string $batch Batch filter (optional)
     * @return array|false Array of unique programs or false on failure
     */
    public function getUniqueProgramsFromEnrolled($batch = null) {
        try {
            if ($batch) {
                $sql = "SELECT DISTINCT program FROM enrolled_courses WHERE batch = ? ORDER BY program ASC";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $batch);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $sql = "SELECT DISTINCT program FROM enrolled_courses ORDER BY program ASC";
                $result = $this->conn->query($sql);
            }
            
            $programs = [];
            while ($row = $result->fetch_assoc()) {
                $programs[] = $row['program'];
            }
            
            return $programs;
        } catch (Exception $e) {
            error_log("Error fetching unique programs: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get unique semesters from enrolled courses
     * 
     * @param string $batch Batch filter (optional)
     * @param string $program Program filter (optional)
     * @return array|false Array of unique semesters or false on failure
     */
    public function getUniqueSemestersFromEnrolled($batch = null, $program = null) {
        try {
            $params = [];
            $types = "";
            $where = [];
            
            if ($batch) {
                $where[] = "batch = ?";
                $params[] = $batch;
                $types .= "s";
            }
            
            if ($program) {
                $where[] = "program = ?";
                $params[] = $program;
                $types .= "s";
            }
            
            $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
            $sql = "SELECT DISTINCT semester FROM enrolled_courses {$whereClause} ORDER BY semester ASC";
            
            if (!empty($params)) {
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $result = $this->conn->query($sql);
            }
            
            $semesters = [];
            while ($row = $result->fetch_assoc()) {
                $semesters[] = $row['semester'];
            }
            
            return $semesters;
        } catch (Exception $e) {
            error_log("Error fetching unique semesters: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get unique academic years from enrolled courses
     * 
     * @param string $batch Batch filter (optional)
     * @param string $program Program filter (optional)
     * @param string $semester Semester filter (optional)
     * @return array|false Array of unique academic years or false on failure
     */
    public function getUniqueAcademicYearsFromEnrolled($batch = null, $program = null, $semester = null) {
        try {
            $params = [];
            $types = "";
            $where = [];
            
            if ($batch) {
                $where[] = "batch = ?";
                $params[] = $batch;
                $types .= "s";
            }
            
            if ($program) {
                $where[] = "program = ?";
                $params[] = $program;
                $types .= "s";
            }
            
            if ($semester) {
                $where[] = "semester = ?";
                $params[] = $semester;
                $types .= "s";
            }
            
            $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
            $sql = "SELECT DISTINCT CSN FROM enrolled_courses {$whereClause} ORDER BY CSN ASC";
            
            if (!empty($params)) {
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $result = $this->conn->query($sql);
            }
            
            $years = [];
            while ($row = $result->fetch_assoc()) {
                $csn_parts = explode('_', $row['CSN']);
                if (count($csn_parts) >= 4) {
                    $year = end($csn_parts);
                    if (!in_array($year, $years)) {
                        $years[] = $year;
                    }
                }
            }
            
            return $years;
        } catch (Exception $e) {
            error_log("Error fetching unique academic years: " . $e->getMessage());
            return false;
        }
    }
}