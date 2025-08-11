<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch options for dropdowns
$batches = $conn->query("SELECT DISTINCT batch FROM scheme_of_study ORDER BY batch ASC");
$programs = $conn->query("SELECT DISTINCT program FROM scheme_of_study ORDER BY program ASC");
$semesters = $conn->query("SELECT DISTINCT semester FROM scheme_of_study ORDER BY semester ASC");

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $batch = $_POST["batch"];
    $program = $_POST["program"];
    $semester = $_POST["semester"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $year = $_POST["year"];

    // Store in session
    $_SESSION["batch"] = $batch;
    $_SESSION["program"] = $program;
    $_SESSION["semester"] = $semester;
    $_SESSION["start_date"] = $start_date;
    $_SESSION["end_date"] = $end_date;
    $_SESSION["year"] = $year;

    // ✅ Check if course exists in enrolled_courses based on CSN match
    $stmt = $conn->prepare("SELECT CSN FROM enrolled_courses WHERE batch = ? AND program = ? AND semester = ?");
    $stmt->bind_param("sss", $batch, $program, $semester);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: edit.php");
    } else {
        header("Location: course_selection.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LMS Registration - National Skills University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #fff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .registration-container {
            max-width: 700px;
            margin: 80px auto;
            padding: 40px;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.08);
        }
        .university-logo {
            display: block;
            margin: 0 auto 20px;
            max-width: 100px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #0d6efd;
        }
        .nav-link.active {
            font-weight: bold;
        }
    </style>
    <script>
        function getYearCategory() {
            let startDate = new Date(document.getElementById("start_date").value);
            let month = startDate.getMonth() + 1;
            let day = startDate.getDate();
            let yearText = "";

            if ((month === 9 && day >= 1) || (month > 9 && month <= 12) || (month === 1 && day <= 5)) {
                yearText = "Fall";
            } else if ((month === 1 && day >= 6) || (month > 1 && month < 6) || (month === 6 && day <= 15)) {
                yearText = "Spring";
            } else if ((month === 6 && day >= 16) || month === 7 || (month === 8 && day <= 30)) {
                yearText = "Summer";
            }

            let yearSuffix = startDate.getFullYear().toString().slice(-2);
            let seasonShort = yearText === "Fall" ? "F" : yearText === "Spring" ? "S" : "Su";
            document.getElementById("year").value = seasonShort + yearSuffix;
        }
    </script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">LMS</a>
        <div class="collapse navbar-collapse justify-content-end">
            <div class="navbar-nav">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="course_selection.php">Create</a>
                <a class="nav-link" href="edit.php">Edit</a>
                <a class="nav-link" href="view.php">View</a>
                <a class="nav-link text-danger" href="logout.php">Logout</a>
            </div>
            <span class="user-info ms-3"><i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
        </div>
    </div>
</nav>

<!-- Form Container -->
<div class="registration-container">
    <img src="asserts/Skills University.png" alt="National Skills University" class="university-logo">
    <h2 class="display-8">Registration</h2>
    <form method="POST">
        <!-- Batch -->
        <div class="mb-3">
            <label for="batch" class="form-label">Batch</label>
            <select name="batch" class="form-select" required>
                <option value="" disabled selected>Select Batch</option>
                <?php while ($row = $batches->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['batch']) ?>"><?= htmlspecialchars($row['batch']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Program -->
        <div class="mb-3">
            <label for="program" class="form-label">Program</label>
            <select name="program" class="form-select" required>
                <option value="" disabled selected>Select Program</option>
                <?php while ($row = $programs->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['program']) ?>"><?= htmlspecialchars($row['program']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Semester -->
        <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" class="form-select" required>
                <option value="" disabled selected>Select Semester</option>
                <?php while ($row = $semesters->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['semester']) ?>">Semester <?= htmlspecialchars($row['semester']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Start Date -->
        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" id="start_date" class="form-control" name="start_date" onchange="getYearCategory()" required>
        </div>

        <!-- End Date -->
        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" name="end_date" required>
        </div>

        <!-- Auto Year -->
        <div class="mb-3">
            <label for="year" class="form-label">Year (Auto)</label>
            <input type="text" id="year" class="form-control" name="year" readonly>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Next</button>
        </div>
    </form>
</div>

<script>
    gsap.from(".registration-container", {
        opacity: 0,
        y: -40,
        duration: 1,
        ease: "power2.out"
    });
</script>
</body>
</html>
