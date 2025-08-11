<?php
// DB connection
$host = "localhost";       // Database server
$user = "root";            // Default XAMPP user
$password = "";            // No password by default
$database = "lms_course_registration";  // Your DB name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$course_id = $_POST['course_id'];
$batch_id = $_POST['batch_id'];
$degree_id = $_POST['degree_id'];
$semester_id = $_POST['semester_id'];
$term_id = $_POST['term_id'];

// Optional: validate that all fields are filled
if (!$course_id || !$batch_id || !$degree_id || !$semester_id || !$term_id) {
    die("All fields are required.");
}

// Insert into registered_courses table
$stmt = $conn->prepare("INSERT INTO registered_courses (course_id, batch_id, degree_id, semester_id, term_id) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiiii", $course_id, $batch_id, $degree_id, $semester_id, $term_id);

if ($stmt->execute()) {
    echo "<h2 style='color: green;'>✅ Course registered successfully!</h2>";
} else {
    echo "<h2 style='color: red;'>❌ Error: " . $stmt->error . "</h2>";
}

$stmt->close();
$conn->close();
?>
