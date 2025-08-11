<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values from session or POST
$semester = $_POST['semester'] ?? $_SESSION['semester'] ?? '';
$batch = $_POST['batch'] ?? $_SESSION['batch'] ?? '';
$program = $_POST['program'] ?? $_SESSION['program'] ?? '';
$season_input = $_POST['year'] ?? $_SESSION['year'] ?? '';

// Generate year code like F25, S25, SU25
$year_suffix = date("y");
switch (strtolower($season_input)) {
    case 'fall': $year = 'F' . $year_suffix; break;
    case 'spring': $year = 'S' . $year_suffix; break;
    case 'summer': $year = 'SU' . $year_suffix; break;
    default: $year = $season_input;
}

// Save to session
$_SESSION['semester'] = $semester;
$_SESSION['batch'] = $batch;
$_SESSION['program'] = $program;
$_SESSION['year'] = $year;

// AJAX handling for toggle
if (isset($_POST['toggle_course'])) {
    $course_code = $_POST['course_code'];
    $course_title = $_POST['course_title'];
    $credit_hours = $_POST['credit_hours'];
    $checked = $_POST['checked'];

    $csn = $course_code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . '_' . $year;
    $start_date = date("Y-m-d");
    $end_date = date("Y-m-d", strtotime("+4 months"));

    if ($checked === "true") {
        $stmt = $conn->prepare("INSERT IGNORE INTO enrolled_courses (course_code, course_title, credit_hours, semester, batch, program, start_date, end_date, CSN) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $course_code, $course_title, $credit_hours, $semester, $batch, $program, $start_date, $end_date, $csn);
        $stmt->execute();
        echo json_encode(["status" => "added", "message" => "✅ Course added successfully."]);
    } else {
        $stmt = $conn->prepare("DELETE FROM enrolled_courses WHERE course_code = ? AND semester = ? AND batch = ? AND program = ? AND CSN = ?");
        $stmt->bind_param("sssss", $course_code, $semester, $batch, $program, $csn);
        $stmt->execute();
        echo json_encode(["status" => "removed", "message" => "🗑️ Course removed successfully."]);
    }
    exit;
}

// Load available and enrolled courses
$sql = "SELECT * FROM scheme_of_study WHERE semester = ? AND LOWER(batch) = LOWER(?) AND LOWER(program) = LOWER(?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $semester, $batch, $program);
$stmt->execute();
$available_courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$sql_enrolled = "SELECT course_code FROM enrolled_courses WHERE semester = ? AND batch = ? AND program = ? AND CSN LIKE ?";
$likeCSN = "%_" . $batch . "-" . strtolower($program) . "_S" . $semester . "_" . $year;
$stmt = $conn->prepare($sql_enrolled);
$stmt->bind_param("ssss", $semester, $batch, $program, $likeCSN);
$stmt->execute();
$enrolled_result = $stmt->get_result();

$enrolled_courses = [];
while ($row = $enrolled_result->fetch_assoc()) {
    $enrolled_courses[] = $row['course_code'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            max-width: 900px;
            width: 100%;
        }
        h2 {
            color: #333;
            font-weight: bold;
        }
        table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .btn-secondary {
            border-radius: 20px;
            padding: 8px 20px;
        }
    </style>
</head>
<body>
<div class="card">
    <h2 class="text-center mb-4">✏️ Edit Courses</h2>

    <?php if (!empty($available_courses)): ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Credit</th>
                    <th>Pre-Requisite</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($available_courses as $course): ?>
                <tr>
                    <td><?= $course['course_code'] ?></td>
                    <td><?= $course['course_title'] ?></td>
                    <td><?= $course['credit_hours'] ?></td>
                    <td><?= $course['pre_requisite'] ?></td>
                    <td>
                        <input type="checkbox"
                               onchange="toggleCourse(this, '<?= $course['course_code'] ?>', '<?= $course['course_title'] ?>', '<?= $course['credit_hours'] ?>')"
                               <?= in_array($course['course_code'], $enrolled_courses) ? 'checked' : '' ?>>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-danger text-center">No courses found for editing.</p>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-secondary">🔙 Back to Home</a>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header bg-primary text-white">
      <h5 class="modal-title">Action Confirmed</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body" id="modal-message"></div>
    <div class="modal-footer">
      <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
    </div>
  </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleCourse(checkbox, code, title, credit) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "edit.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    const checked = checkbox.checked ? "true" : "false";
    const data = `toggle_course=1&course_code=${code}&course_title=${title}&credit_hours=${credit}&checked=${checked}`;

    xhr.onload = function () {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            document.getElementById('modal-message').innerText = response.message;
            const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
            modal.show();
        }
    };
    xhr.send(data);
}
</script>
</body>
</html>
