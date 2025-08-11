
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "lms_course_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$semester = $_POST['semester'] ?? $_SESSION['semester'] ?? '';
$batch = $_POST['batch'] ?? $_SESSION['batch'] ?? '';
$program = $_POST['program'] ?? $_SESSION['program'] ?? '';
$season_input = $_POST['year'] ?? $_SESSION['year'] ?? '';
$action = $_POST['action'] ?? 'select';

// Generate year code like F25, S25, SU25
$year_suffix = date("y");
switch (strtolower($season_input)) {
    case 'fall':
        $year = 'F' . $year_suffix;
        $start_date = date("Y") . '-09-01';
        $end_date = date("Y", strtotime('+1 year')) . '-01-05';
        break;
    case 'spring':
        $year = 'S' . $year_suffix;
        $start_date = date("Y") . '-01-06';
        $end_date = date("Y") . '-06-15';
        break;
    case 'summer':
        $year = 'SU' . $year_suffix;
        $start_date = date("Y") . '-06-16';
        $end_date = date("Y") . '-08-30';
        break;
    default:
        $year = $season_input;
        $start_date = '';
        $end_date = '';
}

$_SESSION['semester'] = $semester;
$_SESSION['batch'] = $batch;
$_SESSION['program'] = $program;
$_SESSION['year'] = $year;

if ($action === 'register' && isset($_POST['previewed_courses'])) {
    foreach ($_POST['previewed_courses'] as $courseData) {
        list($course_code, $course_title, $credit_hours) = explode('|', $courseData);
        $csn = $course_code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . '_' . $year;

        $stmt = $conn->prepare("INSERT INTO enrolled_courses (course_code, course_title, credit_hours, semester, batch, program, start_date, end_date, CSN) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $course_code, $course_title, $credit_hours, $semester, $batch, $program, $start_date, $end_date, $csn);
        $stmt->execute();
    }

    echo "<p style='color: green; text-align:center;'>✅ Courses have been registered successfully!</p>";
    echo "<div class='text-center mt-3'>
            <a href='index.php' class='btn btn-secondary'>🔙 Back</a>
          </div>";
    session_destroy();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Selection & Preview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">LMS Course Registration <?php echo strtolower(htmlspecialchars($program)); ?></h2>

    <?php if ($action === 'preview' && isset($_POST['selected_courses'])): ?>
        <!-- Preview Selected Courses -->
        <form method="POST">
            <input type="hidden" name="action" value="register">
            <input type="hidden" name="semester" value="<?php echo htmlspecialchars($semester); ?>">
            <input type="hidden" name="batch" value="<?php echo htmlspecialchars($batch); ?>">
            <input type="hidden" name="program" value="<?php echo htmlspecialchars($program); ?>">
            <input type="hidden" name="year" value="<?php echo htmlspecialchars($season_input); ?>">

            <?php
            echo "<table class='table table-bordered'>";
            echo "<thead class='table-dark'><tr><th>Course Code</th><th>Title</th><th>Credit Hours</th><th>Semester</th><th>Batch</th><th>Program</th><th>Start</th><th>End</th><th>CSN</th></tr></thead><tbody>";
            foreach ($_POST['selected_courses'] as $courseData) {
                list($code, $title, $ch) = explode('|', $courseData);
                $csn = $code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . '_' . $year;
                echo "<tr>
                        <td>$code</td>
                        <td>$title</td>
                        <td>$ch</td>
                        <td>S$semester</td>
                        <td>$batch</td>
                        <td>" . strtolower($program) . "</td>
                        <td>$start_date</td>
                        <td>$end_date</td>
                        <td>$csn</td>
                      </tr>";
                echo "<input type='hidden' name='previewed_courses[]' value='" . htmlspecialchars($courseData) . "'>";
            }
            echo "</tbody></table>";
            ?>
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-success">✅ Confirm & Register</button>
                <a href="index.php" class="btn btn-secondary ms-2">🔙 Back</a>
            </div>
        </form>

    <?php else: ?>
        <!-- Course Selection Form -->
        <form method="POST">
            <input type="hidden" name="action" value="preview">
            <input type="hidden" name="semester" value="<?php echo htmlspecialchars($semester); ?>">
            <input type="hidden" name="batch" value="<?php echo htmlspecialchars($batch); ?>">
            <input type="hidden" name="program" value="<?php echo htmlspecialchars($program); ?>">
            <input type="hidden" name="year" value="<?php echo htmlspecialchars($season_input); ?>">

            <?php
            $sql = "SELECT * FROM scheme_of_study WHERE semester = ? AND LOWER(batch) = LOWER(?) AND LOWER(program) = LOWER(?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $semester, $batch, $program);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0):
                echo "<table class='table table-bordered'>";
                echo "<thead class='table-dark'><tr><th>Code</th><th>Title</th><th>Credit</th><th>Pre-Requisite</th><th>Select</th></tr></thead><tbody>";
                while ($row = $result->fetch_assoc()):
                    $value = $row['course_code'] . '|' . $row['course_title'] . '|' . $row['credit_hours'];
                    echo "<tr>
                            <td>{$row['course_code']}</td>
                            <td>{$row['course_title']}</td>
                            <td>{$row['credit_hours']}</td>
                            <td>{$row['pre_requisite']}</td>
                            <td><input type='checkbox' name='selected_courses[]' value='" . htmlspecialchars($value) . "'></td>
                          </tr>";
                endwhile;
                echo "</tbody></table>";
                ?>
                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary">👁️ Preview Selected</button>
                </div>
            <?php else: ?>
                <p class="text-danger text-center">No courses found for the provided input.</p>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
