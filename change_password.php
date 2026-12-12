<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($email) || empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters long.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {
        // Check email and verify old password
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password'])) {
            $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $upd->execute([$new_hashed, $user['id']]);
            $success = "Password updated successfully! You can now log in with your new password.";
        } else {
            $error = "Email or old password is incorrect.";
        }
    }
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-box">
            <h2 style="font-size:2rem; margin-bottom:6px;">Change Password</h2>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:24px;">Enter your email and old password to set a new one</p>

            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert-success">
                    <?= htmlspecialchars($success) ?>
                    <a href="login.php" style="text-decoration:underline; font-weight:700;">Back to Login</a>
                </div>
            <?php endif; ?>

            <form method="POST" action="change_password.php">
                <div class="form-group">
                    <label for="email">Account Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>

                <div class="form-group">
                    <label for="current_password">Old Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Enter your current password" required>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password (min 6 characters)</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
                </div>

                <div style="display:flex; gap:12px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">Update Password</button>
                    <a href="login.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>