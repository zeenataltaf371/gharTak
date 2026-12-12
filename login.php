<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-box">
            <h2 style="font-size:2rem; margin-bottom:6px;">Welcome Back</h2>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:24px;">Log in to your GharTak account</p>

            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form id="authForm" method="POST" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
                    <span id="emailError" class="error-msg"></span>
                </div>

                <div class="form-group" style="margin-bottom:8px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                    <span id="passError" class="error-msg"></span>
                </div>

                <!-- Chota sa Change Password Link -->
                <div style="text-align:right; margin-bottom:20px;">
                    <a href="change_password.php" style="font-size:0.84rem; color:var(--terracotta); font-weight:600;">Change Password?</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Log In</button>
            </form>

            <p style="text-align:center; margin-top:18px; font-size:0.9rem; color:var(--text-muted);">
                Don't have an account? <a href="register.php" style="color:var(--terracotta); font-weight:600;">Register now</a>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>