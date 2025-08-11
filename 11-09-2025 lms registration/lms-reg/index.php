<?php
session_start();

/**
 * index.php
 * Updated to:
 *  - Add Course Type (regular / repeat-improve-summer)
 *  - Hide/Show semester or current_semester accordingly
 *  - Store course_type and current_semester in session
 *  - Use sem_to_check when verifying existing enrollment
 */

// DB connection
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
$conn->set_charset("utf8");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch dropdown data
$batches    = $conn->query("SELECT DISTINCT batch FROM scheme_of_study ORDER BY batch ASC");
$programs   = $conn->query("SELECT DISTINCT program FROM scheme_of_study ORDER BY program ASC");
$semesters  = $conn->query("SELECT DISTINCT semester FROM scheme_of_study ORDER BY semester ASC");

$enrollment_exists = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $batch = $_POST["batch"] ?? '';
    $program = $_POST["program"] ?? '';
    $course_type = $_POST["course_type"] ?? '';
    $semester = $_POST["semester"] ?? '';
    $current_semester = $_POST["current_semester"] ?? '';
    $start_date = $_POST["start_date"] ?? '';
    $end_date = $_POST["end_date"] ?? '';
    $year = $_POST["year"] ?? '';

    // Store in session for next pages
    $_SESSION["batch"] = $batch;
    $_SESSION["program"] = $program;
    $_SESSION["course_type"] = $course_type;
    $_SESSION["semester"] = $semester;
    $_SESSION["current_semester"] = $current_semester;
    $_SESSION["start_date"] = $start_date;
    $_SESSION["end_date"] = $end_date;
    $_SESSION["year"] = $year;

    // Decide which semester string to check for existing enrollment
    $sem_to_check = ($course_type === 'repeat') ? ($current_semester ?: $semester) : $semester;

    // Check if enrollment already exists
    $stmt = $conn->prepare("SELECT CSN FROM enrolled_courses WHERE batch = ? AND program = ? AND semester = ?");
    $stmt->bind_param("sss", $batch, $program, $sem_to_check);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $enrollment_exists = true; // show modal (user can edit)
    } else {
        // proceed to course selection page
        header("Location: course_selection.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LMS Registration - National Skills University</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GSAP for small animations (kept from original theme) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        body, html { height: 100%; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .bg-hero {
            background: linear-gradient(to right, rgba(13,110,253,0.85), rgba(0,123,255,0.85));
            min-height: 100vh;
            padding: 30px 0;
        }
        .registration-container {
            max-width: 700px;
            margin: 60px auto;
            padding: 28px;
            background-color: rgba(255,255,255,0.98);
            border-radius: 12px;
            box-shadow: 0 6px 30px rgba(0,0,0,0.12);
        }
        h2 { text-align:center; margin-bottom: 20px; color: #0d6efd; font-weight:700; }
    </style>

    <script>
        // compute semester-year code (e.g., F22, S25, Su25) based on start_date
        function computeYearShort() {
            var startEl = document.getElementById('start_date');
            var yearEl = document.getElementById('year');
            if (!startEl || !yearEl) return;

            var v = startEl.value;
            if (!v) return;
            var d = new Date(v);
            if (isNaN(d.getTime())) return;

            var month = d.getMonth() + 1;
            var day = d.getDate();
            var season = "";
            // Define rough season ranges (keep consistent with your prior logic)
            if ((month === 9 && day >= 1) || (month > 9 && month <= 12) || (month === 1 && day <= 5)) {
                season = "F"; // Fall
            } else if ((month === 1 && day >= 6) || (month > 1 && month < 6) || (month === 6 && day <= 15)) {
                season = "S"; // Spring
            } else {
                season = "Su"; // Summer
            }
            var yy = d.getFullYear().toString().slice(-2);
            yearEl.value = season + yy;
        }

        document.addEventListener('DOMContentLoaded', function() {
            // call compute on load in case start_date has value
            computeYearShort();
        });
    </script>
</head>
<body class="bg-hero">
    <div class="container">
        <div class="registration-container">
            <img src="asserts/Skills University.png" alt="University logo" class="d-block mx-auto mb-3" style="max-width:110px;">
            <h2>Course Registration - Step 1</h2>

            <form method="POST" novalidate>
                <!-- Batch -->
                <div class="mb-3">
                    <label for="batch" class="form-label">Batch</label>
                    <select name="batch" id="batch" class="form-select" required>
                        <option value="" disabled selected>Select Batch</option>
                        <?php if ($batches): while ($row = $batches->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['batch']) ?>" <?= (isset($_SESSION['batch']) && $_SESSION['batch'] == $row['batch']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['batch']) ?>
                            </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>

                <!-- Program -->
                <div class="mb-3">
                    <label for="program" class="form-label">Program</label>
                    <select name="program" id="program" class="form-select" required>
                        <option value="" disabled selected>Select Program</option>
                        <?php if ($programs): while ($row = $programs->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['program']) ?>" <?= (isset($_SESSION['program']) && $_SESSION['program'] == $row['program']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['program']) ?>
                            </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>

                <!-- Course Type -->
                <div class="mb-3">
                    <label for="course_type" class="form-label">Course Type</label>
                    <select name="course_type" id="course_type" class="form-select" required>
                        <option value="" disabled selected>Select Course Type</option>
                        <option value="regular" <?= (isset($_SESSION['course_type']) && $_SESSION['course_type'] === 'regular') ? 'selected' : '' ?>>Regular</option>
                        <option value="repeat" <?= (isset($_SESSION['course_type']) && $_SESSION['course_type'] === 'repeat') ? 'selected' : '' ?>>Repeat/Improve/Summer</option>
                    </select>
                </div>

                <!-- Regular Semester (shown only when course_type = regular) -->
                <div class="mb-3" id="regular_semester_div" style="display:none;">
                    <label for="semester" class="form-label">Semester</label>
                    <select name="semester" id="semester" class="form-select">
                        <option value="" disabled selected>Select Semester</option>
                        <?php
                        // Re-run query pointer for semesters - we fetched it earlier, but to be safe fetch distinct again
                        $semQ = $conn->query("SELECT DISTINCT semester FROM scheme_of_study ORDER BY semester ASC");
                        if ($semQ):
                            while ($r = $semQ->fetch_assoc()):
                        ?>
                            <option value="<?= htmlspecialchars($r['semester']) ?>" <?= (isset($_SESSION['semester']) && $_SESSION['semester'] == $r['semester']) ? 'selected' : '' ?>>
                                Semester <?= htmlspecialchars($r['semester']) ?>
                            </option>
                        <?php
                            endwhile;
                        endif;
                        ?>
                    </select>
                </div>

                <!-- Current Semester (shown only when course_type = repeat/improve/summer) -->
                <div class="mb-3" id="current_semester_div" style="display:none;">
                    <label for="current_semester" class="form-label">Current Semester</label>
                    <select name="current_semester" id="current_semester" class="form-select">
                        <option value="" disabled selected>Select Current Semester</option>
                        <?php
                        $sem2 = $conn->query("SELECT DISTINCT semester FROM scheme_of_study ORDER BY semester ASC");
                        if ($sem2):
                            while ($r = $sem2->fetch_assoc()):
                        ?>
                            <option value="<?= htmlspecialchars($r['semester']) ?>" <?= (isset($_SESSION['current_semester']) && $_SESSION['current_semester'] == $r['semester']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['semester']) ?>
                            </option>
                        <?php
                            endwhile;
                        endif;
                        ?>
                    </select>
                </div>

                <!-- Dates and Year token (year computed by JS) -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="<?= htmlspecialchars($_SESSION['start_date'] ?? '') ?>" onchange="computeYearShort()" required>
                    </div>
                    <div class="col-md-6">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="<?= htmlspecialchars($_SESSION['end_date'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label for="year" class="form-label">Year Code (auto)</label>
                    <input type="text" id="year" name="year" class="form-control" value="<?= htmlspecialchars($_SESSION['year'] ?? '') ?>" readonly placeholder="e.g., F22, S25, Su25">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Next</button>
                </div>
            </form>

            <!-- Enrollment Exists Modal -->
            <div class="modal fade" id="enrollmentModal" tabindex="-1">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Enrollment Exists</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    Enrollment already exists for this Batch, Program, and Semester.
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='edit.php'">OK</button>
                  </div>
                </div>
              </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap & small scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle semester fields based on course_type selection
        function toggleCourseTypeFields() {
            var courseTypeEl = document.getElementById('course_type');
            var regularDiv = document.getElementById('regular_semester_div');
            var currentDiv = document.getElementById('current_semester_div');
            var sem = document.getElementById('semester');
            var curSem = document.getElementById('current_semester');

            var val = courseTypeEl.value;
            if (val === 'regular') {
                regularDiv.style.display = 'block';
                currentDiv.style.display = 'none';
                if (sem) sem.setAttribute('required', 'required');
                if (curSem) curSem.removeAttribute('required');
            } else if (val === 'repeat') {
                regularDiv.style.display = 'none';
                currentDiv.style.display = 'block';
                if (curSem) curSem.setAttribute('required', 'required');
                if (sem) sem.removeAttribute('required');
            } else {
                regularDiv.style.display = 'none';
                currentDiv.style.display = 'none';
                if (sem) sem.removeAttribute('required');
                if (curSem) curSem.removeAttribute('required');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var courseTypeEl = document.getElementById('course_type');
            if (courseTypeEl) {
                courseTypeEl.addEventListener('change', toggleCourseTypeFields);
                // If we have session value from server, set initial view
                <?php if (!empty($_SESSION['course_type'])): ?>
                    document.getElementById('course_type').value = '<?= addslashes($_SESSION['course_type']) ?>';
                    toggleCourseTypeFields();
                <?php endif; ?>

                // If start date already present, recompute year
                computeYearShort();
            }
        });

        // Show enrollment modal if required
        <?php if ($enrollment_exists): ?>
            var enrollmentModal = new bootstrap.Modal(document.getElementById('enrollmentModal'));
            window.addEventListener('load', function() {
                enrollmentModal.show();
            });
        <?php endif; ?>
    </script>
</body>
</html>
