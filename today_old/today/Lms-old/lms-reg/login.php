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
    <meta charset="UTF-8">
    <title>Login - LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(120deg, #e0eafc, #cfdef3); min-height: 100vh; }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 40px 30px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 0 40px rgba(0,0,0,0.10);
        }
        .login-title { text-align: center; color: #0d6efd; margin-bottom: 30px; }
    </style>
</head>

<body>
<div class="container" style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:#fbeee6;">
    <div class="card" style="display:flex;width:900px;background:#fff;border-radius:20px;box-shadow:0 8px 32px 0 rgba(31,38,135,0.15);overflow:hidden;">
        <div class="left" style="flex:1.2;background:linear-gradient(135deg,#fbeee6 60%,#f7d9c4 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 30px;">
            <img src="asserts/Skills University.png" alt="Illustration" style="width:220px;margin-bottom:30px;">
            <h2 style="color:#7c3aed;font-size:1.5rem;font-weight:600;margin-bottom:10px;text-align:center;">Turn your ideas into reality.</h2>
            <p style="color:#7c3aed;font-size:1rem;text-align:center;">Start for free and get attractive offers from the community</p>
        </div>
        <div class="right" style="flex:1;background:#fff;display:flex;flex-direction:column;justify-content:center;padding:40px 40px 40px 40px;">
            <img src="asserts/Skills University.png" alt="Logo" style="width:40px;margin-bottom:20px;">
            <div style="font-size:1.3rem;font-weight:600;margin-bottom:8px;color:#22223b;">Login to your Account</div>
            <div style="color:#6c6a7c;font-size:0.95rem;margin-bottom:24px;">See what's going in with your business</div>
            <button class="google-btn" type="button" style="display:flex;align-items:center;justify-content:center;background:#f3f3f3;border:none;border-radius:6px;padding:10px 0;font-size:1rem;font-weight:500;color:#444;cursor:pointer;margin-bottom:18px;transition:background 0.2s;width:100%;"><img src="https://upload.wikimedia.org/wikipedia/commons/4/4a/Logo_2013_Google.png" alt="Google icon" style="width:20px;margin-right:10px;">Continue with Google</button>
            <div style="text-align:center;color:#bbb;margin:18px 0 18px 0;font-size:0.95rem;">or login with email</div>
            <?php if ($error): ?>
                <div class="alert alert-danger" style="padding:8px 12px;font-size:0.97rem;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group" style="margin-bottom:18px;">
                    <label for="username" style="display:block;margin-bottom:6px;color:#6c6a7c;font-size:0.97rem;">Username</label>
                    <input type="text" id="username" name="username" required autofocus style="width:100%;padding:10px 12px;border:1px solid #e0e0e0;border-radius:6px;font-size:1rem;background:#faf9f6;margin-bottom:2px;transition:border 0.2s;">
                </div>
                <div class="form-group" style="margin-bottom:18px;">
                    <label for="password" style="display:block;margin-bottom:6px;color:#6c6a7c;font-size:0.97rem;">Password</label>
                    <input type="password" id="password" name="password" required style="width:100%;padding:10px 12px;border:1px solid #e0e0e0;border-radius:6px;font-size:1rem;background:#faf9f6;margin-bottom:2px;transition:border 0.2s;">
                </div>
                <a href="#" style="display:block;text-align:right;font-size:0.93rem;color:#7c3aed;text-decoration:none;margin-bottom:18px;">Forgot Password?</a>
                <button type="submit" style="width:100%;background:#7c3aed;color:#fff;border:none;border-radius:6px;padding:12px 0;font-size:1.08rem;font-weight:600;cursor:pointer;margin-bottom:16px;transition:background 0.2s;">Login</button>
            </form>
            <div style="text-align:center;font-size:0.97rem;color:#6c6a7c;">
                Not Registered Yet? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" style="color:#7c3aed;text-decoration:none;font-weight:500;">Create an account</a>
            </div>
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
document.getElementById('registerForm').onsubmit = async function(e) {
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
    // AJAX registration
    const formData = new FormData();
    formData.append('register_user', '1');
    formData.append('reg_username', username);
    formData.append('reg_password', password);
    const resp = await fetch('login.php', { method: 'POST', body: formData });
    const data = await resp.json();
    if (data.success) {
        successDiv.textContent = data.message;
        successDiv.classList.remove('d-none');
        errorDiv.classList.add('d-none');
        setTimeout(() => { location.reload(); }, 1500);
    } else {
        errorDiv.textContent = data.message;
        errorDiv.classList.remove('d-none');
    }
};
</script>
</body>
</html>
