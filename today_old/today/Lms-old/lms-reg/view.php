
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$host = "localhost";
$username = "root";
$password = "";
$database = "lms_course_registration";
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM enrolled_courses WHERE CSN IS NOT NULL AND CSN != '' ORDER BY CSN";
$result = $conn->query($sql);
$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $csn_parts = explode('_', $row['CSN'], 2);
        if (count($csn_parts) < 2) continue;
        $csn_suffix = $csn_parts[1];
        $data[$csn_suffix][] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grouped Courses by CSN (Filterable)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        body {
            background: linear-gradient(120deg, #e0eafc, #cfdef3);
            min-height: 100vh;
            padding: 0;
        }
        .super-navbar {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            box-shadow: 0 4px 24px rgba(106,17,203,0.08);
            border-radius: 0 0 24px 24px;
            padding: 0.5rem 0;
            animation: navbarFadeIn 1.2s cubic-bezier(.68,-0.55,.27,1.55);
        }
        @keyframes navbarFadeIn {
            from { opacity: 0; transform: translateY(-40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .super-navbar .navbar-brand {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            letter-spacing: 2px;
            text-shadow: 0 2px 8px #0002;
        }
        .super-navbar .nav-link {
            color: #fff !important;
            font-size: 1.1rem;
            margin-right: 1rem;
            transition: color 0.2s, background 0.2s;
            border-radius: 8px;
        }
        .super-navbar .nav-link.active, .super-navbar .nav-link:hover {
            background: rgba(255,255,255,0.18);
            color: #ffe082 !important;
        }
        .super-navbar .user-info {
            color: #ffe082;
            font-weight: 500;
            margin-left: 1rem;
        }
        .csn-heading {
            background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
            color: white;
            padding: 14px 18px;
            border-radius: 10px;
            margin-top: 40px;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(24,90,157,0.08);
            letter-spacing: 1px;
            animation: fadeInUp 1s;
        }
        .table-container {
            background: #fff;
            padding: 18px 12px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            animation: fadeInUp 1.2s;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .back-btn {
            position: fixed;
            left: 30px;
            bottom: 30px;
            z-index: 999;
            background: linear-gradient(90deg, #ff758c 0%, #ff7eb3 100%);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            box-shadow: 0 4px 16px rgba(255,117,140,0.18);
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, transform 0.2s;
            cursor: pointer;
        }
        .back-btn:hover {
            background: linear-gradient(90deg, #ff7eb3 0%, #ff758c 100%);
            transform: scale(1.08) rotate(-8deg);
        }
        .container {
            margin-top: 40px;
            margin-bottom: 40px;
            animation: fadeInUp 1.3s;
        }
    </style>
</head>
<body>

<!-- Super Cute Navbar -->
<nav class="navbar navbar-expand-lg super-navbar shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php"><i class="fa fa-graduation-cap me-2"></i>LMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="course_selection.php"><i class="fa fa-plus-circle"></i> Create</a></li>
                <li class="nav-item"><a class="nav-link" href="edit.php"><i class="fa fa-edit"></i> Edit</a></li>
                <li class="nav-item"><a class="nav-link active" href="view.php"><i class="fa fa-eye"></i> View</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
            </ul>
            <span class="user-info ms-3"><i class="fa fa-user-circle"></i> <?= htmlspecialchars($_SESSION['username'] ?? '') ?></span>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="text-center mb-4" style="font-weight:700; color:#2575fc; letter-spacing:1px;">All Courses Grouped by CSN Details</h2>

    <?php foreach ($data as $csn_suffix => $courses): 
        $batch = $program = $semester = $academic_year = 'N/A';
        if (preg_match('/^([^-]+)-([^_]+)_([^_]+)_([^_]+)$/', $csn_suffix, $matches)) {
            $batch = $matches[1];
            $program = $matches[2];
            $semester = $matches[3];
            $academic_year = $matches[4];
        }
    ?>
        <div class="csn-heading">
            <i class="fa fa-book-open"></i> <strong>Batch:</strong> <?= htmlspecialchars($batch) ?> |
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
    <?php endforeach ?>
</div>

<!-- Floating Back Button -->
<button class="back-btn" onclick="window.history.back()" title="Go Back">
    <i class="fa fa-arrow-left"></i>
</button>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('.course-table').each(function() {
            $(this).DataTable({
                responsive: true,
                pageLength: 10,
                lengthChange: false,
                searching: true,
                ordering: true,
                initComplete: function () {
                    this.api().columns([4, 5, 6]).every(function () {
                        var column = this;
                        var select = $('<select class="form-select form-select-sm"><option value="">Filter</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function () {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                column.search(val ? '^' + val + '$' : '', true, false).draw();
                            });
                        column.data().unique().sort().each(function (d) {
                            select.append('<option value="' + d + '">' + d + '</option>')
                        });
                    });
                }
            });
        });
        // Animate page load
        gsap.from('body', {opacity:0, duration:0.7, ease:'power2.out'});
    });
</script>

</body>
</html>
