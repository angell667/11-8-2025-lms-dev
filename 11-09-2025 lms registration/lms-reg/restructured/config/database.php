<?php
/**
 * Database Configuration
 * 
 * This file contains the database connection parameters and provides
 * a function to get a database connection.
 */

class Database {
    // Database credentials
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "lms_course_registration";
    private $conn;
    
    /**
     * Get database connection
     * 
     * @return mysqli|null Database connection object or null on failure
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
            $this->conn->set_charset("utf8");
            
            // Check connection
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            return null;
        }
        
        return $this->conn;
    }
}