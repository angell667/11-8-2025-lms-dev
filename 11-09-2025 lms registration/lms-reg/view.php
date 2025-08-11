<?php
// allcourses.php
$host = "localhost";
$username = "root"; // Change if needed
$password = "";     // Change if needed
$database = "lms_course_registration"; // Change this

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM enrolled_courses WHERE CSN IS NOT NULL AND CSN != '' ORDER BY CSN";
$result = $conn->query($sql);

$data = [];
$filterMap = []; // store unique filters

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $csn_parts = explode('_', $row['CSN'], 2);
        if (count($csn_parts) < 2) continue;

        $csn_suffix = $csn_parts[1]; // F22-bsciet_S3_F25

        if (preg_match('/^([^-]+)-([^_]+)_([^_]+)_([^_]+)$/', $csn_suffix, $matches)) {
            $batch = $matches[1];
            $program = $matches[2];
            $semester = $matches[3];
            $academic_year = $matches[4];

            // save unique filters
            $filterMap[$batch][$program][$semester][$academic_year] = true;
        }

        $data[$csn_suffix][] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Courses Grouped by CSN (Filterable)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, rgba(13, 110, 253, 0.85), rgba(0, 123, 255, 0.85)),
                        url('asserts/university-campus.jpg') no-repeat center center/cover;
            background-attachment: fixed;
        }
        .container {
            padding: 30px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: white;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
        }
        .csn-heading {
            background-color: #0d6efd;
            color: white;
            padding: 12px;
            border-radius: 6px;
            margin-top: 40px;
            font-size: 1rem;
        }
        .table-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .form-select {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Back Button -->
    <div class="mb-3">
        <a href="index.php" class="btn btn-light shadow-sm" style="border-radius:8px;">
            ⬅ Back to Home
        </a>
    </div>

    <h2>All Courses Grouped by CSN Details</h2>

    <!-- Cascading Filter Dropdowns -->
    <div class="row mb-4">
        <div class="col-md-3">
            <select id="batchFilter" class="form-select">
                <option value="">Select Batch</option>
                <?php foreach ($filterMap as $batch => $progArr): ?>
                    <option value="<?= htmlspecialchars($batch) ?>"><?= htmlspecialchars($batch) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select id="programFilter" class="form-select" disabled>
                <option value="">Select Program</option>
            </select>
        </div>
        <div class="col-md-3">
            <select id="semesterFilter" class="form-select" disabled>
                <option value="">Select Semester</option>
            </select>
        </div>
        <div class="col-md-3">
            <select id="yearFilter" class="form-select" disabled>
                <option value="">Select Academic Year</option>
            </select>
        </div>
    </div>

    <?php foreach ($data as $csn_suffix => $courses): 
        $batch = $program = $semester = $academic_year = 'N/A';
        if (preg_match('/^([^-]+)-([^_]+)_([^_]+)_([^_]+)$/', $csn_suffix, $matches)) {
            $batch = $matches[1];
            $program = $matches[2];
            $semester = $matches[3];
            $academic_year = $matches[4];
        }
    ?>
        <div class="csn-group" 
             data-batch="<?= htmlspecialchars($batch) ?>" 
             data-program="<?= htmlspecialchars($program) ?>" 
             data-semester="<?= htmlspecialchars($semester) ?>" 
             data-year="<?= htmlspecialchars($academic_year) ?>">

            <div class="csn-heading">
                📘 <strong>Batch:</strong> <?= htmlspecialchars($batch) ?> |
                <strong>Program:</strong> <?= htmlspecialchars($program) ?> |
                <strong>Semester:</strong> <?= htmlspecialchars($semester) ?> |
                <strong>Academic Year:</strong> <?= htmlspecialchars($academic_year) ?>
            </div>

            <div class="table-container mb-4">
                <table class="table table-bordered table-striped course-table">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th>Credit Hours</th>
                            <th>Semester</th>
                            <th>Batch</th>
                            <th>Program</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>CSN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?= $course['id'] ?></td>
                                <td><?= $course['course_code'] ?></td>
                                <td><?= $course['course_title'] ?></td>
                                <td><?= $course['credit_hours'] ?></td>
                                <td><?= $course['semester'] ?></td>
                                <td><?= $course['batch'] ?></td>
                                <td><?= $course['program'] ?></td>
                                <td><?= $course['start_date'] ?></td>
                                <td><?= $course['end_date'] ?></td>
                                <td><?= $course['CSN'] ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach ?>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    const filterMap = <?php echo json_encode($filterMap); ?>;

    $(document).ready(function() {
        $('.course-table').each(function() {
            $(this).DataTable({
                responsive: true,
                pageLength: 10,
                lengthChange: false,
                searching: true,
                ordering: true
            });
        });

        $('#batchFilter').on('change', function() {
            const batch = $(this).val();
            $('#programFilter').prop('disabled', !batch).empty().append('<option value="">Select Program</option>');
            $('#semesterFilter').prop('disabled', true).empty().append('<option value="">Select Semester</option>');
            $('#yearFilter').prop('disabled', true).empty().append('<option value="">Select Academic Year</option>');

            if (batch && filterMap[batch]) {
                Object.keys(filterMap[batch]).forEach(prog => {
                    $('#programFilter').append('<option value="'+prog+'">'+prog+'</option>');
                });
            }
            filterGroups();
        });

        $('#programFilter').on('change', function() {
            const batch = $('#batchFilter').val();
            const prog = $(this).val();
            $('#semesterFilter').prop('disabled', !prog).empty().append('<option value="">Select Semester</option>');
            $('#yearFilter').prop('disabled', true).empty().append('<option value="">Select Academic Year</option>');

            if (batch && prog && filterMap[batch][prog]) {
                Object.keys(filterMap[batch][prog]).forEach(sem => {
                    $('#semesterFilter').append('<option value="'+sem+'">'+sem+'</option>');
                });
            }
            filterGroups();
        });

        $('#semesterFilter').on('change', function() {
            const batch = $('#batchFilter').val();
            const prog = $('#programFilter').val();
            const sem = $(this).val();
            $('#yearFilter').prop('disabled', !sem).empty().append('<option value="">Select Academic Year</option>');

            if (batch && prog && sem && filterMap[batch][prog][sem]) {
                Object.keys(filterMap[batch][prog][sem]).forEach(year => {
                    $('#yearFilter').append('<option value="'+year+'">'+year+'</option>');
                });
            }
            filterGroups();
        });

        $('#yearFilter').on('change', filterGroups);

        function filterGroups() {
            const batch = $('#batchFilter').val();
            const prog = $('#programFilter').val();
            const sem = $('#semesterFilter').val();
            const year = $('#yearFilter').val();

            $('.csn-group').each(function() {
                const match = (!batch || $(this).data('batch') === batch) &&
                              (!prog || $(this).data('program') === prog) &&
                              (!sem || $(this).data('semester') === sem) &&
                              (!year || $(this).data('year') === year);
                $(this).toggle(match);
            });
        }
    });
</script>
</body>
</html>
