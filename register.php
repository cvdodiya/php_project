<?php
// register.php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireGuest();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'All fields are required.';
    } elseif (strlen($name) < 2) {
        $error = 'Name must be at least 2 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $ins    = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
            $ins->execute([':name' => $name, ':email' => $email, ':password' => $hashed]);

            setFlash('success', 'Account created! Please log in.');
            header('Location: login.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — PHP CRUD Demo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary: #2563eb; --primary-dark: #1d4ed8; }
        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #1e40af 100%);
            min-height: 100vh; display: flex; align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-card { background: #fff; border-radius: 20px; box-shadow: 0 25px 60px rgba(0,0,0,0.3); overflow: hidden; }
        .auth-header {
            background: linear-gradient(135deg, #059669, #047857);
            padding: 2.5rem 2rem; text-align: center; color: white;
        }
        .auth-header .icon-wrap {
            width: 70px; height: 70px; background: rgba(255,255,255,0.2);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 2rem;
        }
        .auth-body { padding: 2rem; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(37,99,235,0.25); }
        .btn-success { padding: 0.75rem; font-weight: 600; letter-spacing: 0.5px; transition: all 0.3s; }
        .btn-success:hover { transform: translateY(-1px); }
        .input-group-text { background: #f8f9fa; border-right: none; }
        .form-control { border-left: none; }
        .strength-bar { height: 4px; border-radius: 2px; transition: all 0.3s; margin-top: 6px; }
        .divider { position: relative; text-align: center; margin: 1.5rem 0; }
        .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e2e8f0; }
        .divider span { position: relative; background: white; padding: 0 1rem; color: #94a3b8; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="icon-wrap"><i class="fas fa-user-plus"></i></div>
                    <h4 class="mb-1 fw-bold">Create Account</h4>
                    <p class="mb-0 opacity-75 small">Join us today — it's free!</p>
                </div>
                <div class="auth-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2">
                            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="name" class="form-control"
                                       placeholder="John Doe"
                                       value="<?= sanitize($_POST['name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control"
                                       placeholder="you@example.com"
                                       value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="passwordField"
                                       class="form-control" placeholder="Min. 6 characters"
                                       oninput="checkStrength(this.value)" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePass('passwordField','eye1')">
                                    <i class="fas fa-eye" id="eye1"></i>
                                </button>
                            </div>
                            <div class="strength-bar bg-secondary w-0" id="strengthBar"></div>
                            <small id="strengthText" class="text-muted"></small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="confirm_password" id="confirmField"
                                       class="form-control" placeholder="Repeat password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePass('confirmField','eye2')">
                                    <i class="fas fa-eye" id="eye2"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 rounded-pill">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>
                    <div class="divider"><span>Already have an account?</span></div>
                    <a href="login.php" class="btn btn-outline-primary w-100 rounded-pill">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(fieldId, iconId) {
    const f = document.getElementById(fieldId);
    const i = document.getElementById(iconId);
    f.type = f.type === 'password' ? 'text' : 'password';
    i.classList.toggle('fa-eye');
    i.classList.toggle('fa-eye-slash');
}
function checkStrength(val) {
    const bar  = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    let score  = 0;
    if (val.length >= 6) score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        {w:'0%',  cls:'bg-secondary', t:''},
        {w:'20%', cls:'bg-danger',    t:'Very Weak'},
        {w:'40%', cls:'bg-warning',   t:'Weak'},
        {w:'60%', cls:'bg-info',      t:'Fair'},
        {w:'80%', cls:'bg-primary',   t:'Strong'},
        {w:'100%',cls:'bg-success',   t:'Very Strong'},
    ];
    const lvl = levels[Math.min(score, 5)];
    bar.style.width = lvl.w;
    bar.className   = 'strength-bar ' + lvl.cls;
    text.textContent = lvl.t;
}
</script>
</body>
</html>
