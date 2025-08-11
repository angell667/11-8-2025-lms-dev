<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$error = '';
$success = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reg_username = trim($_POST['reg_username'] ?? '');
    $reg_password = $_POST['reg_password'] ?? '';
    $reg_password2 = $_POST['reg_password2'] ?? '';
    if (!$reg_username || !$reg_password || !$reg_password2) {
        $error = "All fields are required.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $reg_username)) {
        $error = "Username must be 3-30 characters, letters, numbers, or underscores.";
    } elseif (strlen($reg_password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($reg_password !== $reg_password2) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $reg_username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            $stmt->close();
            $hash = password_hash($reg_password, PASSWORD_DEFAULT);
            $role = 'student';
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $reg_username, $hash, $role);
            if ($stmt->execute()) {
                $success = "Registration successful! You can now <a href='login.php'>login</a>.";
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>National Skills University - Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #0a0a23;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .nsu-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a0a23 0%, #3a3a7c 100%);
            animation: bgfade 2s ease;
        }
        @keyframes bgfade {
            from { filter: blur(8px) brightness(0.7); }
            to { filter: blur(0) brightness(1); }
        }
        .nsu-card {
            display: flex;
            width: 1200px;
            height: 700px;
            background: #fff;
            border-radius: 36px;
            overflow: hidden;
            box-shadow: 0 12px 60px 0 rgba(30,40,120,0.22);
            animation: popin 0.8s cubic-bezier(.68,-0.55,.27,1.55);
        }
        @keyframes popin {
            0% { transform: scale(0.85) translateY(60px); opacity: 0; }
            100% { transform: scale(1) translateY(0); opacity: 1; }
        }
        .nsu-left {
            flex: 1.3;
            background: linear-gradient(120deg, #1e3c72 0%, #2a5298 100%), url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80') center center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            animation: slideInLeft 1.1s cubic-bezier(.68,-0.55,.27,1.55);
        }
        @keyframes slideInLeft {
            0% { transform: translateX(-120px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        .nsu-left:before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.38);
            border-radius: 0 0 0 36px;
        }
        .nsu-left-content {
            position: relative;
            z-index: 2;
            color: #fff;
            padding: 64px 48px 48px 48px;
            width: 100%;
            border: 3px solid rgba(255,255,255,0.7);
            border-radius: 36px;
            margin: 48px 0 48px 36px;
            background: rgba(0,0,0,0.18);
            box-shadow: 0 8px 32px 0 rgba(30,40,120,0.10);
        }
        .nsu-logo-uni img {
            width: 90px;
            margin-bottom: 32px;
            filter: drop-shadow(0 2px 8px #2226);
            animation: fadeIn 1.2s;
        }
        .nsu-quote {
            font-size: 1.1rem;
            letter-spacing: 0.12em;
            margin-bottom: 38px;
            opacity: 0.92;
            font-weight: 500;
            animation: fadeIn 1.3s;
        }
        .nsu-title-big {
            font-family: 'Playfair Display', serif;
            font-size: 2.9rem;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 22px;
            letter-spacing: -1px;
            animation: fadeIn 1.4s;
        }
        .nsu-desc {
            font-size: 1.18rem;
            opacity: 0.96;
            max-width: 400px;
            animation: fadeIn 1.5s;
        }
        .nsu-right {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0 64px;
            position: relative;
            animation: slideInRight 1.1s cubic-bezier(.68,-0.55,.27,1.55);
        }
        @keyframes slideInRight {
            0% { transform: translateX(120px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        .nsu-login-logo img {
            width: 60px;
            margin-bottom: 32px;
            filter: drop-shadow(0 2px 8px #2223);
            animation: fadeIn 1.2s;
        }
        .nsu-login-welcome {
            font-family: 'Playfair Display', serif;
            font-size: 2.3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #181818;
            text-align: center;
            animation: fadeIn 1.3s;
        }
        .nsu-login-sub {
            color: #888;
            font-size: 1.13rem;
            margin-bottom: 36px;
            text-align: center;
            animation: fadeIn 1.4s;
        }
        .nsu-login-form {
            width: 100%;
            max-width: 400px;
            margin: 0 auto 0 auto;
            animation: fadeIn 1.5s;
        }
        .nsu-form-group {
            margin-bottom: 22px;
        }
        .nsu-form-group label {
            display: block;
            margin-bottom: 9px;
            color: #222;
            font-size: 1.13rem;
            font-weight: 600;
        }
        .nsu-form-group input[type="text"],
        .nsu-form-group input[type="password"] {
            width: 100%;
            padding: 15px 18px;
            border: 1.5px solid #e5e5e5;
            border-radius: 10px;
            font-size: 1.13rem;
            background: #f8f8f8;
            transition: border 0.2s, box-shadow 0.2s;
            outline: none;
            box-shadow: 0 2px 8px #0001;
        }
        .nsu-form-group input[type="text"]:focus,
        .nsu-form-group input[type="password"]:focus {
            border: 1.5px solid #2a5298;
            box-shadow: 0 2px 12px #2a529822;
        }
        .nsu-login-btn {
            width: 100%;
            background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 15px 0;
            font-size: 1.18rem;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 10px;
            box-shadow: 0 2px 12px #2a529822;
            transition: background 0.2s, box-shadow 0.2s;
        }
        .nsu-login-btn:hover {
            background: linear-gradient(90deg, #2a5298 0%, #1e3c72 100%);
            box-shadow: 0 4px 18px #2a529833;
        }
        .nsu-login-bottom {
            text-align: center;
            color: #888;
            font-size: 1.09rem;
            margin-top: 38px;
            animation: fadeIn 1.7s;
        }
        .nsu-login-bottom a {
            color: #2a5298;
            font-weight: 700;
            text-decoration: none;
        }
        .nsu-login-bottom a:hover {
            text-decoration: underline;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-pop { animation: popin 0.8s cubic-bezier(.68,-0.55,.27,1.55); }
        .animate-slide-in { animation: slideInLeft 1.1s cubic-bezier(.68,-0.55,.27,1.55); }
        .animate-slide-in-right { animation: slideInRight 1.1s cubic-bezier(.68,-0.55,.27,1.55); }
        .animate-fade-in { animation: fadeIn 1.2s; }
        @media (max-width: 1400px) {
            .nsu-card { width: 98vw; height: auto; min-height: 600px; }
        }
        @media (max-width: 900px) {
            .nsu-card { flex-direction: column; height: auto; }
            .nsu-left { min-height: 260px; }
            .nsu-right { padding: 32px 8vw; }
        }
        @media (max-width: 600px) {
            .nsu-left { display: none; }
            .nsu-right { width: 100vw; padding: 32px 5vw; }
        }
    </style>
</head>
<body>
<div class="nsu-bg">
  <div class="nsu-card animate-pop">
    <div class="nsu-left animate-slide-in">
      <div class="nsu-left-content">
        <div class="nsu-logo-uni animate-fade-in">
          <img src="asserts/Skills University.png" alt="National Skills University" />
        </div>
        <div class="nsu-quote animate-fade-in">National Skills University</div>
        <div class="nsu-title-big animate-fade-in">Create Your NSU Account</div>
        <div class="nsu-desc animate-fade-in">Join the National Skills University LMS and unlock your potential with world-class resources and a supportive community.</div>
      </div>
    </div>
    <div class="nsu-right animate-slide-in-right">
      <div class="nsu-login-logo animate-fade-in">
        <img src="asserts/Skills University.png" alt="NSU Logo" style="width:60px;">
      </div>
      <div class="nsu-login-welcome animate-fade-in">Sign Up</div>
      <div class="nsu-login-sub animate-fade-in">Create your account to get started</div>
      <?php if ($error): ?>
        <div class="alert alert-danger animate-fade-in" style="padding:10px 16px;font-size:1.05rem; margin-bottom:18px; border-radius:8px; background:#ffe5e5; color:#b91c1c; border:none;"> <?= htmlspecialchars($error) ?> </div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success animate-fade-in" style="padding:10px 16px;font-size:1.05rem; margin-bottom:18px; border-radius:8px; background:#e6ffed; color:#15803d; border:none;"> <?= $success ?> </div>
      <?php endif; ?>
      <form method="POST" autocomplete="off" class="nsu-login-form animate-fade-in">
        <div class="nsu-form-group">
          <label for="reg_username">Username</label>
          <input type="text" id="reg_username" name="reg_username" required pattern="[a-zA-Z0-9_]{3,30}" title="3-30 characters, letters, numbers, or underscores">
        </div>
        <div class="nsu-form-group">
          <label for="reg_password">Password</label>
          <input type="password" id="reg_password" name="reg_password" required minlength="6">
        </div>
        <div class="nsu-form-group">
          <label for="reg_password2">Confirm Password</label>
          <input type="password" id="reg_password2" name="reg_password2" required minlength="6">
        </div>
        <button type="submit" class="nsu-login-btn">Create Account</button>
      </form>
      <div class="nsu-login-bottom animate-fade-in">Already have an account? <a href="login.php">Login</a></div>
    </div>
  </div>
</div>
</body>
</html>
