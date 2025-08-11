<?php
// --- USERS TABLE CREATION SQL (run in phpMyAdmin or MySQL CLI) ---
// CREATE TABLE users (
//   id INT AUTO_INCREMENT PRIMARY KEY,
//   username VARCHAR(50) NOT NULL UNIQUE,
//   password VARCHAR(255) NOT NULL,
//   role ENUM('admin','professor') DEFAULT 'professor',
//   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );

session_start();
$conn = new mysqli("localhost", "root", "", "lms_course_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Registration AJAX
    if (isset($_POST['register_user'])) {
        header('Content-Type: application/json');
        $reg_username = trim($_POST['reg_username'] ?? '');
        $reg_password = $_POST['reg_password'] ?? '';
        if (!$reg_username || !$reg_password) {
            echo json_encode(["success" => false, "message" => "All fields are required."]);
            exit;
        }
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $reg_username)) {
            echo json_encode(["success" => false, "message" => "Username must be 3-30 characters, letters, numbers, or underscores."]);
            exit;
        }
        if (strlen($reg_password) < 6) {
            echo json_encode(["success" => false, "message" => "Password must be at least 6 characters."]);
            exit;
        }
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $reg_username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            echo json_encode(["success" => false, "message" => "Username already exists."]);
            exit;
        }
        $stmt->close();
        $hash = password_hash($reg_password, PASSWORD_DEFAULT);
        $role = 'professor';
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $reg_username, $hash, $role);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Registration successful! You can now log in."]);
        } else {
            echo json_encode(["success" => false, "message" => "Registration failed. Try again."]);
        }
        exit;
    }
    // Login
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $row['role'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Skills University LMS — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            --bg-1: #061427;
            --bg-2: #0b1a33;
            --card: #ffffff;
            --muted: #6b7280;
            --text: #0b0b0c;
            --brand: #0f172a;
            --brand-blue: #1d4ed8; /* university blue */
            --brand-gold: #f59e0b; /* university gold */
            --focus: var(--brand-blue);
            --ring: rgba(29,78,216,.22);
            --shadow-strong: 0 30px 60px rgba(0,0,0,.35), 0 18px 36px rgba(0,0,0,.25);
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: radial-gradient(1200px 600px at 15% -10%, rgba(29,78,216,.18), transparent 60%),
                        radial-gradient(900px 500px at 120% 110%, rgba(245,158,11,.18), transparent 60%),
                        linear-gradient(180deg, var(--bg-1), var(--bg-2));
            color: var(--text);
            overflow-x: hidden;
        }

        .auth-wrapper {
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: clamp(16px, 2vw, 24px);
        }

        .auth-card {
            width: min(1200px, 96vw);
            height: min(760px, 92dvh);
            background: transparent;
            border-radius: 26px;
            box-shadow: var(--shadow-strong);
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.08fr 1fr;
            isolation: isolate;
            transform: translateY(10px);
            opacity: 0;
            animation: cardIn .9s cubic-bezier(.2,.8,.2,1) .05s forwards;
        }

        @keyframes cardIn { to { transform: translateY(0); opacity: 1; } }

        /* Left visual panel */
        .art-panel {
            position: relative;
            overflow: hidden;
            border-top-left-radius: 22px;
            border-bottom-left-radius: 22px;
        }
        .art-bg {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
            filter: saturate(1.2) contrast(1.05);
            transform: scale(1.04);
            animation: pan 18s ease-in-out infinite alternate;
        }
        .art-overlay { position: absolute; inset: 0; background: linear-gradient(130deg, rgba(3,7,18,.15), rgba(3,7,18,.55) 60%); }
        @keyframes pan { 0%{transform:scale(1.05) translateX(-6px)} 100%{transform:scale(1.1) translateX(6px)} }

        .art-frame {
            position: absolute; inset: 24px; border-radius: 20px;
            border: 3px solid rgba(245,158,11,.9);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.25);
            pointer-events: none;
            animation: glow 3.5s ease-in-out infinite;
        }
        @keyframes glow { 0%,100%{box-shadow: inset 0 0 0 1px rgba(245,158,11,.25), 0 0 0 0 rgba(245,158,11,.0)} 50%{box-shadow: inset 0 0 0 1px rgba(245,158,11,.35), 0 10px 30px rgba(0,0,0,.35)} }

        .art-content {
            position: absolute; inset: 24px; display: flex; flex-direction: column; justify-content: space-between; color: #fff;
        }
        .quote-kicker { letter-spacing: .25em; font-size: 12px; opacity: .9; }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            line-height: .98;
            font-size: clamp(34px, 3.6vw, 54px);
            margin: 0 0 10px 0;
            text-shadow: 0 6px 30px rgba(0,0,0,.35);
        }
        .hero-sub { max-width: 460px; opacity: .92; font-size: 12.5px; }

        /* Right form panel */
        .form-panel {
            position: relative;
            background: var(--card);
            border-top-right-radius: 26px; border-bottom-right-radius: 26px;
            padding: clamp(28px, 4vw, 48px);
            display: grid; align-content: start; justify-items: center;
        }
        .brand { font-weight: 700; color: #0f172a; align-self: start; justify-self: end; display: inline-flex; align-items: center; gap: 10px; }
        .brand-logo { width: 28px; height: 28px; border-radius: 6px; object-fit: cover; box-shadow: 0 6px 20px rgba(0,0,0,.15); }
        .brand strong { color: var(--brand-blue); }

        .welcome { font-family: 'Playfair Display', serif; font-size: clamp(28px, 3vw, 38px); font-weight: 700; margin-top: 18px; color: var(--brand-blue); }
        .subtitle { color: var(--muted); font-size: 13px; margin-top: 6px; margin-bottom: 22px; }

        .alert { width: 100%; max-width: 460px; }

        .auth-form { width: 100%; max-width: 480px; }
        .floating { position: relative; margin-bottom: 18px; }
        .floating input {
            width: 100%;
            padding: 18px 44px 18px 16px;
            border-radius: 12px;
            border: 1.5px solid #e5e7eb;
            background: #f9fafb;
            outline: none; transition: box-shadow .25s, border-color .25s, background .25s;
            font-size: 14px;
        }
        .floating input:focus { border-color: var(--focus); box-shadow: 0 0 0 6px var(--ring); background: #fff; }
        .floating label {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #9aa0a6; pointer-events: none; background: transparent;
            transition: all .2s ease; padding: 0 6px; font-size: 14px;
        }
        .floating input:focus + label, .floating.has-value label { top: -8px; transform: none; font-size: 12px; color: var(--focus); background: #fff; }
        .floating .field-icon { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #9aa0a6; cursor: pointer; font-size: 18px; }

        .form-extras { display: flex; justify-content: space-between; align-items: center; margin: 6px 2px 16px; font-size: 13px; }
        .checkbox { display: inline-flex; align-items: center; gap: 8px; user-select: none; cursor: pointer; color: #444; }
        .checkbox input { width: 18px; height: 18px; accent-color: var(--focus); }
        .link { color: var(--brand-blue); text-decoration: none; }
        .link:hover { text-decoration: underline; }

        .btn.primary { width: 100%; padding: 14px 16px; border-radius: 12px; border: 0; color: #fff; font-weight: 600; background: linear-gradient(135deg, var(--brand-blue), #0b5ed7); box-shadow: 0 10px 20px rgba(0,0,0,.25); transition: transform .12s ease, box-shadow .2s ease, filter .2s ease; }
        .btn.primary:hover { transform: translateY(-1px); filter: brightness(1.05); box-shadow: 0 14px 28px rgba(0,0,0,.3); }
        .btn.primary:active { transform: translateY(0); }

        .btn.google { width: 100%; margin-top: 10px; padding: 12px 16px; border-radius: 12px; border: 1.5px solid #e5e7eb; background: #fff; color: #111; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 10px; transition: background .2s, border-color .2s; }
        .btn.google:hover { background: #fafafa; border-color: #d1d5db; }
        .g-icon { display: inline-grid; place-items: center; width: 20px; height: 20px; border-radius: 50%; background: conic-gradient(from 0deg, #ea4335 0 25%, #fbbc05 25% 50%, #34a853 50% 75%, #4285f4 75% 100%); -webkit-mask: radial-gradient(circle at 50% 50%, transparent 35%, black 36%); mask: radial-gradient(circle at 50% 50%, transparent 35%, black 36%); }

        .foot-note { text-align: center; color: #6b7280; font-size: 13px; margin-top: 16px; }
        .foot-note a { color: var(--brand-blue); font-weight: 600; text-decoration: none; }
        .foot-note a:hover { text-decoration: underline; }

        /* Responsive */
        @media (max-width: 980px) {
            .auth-card { grid-template-columns: 1fr; height: auto; }
            .art-panel { height: 320px; border-bottom-left-radius: 0; border-top-right-radius: 22px; }
            .art-frame, .art-content { inset: 18px; }
            .form-panel { border-top-right-radius: 0; }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="art-panel">
            <img class="art-bg" src="https://upload.wikimedia.org/wikipedia/commons/b/b5/Nsu-mukhtar-auditorium.jpg" alt="Skills University" />
            <div class="art-overlay" aria-hidden="true"></div>
            <div class="art-frame" aria-hidden="true"></div>
            <div class="art-content">
                <div class="quote-kicker">A WISE QUOTE</div>
                <div></div>
                <div>
                    <h1 class="hero-title">Learn<br/>Lead<br/>Succeed</h1>
                    <p class="hero-sub">You can get everything you want if you work hard, trust the process, and stick to the plan.</p>
                </div>
            </div>
        </div>
        <div class="form-panel">
            <div class="brand">
                <img class="brand-logo" src="asserts/Skills University.png" alt="Skills University" />
                <div>Skills University <strong>LMS</strong></div>
            </div>
            <div class="welcome">Welcome back</div>
            <p class="subtitle">Use your university credentials to access your courses</p>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form" autocomplete="off">
                <div class="floating">
                    <input type="text" id="username" name="username" required />
                    <label for="username">Username</label>
                    <i class="ri-user-3-line field-icon" aria-hidden="true"></i>
                </div>
                <div class="floating">
                    <input type="password" id="password" name="password" required />
                    <label for="password">Password</label>
                    <i class="ri-eye-line field-icon" id="togglePassword" role="button" aria-label="Toggle password"></i>
                </div>
                <div class="form-extras">
                    <label class="checkbox">
                        <input type="checkbox" name="remember" />
                        <span>Remember me</span>
                    </label>
                    <a class="link" href="#">Forgot Password</a>
                </div>
                <button class="btn primary" type="submit">Sign In</button>
                <button class="btn google" type="button"><span class="g-icon"></span> Sign in with Google</button>
                <div class="foot-note">Don't have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Sign Up</a></div>
            </form>
        </div>
    </div>
</div>

<!-- Registration Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" id="registerForm">
        <div class="modal-header">
          <h5 class="modal-title" id="registerModalLabel">Register New Professor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div id="register-error" class="alert alert-danger d-none"></div>
          <div id="register-success" class="alert alert-success d-none"></div>
          <div class="mb-3">
            <label for="reg_username" class="form-label">Username</label>
            <input type="text" class="form-control" id="reg_username" name="reg_username" required>
          </div>
          <div class="mb-3">
            <label for="reg_password" class="form-label">Password</label>
            <input type="password" class="form-control" id="reg_password" name="reg_password" required>
          </div>
          <div class="mb-3">
            <label for="reg_password2" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="reg_password2" name="reg_password2" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Register</button>
        </div>
      </form>
    </div>
  </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Floating label support for prefilled values
document.querySelectorAll('.floating input').forEach(function(el){
    var onInput = function(){ el.parentElement.classList.toggle('has-value', !!el.value); };
    el.addEventListener('input', onInput); onInput();
});

// Password toggle
const toggle = document.getElementById('togglePassword');
if (toggle) {
    toggle.addEventListener('click', function(){
        const field = document.getElementById('password');
        const isPwd = field.getAttribute('type') === 'password';
        field.setAttribute('type', isPwd ? 'text' : 'password');
        toggle.classList.toggle('ri-eye-off-line', isPwd);
        toggle.classList.toggle('ri-eye-line', !isPwd);
    });
}

// Registration AJAX
const regForm = document.getElementById('registerForm');
if (regForm) {
  regForm.onsubmit = async function(e) {
    e.preventDefault();
    const username = document.getElementById('reg_username').value.trim();
    const password = document.getElementById('reg_password').value;
    const password2 = document.getElementById('reg_password2').value;
    const errorDiv = document.getElementById('register-error');
    const successDiv = document.getElementById('register-success');
    errorDiv.classList.add('d-none');
    successDiv.classList.add('d-none');
    if (!username || !password || !password2) {
        errorDiv.textContent = 'All fields are required.';
        errorDiv.classList.remove('d-none');
        return;
    }
    if (password !== password2) {
        errorDiv.textContent = 'Passwords do not match.';
        errorDiv.classList.remove('d-none');
        return;
    }
    const formData = new FormData();
    formData.append('register_user', '1');
    formData.append('reg_username', username);
    formData.append('reg_password', password);
    try {
      const resp = await fetch('login.php', { method: 'POST', body: formData });
      const data = await resp.json();
      if (data.success) {
          successDiv.textContent = data.message;
          successDiv.classList.remove('d-none');
          errorDiv.classList.add('d-none');
          setTimeout(() => { location.reload(); }, 1200);
      } else {
          errorDiv.textContent = data.message;
          errorDiv.classList.remove('d-none');
      }
    } catch (err) {
      errorDiv.textContent = 'Request failed. Please try again.';
      errorDiv.classList.remove('d-none');
    }
  };
}
</script>
</body>
</html>
