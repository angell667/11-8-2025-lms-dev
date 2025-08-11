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
    <title>Skills University LMS — Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        :root{
            --bg-1:#061427;          /* dark navy to match login */
            --bg-2:#0b1a33;
            --brand-blue:#1d4ed8;    /* university blue */
            --brand-gold:#f59e0b;    /* university gold */
            --card:#ffffff;
            --muted:#6b7280;
        }

        body {
            min-height: 100vh;
            background:
              radial-gradient(1200px 600px at 15% -10%, rgba(29,78,216,.18), transparent 60%),
              radial-gradient(900px 500px at 120% 110%, rgba(245,158,11,.18), transparent 60%),
              linear-gradient(180deg, var(--bg-1), var(--bg-2));
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
        }

        /* Navbar: glassy card */
        .dashboard-navbar {
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 6px 30px rgba(0,0,0,.25);
            border-bottom: 1px solid rgba(255,255,255,.12);
            border-radius: 0 0 22px 22px;
            padding: .6rem 0;
        }
        .dashboard-navbar .navbar-brand{
            color: #fff !important;
            letter-spacing: 1.5px;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            text-shadow: 0 2px 10px rgba(0,0,0,.25);
        }
        .dashboard-navbar .nav-link{
            color: #eef2ff !important;
            font-weight: 600;
            border-radius: 14px;
            margin: 0 .25rem;
            padding: .45rem .8rem;
            transition: background .2s, color .2s, box-shadow .2s, transform .2s;
        }
        .dashboard-navbar .nav-link.active, .dashboard-navbar .nav-link:hover{
            background: #fff;
            color: var(--brand-blue) !important;
            box-shadow: 0 8px 24px rgba(0,0,0,.18);
            transform: translateY(-1px);
        }
        .dashboard-navbar .user-info{
            color: #fff;
            background: linear-gradient(90deg, rgba(29,78,216,.25), rgba(245,158,11,.25));
            border: 1px solid rgba(255,255,255,.25);
            padding: .4rem .9rem;
            border-radius: 999px;
        }

        /* Sidebar trigger (mobile) */
        .btn-sidebar { color: #fff; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); border-radius: 10px; padding: .35rem .6rem; margin-right: .6rem; }
        .btn-sidebar:hover { background: rgba(255,255,255,.22); }

        /* Layout with sidebar */
        .layout { display: grid; grid-template-columns: 280px 1fr; gap: 24px; max-width: 1400px; margin: 28px auto; padding: 0 18px; }

        .sidebar {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 24px 50px rgba(0,0,0,.22);
            border: 1px solid #eef2ff;
            position: sticky; top: 18px; height: calc(100vh - 120px);
            padding: 18px 14px;
            display: flex; flex-direction: column;
        }
        .sidebar-header { display: flex; align-items: center; gap: 10px; padding: 6px 10px 14px; border-bottom: 1px dashed #e5e7eb; margin-bottom: 12px; }
        .sidebar-header .brand-logo { width: 28px; height: 28px; border-radius: 6px; object-fit: cover; box-shadow: 0 6px 18px rgba(0,0,0,.12); }
        .sidebar-header .brand-text { font-weight: 800; color: var(--brand-blue); font-family: 'Playfair Display', serif; }

        .menu { list-style: none; margin: 6px 0 0; padding: 0; display: grid; gap: 6px; }
        .menu a { display: flex; align-items: center; gap: 10px; padding: 11px 12px; color: #0f172a; text-decoration: none; border-radius: 12px; border: 1px solid transparent; font-weight: 600; }
        .menu a .fa { width: 20px; text-align: center; color: var(--brand-blue); }
        .menu a:hover { background: #f8fafc; border-color: #e2e8f0; transform: translateY(-1px); transition: all .2s ease; }
        .menu a.active { background: linear-gradient(90deg, rgba(29,78,216,.08), rgba(245,158,11,.06)); border-color: #dbeafe; }

        @media (max-width: 992px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { position: fixed; z-index: 1040; left: 12px; right: 12px; top: 74px; height: auto; transform-origin: top center; transform: scale(.98) translateY(-10px); opacity: 0; pointer-events: none; }
            .sidebar.open { opacity: 1; transform: none; pointer-events: auto; }
        }

        /* Main container */
        .dashboard-container{
            max-width: 100%;
            margin: 0 auto 48px;
            padding: 38px 30px;
            background: var(--card);
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0,0,0,.25);
            animation: fadeInUp 1s cubic-bezier(.23,1.01,.32,1) both;
        }
        @keyframes fadeInUp{0%{opacity:0;transform:translateY(40px)}100%{opacity:1;transform:none}}

        .dashboard-title{
            text-align: center;
            margin-bottom: 28px;
            font-size: 2.1rem;
            font-weight: 800;
            color: var(--brand-blue);
            font-family: 'Playfair Display', serif;
        }

        /* Stat cards */
        .stat-card{
            border-radius: 18px;
            padding: 26px 20px;
            background: linear-gradient(180deg, #f8fafc, #ffffff);
            border: 1px solid #eef2ff;
            text-align: center;
            margin-bottom: 30px;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s;
        }
        .stat-card:hover{ transform: translateY(-6px); box-shadow: 0 14px 28px rgba(0,0,0,.12); border-color: #dde3ff; }
        .stat-icon{ font-size: 2.2rem; color: var(--brand-blue); margin-bottom: 6px; filter: drop-shadow(0 2px 6px rgba(29,78,216,.25)); }
        .stat-value{ font-size: 2rem; font-weight: 800; color: #0f172a; }
        .stat-label{ color: #475569; font-size: 0.95rem; letter-spacing: .02em; }

        /* Card headers */
        .card-header{ font-weight: 700; font-size: 1.05rem; letter-spacing: .06em; background: linear-gradient(90deg, var(--brand-blue), var(--brand-gold)); color: #fff; }

        /* Buttons */
        .quick-actions .btn{ border-radius: 14px; font-weight: 600; padding: .6rem .9rem; transition: transform .15s, box-shadow .2s; }
        .quick-actions .btn:hover{ transform: translateY(-2px); box-shadow: 0 12px 24px rgba(0,0,0,.12); }
        .btn-outline-primary{ border-color: var(--brand-blue); color: var(--brand-blue); }
        .btn-outline-primary:hover{ background: var(--brand-blue); color: #fff; }
        .btn-outline-secondary:hover{ background: #334155; color: #fff; }
        .btn-outline-success{ border-color: #16a34a; color: #16a34a; }
        .btn-outline-success:hover{ background: #16a34a; color: #fff; }
    </style>
</head>
</head>
<body>
<nav class="navbar navbar-expand-lg dashboard-navbar shadow-sm">
    <div class="container">
        <button class="btn btn-sidebar d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar"><i class="fa fa-bars"></i></button>
        <a class="navbar-brand" href="#"><i class="fa fa-graduation-cap me-2"></i> Skills University <span style="font-size:1.1rem;font-weight:400;">LMS</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="navbar-nav">
                <a class="nav-link active" href="dashboard.php"><i class="fa fa-home me-1"></i> Dashboard</a>
                <a class="nav-link text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-1"></i> Logout</a>
            </div>
            <span class="user-info ms-3"><i class="fa fa-user-circle"></i> <?= htmlspecialchars($username) ?> <span style="font-size:0.95em;opacity:0.8;">(<?= htmlspecialchars($role) ?>)</span></span>
        </div>
    </div>
</nav>
<div class="layout">
    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-header">
            <img class="brand-logo" src="asserts/Skills University.png" alt="Skills University" />
            <div class="brand-text">Dashboard</div>
        </div>
        <ul class="menu">
            <li><a class="active" href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-clipboard-list"></i> Registration</a></li>
            <li><a href="course_selection.php"><i class="fa fa-plus"></i> Create</a></li>
            <li><a href="edit.php"><i class="fa fa-edit"></i> Edit</a></li>
            <li><a href="view.php"><i class="fa fa-eye"></i> View</a></li>
        </ul>
        <div class="mt-auto small text-muted px-2">© <?= date('Y') ?> Skills University</div>
    </aside>
    <main>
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
    </main>
</div>
<script>
    // Animate navbar, sidebar and content
    gsap.from('.dashboard-navbar', { opacity: 0, y: -40, duration: 0.9, ease: 'power2.out' });
    gsap.from('.sidebar', { opacity: 0, x: -20, duration: 0.9, delay: .2, ease: 'power2.out' });
    gsap.from('.dashboard-container', { opacity: 0, y: 30, duration: 0.9, delay: 0.3, ease: 'power2.out' });
    gsap.from('.stat-card', { opacity: 0, scale: 0.92, stagger: 0.12, duration: 0.6, delay: 0.6, ease: 'back.out(1.7)' });

    // Sidebar toggle (mobile)
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }
</script>
</body>
</html>
