<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB Connection
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture POST/session values (unchanged behavior kept)
$semester       = $_POST['semester'] ?? $_SESSION['semester'] ?? '';
$current_semester = $_POST['current_semester'] ?? $_SESSION['current_semester'] ?? ''; // new, may be empty
$batch          = $_POST['batch'] ?? $_SESSION['batch'] ?? '';
$program        = $_POST['program'] ?? $_SESSION['program'] ?? '';
$season_input   = $_POST['season_input'] ?? $_SESSION['season_input'] ?? '';
$start_date     = $_POST['start_date'] ?? $_SESSION['start_date'] ?? '';
$end_date       = $_POST['end_date'] ?? $_SESSION['end_date'] ?? '';
$year           = $_POST['year'] ?? $_SESSION['year'] ?? '';
$csn_custom     = $_POST['csn_custom'] ?? $_SESSION['csn_custom'] ?? '';
$course_type    = $_POST['course_type'] ?? $_SESSION['course_type'] ?? ''; // NEW: capture course type
$action         = $_POST['action'] ?? 'select';

// Save to session (so next pages/forms keep same behavior)
$_SESSION['semester'] = $semester;
$_SESSION['current_semester'] = $current_semester;
$_SESSION['batch'] = $batch;
$_SESSION['program'] = $program;
$_SESSION['season_input'] = $season_input;
$_SESSION['start_date'] = $start_date;
$_SESSION['end_date'] = $end_date;
$_SESSION['year'] = $year;
$_SESSION['csn_custom'] = $csn_custom;
$_SESSION['course_type'] = $course_type;

/**
 * Helper: generate special CSN for repeat/improve/summer cases.
 * - For Fall/Spring (year starting with 'F' or 'S'): prefix batch with 'S' (e.g. F22 -> SF22)
 *   and build: COURSE_BATCHTAG-PROGRAM_S{semester}_{year}
 *   Example: IET-114L_SF22-bsciet_S1_S25
 *
 * - For Summer (year starting with 'Su' or 'SU'): build Su### sequence by scanning existing enrolled_courses
 *   and incrementing the highest Su number found, zero-padded to 3 digits:
 *   Example: IET-114L_F22-bsciet_Su003_Su25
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

// Register courses (inserts) — keep logic but add special CSN generation for repeat/improve/summer
if ($action === 'register' && isset($_POST['previewed_courses'])) {
    foreach ($_POST['previewed_courses'] as $courseData) {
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
                $final_csn = generate_special_csn($conn, $course_code, $batch, $program, $sem_to_save, $year);
            }
        } else {
            // Regular (unchanged)
            $final_csn = !empty($csn_custom) 
                ? $csn_custom 
                : $course_code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . "_{$year}";
        }

        $stmt = $conn->prepare(
            "INSERT INTO enrolled_courses (course_code, course_title, credit_hours, semester, batch, program, start_date, end_date, CSN) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssssssss", $course_code, $course_title, $credit_hours, $sem_to_save, $batch, $program, $start_date, $end_date, $final_csn);
        $stmt->execute();
    }

    // Instead of showing success message here, redirect to submit_course.php
    // Store success message in session
    $_SESSION['registration_success'] = true;
    
    // Redirect to submit_course.php
    header("Location: submit_course.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Selection & Preview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, rgba(13,110,253,0.85), rgba(0,123,255,0.85)),
                        url('asserts/university-campus.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh;
        }
        .content-container {
            max-width: 900px;
            margin: 80px auto;
            padding: 40px;
            background-color: rgba(255,255,255,0.95);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 30px; color: #0d6efd; }
    </style>
</head>
<body>
<div class="content-container">
    <h2>LMS Course Registration - <?php echo htmlspecialchars($program); ?></h2>

    <?php if ($action === 'preview' && isset($_POST['selected_courses'])): ?>
        <!-- Preview Selected Courses -->
        <form method="POST">
            <input type="hidden" name="action" value="register">
            <input type="hidden" name="semester" value="<?php echo htmlspecialchars($semester); ?>">
            <input type="hidden" name="current_semester" value="<?php echo htmlspecialchars($current_semester); ?>">
            <input type="hidden" name="batch" value="<?php echo htmlspecialchars($batch); ?>">
            <input type="hidden" name="program" value="<?php echo htmlspecialchars($program); ?>">
            <input type="hidden" name="season_input" value="<?php echo htmlspecialchars($season_input); ?>">
            <input type="hidden" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
            <input type="hidden" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
            <input type="hidden" name="year" value="<?php echo htmlspecialchars($year); ?>">
            <input type="hidden" name="csn_custom" value="<?php echo htmlspecialchars($csn_custom); ?>">
            <input type="hidden" name="course_type" value="<?php echo htmlspecialchars($course_type); ?>">

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Course Code</th>
                        <th>Title</th>
                        <th>Credit Hours</th>
                        <th>Semester</th>
                        <th>Batch</th>
                        <th>Program</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>CSN</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // Determine whether this is special case
                $is_special_preview = in_array(strtolower($course_type), ['repeat', 'improve', 'summer', 'repeat/improve/summer']);

                foreach ($_POST['selected_courses'] as $courseData):
                    list($code, $title, $ch) = explode('|', $courseData);

                    // Determine which semester label to display and use for CSN:
                    $sem_for_display = $is_special_preview ? ($current_semester ?: $semester) : $semester;

                    if ($is_special_preview) {
                        if (!empty($csn_custom)) {
                            $final_csn = $csn_custom;
                        } else {
                            // Use same generator as registration
                            $final_csn = generate_special_csn($conn, $code, $batch, $program, $sem_for_display, $year);
                        }
                    } else {
                        $final_csn = !empty($csn_custom)
                            ? $csn_custom
                            : $code . '_' . $batch . '-' . strtolower($program) . '_S' . $semester . "_{$year}";
                    }
                ?>
                    <tr>
                        <td><?= htmlspecialchars($code) ?></td>
                        <td><?= htmlspecialchars($title) ?></td>
                        <td><?= htmlspecialchars($ch) ?></td>
                        <td><?= 'S' . htmlspecialchars($sem_for_display) ?></td>
                        <td><?= htmlspecialchars($batch) ?></td>
                        <td><?= htmlspecialchars(strtolower($program)) ?></td>
                        <td><?= htmlspecialchars($start_date) ?></td>
                        <td><?= htmlspecialchars($end_date) ?></td>
                        <td><?= htmlspecialchars($final_csn) ?></td>
                    </tr>
                    <input type="hidden" name="previewed_courses[]" value="<?= htmlspecialchars($courseData) ?>">
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-success">✅ Confirm & Register</button>
                <a href="index.php" class="btn btn-secondary ms-2">🔙 Back to Home</a>
            </div>
        </form>

    <?php else: ?>
        <!-- Course Selection -->
        <form method="POST">
            <input type="hidden" name="action" value="preview">
            <input type="hidden" name="semester" value="<?php echo htmlspecialchars($semester); ?>">
            <input type="hidden" name="current_semester" value="<?php echo htmlspecialchars($current_semester); ?>">
            <input type="hidden" name="batch" value="<?php echo htmlspecialchars($batch); ?>">
            <input type="hidden" name="program" value="<?php echo htmlspecialchars($program); ?>">
            <input type="hidden" name="season_input" value="<?php echo htmlspecialchars($season_input); ?>">
            <input type="hidden" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
            <input type="hidden" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
            <input type="hidden" name="year" value="<?php echo htmlspecialchars($year); ?>">
            <input type="hidden" name="csn_custom" value="<?php echo htmlspecialchars($csn_custom); ?>">
            <input type="hidden" name="course_type" value="<?php echo htmlspecialchars($course_type); ?>">

            <?php
            // If special type selected: show full scheme of study for the batch (no semester filter)
            if (in_array(strtolower($course_type), ['repeat', 'improve', 'summer', 'repeat/improve/summer'])) {
                $sql = "SELECT * FROM scheme_of_study WHERE LOWER(batch) = LOWER(?) AND LOWER(program) = LOWER(?) ORDER BY semester ASC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $batch, $program);
            } else {
                // Regular (unchanged)
                $sql = "SELECT * FROM scheme_of_study WHERE semester = ? AND LOWER(batch) = LOWER(?) AND LOWER(program) = LOWER(?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $semester, $batch, $program);
            }
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0):
                echo "<table class='table table-bordered'>";
                echo "<thead class='table-dark'><tr><th>Code</th><th>Title</th><th>Credit</th><th>Pre-Requisite</th><th>Select</th></tr></thead><tbody>";
                while ($row = $result->fetch_assoc()):
                    $value = $row['course_code'] . '|' . $row['course_title'] . '|' . $row['credit_hours'];
                    echo "<tr>
                            <td>" . htmlspecialchars($row['course_code']) . "</td>
                            <td>" . htmlspecialchars($row['course_title']) . "</td>
                            <td>" . htmlspecialchars($row['credit_hours']) . "</td>
                            <td>" . htmlspecialchars($row['pre_requisite']) . "</td>
                            <td><input type='checkbox' name='selected_courses[]' value='" . htmlspecialchars($value) . "'></td>
                          </tr>";
                endwhile;
                echo "</tbody></table>";
            ?>
                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary">👁️ Preview Enrolled Courses</button>
                    <a href="index.php" class="btn btn-secondary ms-2">🔙 Back to Home</a>
                </div>
            <?php else: ?>
                <p class="text-danger text-center">No courses found for the provided input.</p>
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-secondary">🔙 Back to Home</a>
                </div>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
