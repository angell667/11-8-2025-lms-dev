<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Dashboard stats
$total_students = $conn->query("SELECT COUNT(DISTINCT batch) FROM scheme_of_study")->fetch_row()[0];
$total_programs = $conn->query("SELECT COUNT(DISTINCT program) FROM scheme_of_study")->fetch_row()[0];
$total_courses = $conn->query("SELECT COUNT(*) FROM scheme_of_study")->fetch_row()[0];
$total_registrations = $conn->query("SELECT COUNT(*) FROM enrolled_courses")->fetch_row()[0];
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        body {
            background: linear-gradient(120deg, #e0eafc, #cfdef3);
            min-height: 100vh;
        }
        .dashboard-navbar {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            box-shadow: 0 4px 24px rgba(106,17,203,0.08);
            border-radius: 0 0 24px 24px;
            padding: 0.5rem 0;
        }
        .dashboard-navbar .navbar-brand {
            font-size: 2rem;
            font-weight: bold;
            color: #fff !important;
            letter-spacing: 2px;
            text-shadow: 0 2px 8px #2575fc44;
        }
        .dashboard-navbar .nav-link {
            color: #fff !important;
            font-size: 1.1rem;
            margin: 0 0.5rem;
            border-radius: 20px;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .dashboard-navbar .nav-link.active, .dashboard-navbar .nav-link:hover {
            background: #fff;
            color: #2575fc !important;
            box-shadow: 0 2px 12px #2575fc33;
        }
        .dashboard-navbar .user-info {
            color: #fff;
            font-size: 1rem;
            margin-left: 1.5rem;
            background: rgba(255,255,255,0.12);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .dashboard-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 40px 30px;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 0 40px rgba(37,117,252,0.10);
            animation: fadeInUp 1s cubic-bezier(.23,1.01,.32,1) both;
        }
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(40px); }
            100% { opacity: 1; transform: none; }
        }
        .dashboard-title {
            text-align: center;
            color: #6a11cb;
            margin-bottom: 30px;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .stat-card {
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(37,117,252,0.07);
            padding: 30px 20px;
            background: linear-gradient(120deg, #f8fafc, #e0eafc 80%);
            text-align: center;
            margin-bottom: 30px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-8px) scale(1.04);
            box-shadow: 0 8px 32px #2575fc22;
        }
        .stat-icon {
            font-size: 2.7rem;
            color: #6a11cb;
            margin-bottom: 10px;
            filter: drop-shadow(0 2px 8px #2575fc33);
        }
        .stat-value {
            font-size: 2.3rem;
            font-weight: bold;
            color: #222;
        }
        .stat-label {
            color: #555;
            font-size: 1.1rem;
        }
        .card-header {
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }
        .quick-actions .btn {
            margin-bottom: 10px;
            font-size: 1.1rem;
            border-radius: 16px;
            box-shadow: 0 2px 8px #2575fc11;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .quick-actions .btn:hover {
            background: #2575fc;
            color: #fff;
            box-shadow: 0 4px 16px #2575fc33;
        }
    </style>
</head>
</head>
<body>
<nav class="navbar navbar-expand-lg dashboard-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fa fa-graduation-cap me-2"></i> LMS <span style="font-size:1.1rem;font-weight:400;">Dashboard</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="navbar-nav">
                <a class="nav-link active" href="dashboard.php"><i class="fa fa-home me-1"></i> Dashboard</a>
                <a class="nav-link" href="index.php"><i class="fa fa-clipboard-list me-1"></i> Registration</a>
                <a class="nav-link" href="course_selection.php"><i class="fa fa-plus me-1"></i> Create</a>
                <a class="nav-link" href="edit.php"><i class="fa fa-edit me-1"></i> Edit</a>
                <a class="nav-link" href="view.php"><i class="fa fa-eye me-1"></i> View</a>
                <a class="nav-link text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-1"></i> Logout</a>
            </div>
            <span class="user-info ms-3"><i class="fa fa-user-circle"></i> <?= htmlspecialchars($username) ?> <span style="font-size:0.95em;opacity:0.8;">(<?= htmlspecialchars($role) ?>)</span></span>
        </div>
    </div>
</nav>
<div class="dashboard-container">
    <h2 class="dashboard-title">Welcome, <?= htmlspecialchars($username) ?>! <span style="font-size:1.2rem;">🎉</span></h2>
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-value"><?= $total_students ?></div>
                <div class="stat-label">Batches</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-graduation-cap"></i></div>
                <div class="stat-value"><?= $total_programs ?></div>
                <div class="stat-label">Programs</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-book"></i></div>
                <div class="stat-value"><?= $total_courses ?></div>
                <div class="stat-label">Courses</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-clipboard-list"></i></div>
                <div class="stat-value"><?= $total_registrations ?></div>
                <div class="stat-label">Registrations</div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm quick-actions">
                <div class="card-header bg-primary text-white">Quick Actions</div>
                <div class="card-body">
                    <a href="index.php" class="btn btn-outline-primary mb-2 w-100"><i class="fa fa-clipboard-list me-1"></i> New Registration</a>
                    <a href="edit.php" class="btn btn-outline-secondary mb-2 w-100"><i class="fa fa-edit me-1"></i> Edit Registration</a>
                    <a href="view.php" class="btn btn-outline-success mb-2 w-100"><i class="fa fa-eye me-1"></i> View All</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Info</div>
                <div class="card-body">
                    <p>Use the dashboard to manage course registrations, view statistics, and access all features of the LMS system. Only authenticated users can access this panel.</p>
                    <ul>
                        <li>Secure authentication</li>
                        <li>Modern, responsive design</li>
                        <li>Quick navigation</li>
                        <li>Animated UI for a delightful experience</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // Animate navbar and dashboard
    gsap.from('.dashboard-navbar', { opacity: 0, y: -40, duration: 1, ease: 'power2.out' });
    gsap.from('.dashboard-container', { opacity: 0, y: 40, duration: 1, delay: 0.3, ease: 'power2.out' });
    gsap.from('.stat-card', { opacity: 0, scale: 0.8, stagger: 0.15, duration: 0.7, delay: 0.7, ease: 'back.out(1.7)' });
</script>
</body>
</html>
