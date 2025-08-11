<?php
/**
 * Utility Functions
 * 
 * This file contains utility functions used throughout the application.
 */

/**
 * Sanitize input data to prevent XSS attacks
 * 
 * @param string $data The input data to sanitize
 * @return string Sanitized data
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Redirect to another page
 * 
 * @param string $url The URL to redirect to
 * @param int $statusCode HTTP status code for the redirect
 * @return void
 */
function redirect($url, $statusCode = 303) {
    header('Location: ' . $url, true, $statusCode);
    exit;
}

/**
 * Generate a special CSN (Course Serial Number) for repeat/improve/summer cases
 * 
 * @param mysqli $conn Database connection
 * @param string $course_code Course code
 * @param string $batch Batch identifier
 * @param string $program Program name
 * @param string $sem_for_csn Semester for CSN
 * @param string $year Year code
 * @return string Generated CSN
 */
function generate_special_csn($conn, $course_code, $batch, $program, $sem_for_csn, $year) {
    $program_lower = strtolower($program);
    $year_upper = strtoupper($year);

    // Summer case: year starts with 'SU' (case-insensitive)
    if (stripos($year_upper, 'SU') === 0) {
        // Find highest existing Su### number anywhere in CSN and increment
        $res = $conn->query("SELECT CSN FROM enrolled_courses WHERE CSN LIKE '%_Su%_%'");
        $maxNum = 0;
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                if (preg_match('/_Su0*([0-9]+)_/i', $r['CSN'], $m)) {
                    $num = intval($m[1]);
                    if ($num > $maxNum) $maxNum = $num;
                }
            }
        }
        $next = $maxNum + 1;
        $suSeq = 'Su' . str_pad($next, 3, '0', STR_PAD_LEFT); // Su003, Su004, ...

        // Use original batch (do NOT prefix with S here)
        return "{$course_code}_{$batch}-{$program_lower}_{$suSeq}_{$year_upper}";
    }

    // Fall or Spring case (prefix batch with 'S', e.g. F22 -> SF22)
    $firstChar = strtoupper(substr($batch, 0, 1));
    if (in_array($firstChar, ['F', 'S'])) {
        $batch_tag = 'S' . $batch;
    } else {
        $batch_tag = $batch;
    }

    // Example: IET-114L_SF22-bsciet_S1_S25
    return "{$course_code}_{$batch_tag}-{$program_lower}_S{$sem_for_csn}_{$year_upper}";
}

/**
 * Display a success message with styling
 * 
 * @param string $message The success message to display
 * @return string HTML for the success message
 */
function displaySuccess($message) {
    return "<div class='alert alert-success'>{$message}</div>";
}

/**
 * Display an error message with styling
 * 
 * @param string $message The error message to display
 * @return string HTML for the error message
 */
function displayError($message) {
    return "<div class='alert alert-danger'>{$message}</div>";
}

/**
 * Check if user is coming from a valid previous page
 * 
 * @param array $allowed_referers Array of allowed referring pages
 * @return bool True if referrer is valid, false otherwise
 */
function checkValidReferrer($allowed_referers = []) {
    if (empty($allowed_referers)) {
        return true; // No restrictions
    }
    
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    
    foreach ($allowed_referers as $allowed) {
        if (strpos($referer, $allowed) !== false) {
            return true;
        }
    }
    
    return false;
}