<?php
session_start();

// Check if we're coming from course_selection.php with a success message
$success = isset($_SESSION['registration_success']) && $_SESSION['registration_success'] === true;

// If not coming from course_selection.php with success flag, check if we have direct form submission
if (!$success && isset($_POST['course_id'])) {
    // DB connection
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "lms_course_registration";
    
    $conn = new mysqli($host, $user, $password, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Get form data safely
    $course_id   = $_POST['course_id'] ?? null;
    $batch_id    = $_POST['batch_id'] ?? null;
    $degree_id   = $_POST['degree_id'] ?? null;
    $semester_id = $_POST['semester_id'] ?? null;
    $term_id     = $_POST['term_id'] ?? null;
    
    // Validate
    if (!$course_id || !$batch_id || !$degree_id || !$semester_id || !$term_id) {
        die("All fields are required.");
    }
    
    // Insert into registered_courses
    $stmt = $conn->prepare("INSERT INTO registered_courses (course_id, batch_id, degree_id, semester_id, term_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiii", $course_id, $batch_id, $degree_id, $semester_id, $term_id);
    
    $error_message = "";
    
    if ($stmt->execute()) {
        $success = true;
    } else {
        $error_message = "Error: " . $stmt->error;
    }
    
    // Close database connections
    $stmt->close();
    $conn->close();
}

// Clear the session after using it
if (isset($_SESSION['registration_success'])) {
    unset($_SESSION['registration_success']);
}

// If this is the end of registration process, destroy the session
if ($success) {
    session_destroy();
}

// Now output the appropriate response
if ($success) {
    // Success page with green background and checkmark
    ?><!DOCTYPE html>
<html>
<head>
    <title>Course Registration Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #00b377;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .success-card {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        .success-icon {
            width: 60px;
            height: 60px;
            background-color: #00b377;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
        }
        .success-icon svg {
            fill: white;
            width: 30px;
            height: 30px;
        }
        .btn {
            background-color: #222;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
    <script>
        // Redirect to index.php after 3 seconds
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 3000);
    </script>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <svg viewBox="0 0 24 24">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
            </svg>
        </div>
        <h2>Registration Successful!</h2>
        <p>Your course has been enrolled successfully. You will be redirected to the registration page shortly.</p>
        <a href="index.php" class="btn">Back to Registration</a>
    </div>
</body>
</html>
<?php
} else {
    // Error page
    echo "<h2 style='color: red;'>❌ Error: " . $error_message . "</h2>";
    echo "<p><a href='index.php'>Go back to registration</a></p>";
}
?>
