<?php
require_once 'config/db.php';
include 'includes/header.php';

$error = '';
$success = '';
$default_role = (isset($_GET['role']) && $_GET['role'] === 'provider') ? 'provider' : 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = ($_POST['role'] === 'provider') ? 'provider' : 'customer';
    $area = trim($_POST['area'] ?? 'Johar Town, Lahore');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Provider-specific fields
    $category = $_POST['category'] ?? 'Electrician';
    $experience_years = (int)($_POST['experience_years'] ?? 1);
    $cnic_number = trim($_POST['cnic_number'] ?? '');

    // Server-side validation (Manual Section 7.1)
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = "All required fields must be filled.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif ($role === 'provider' && empty($cnic_number)) {
        $error = "CNIC number is required for service providers.";
    } else {
        // Check duplicate email using Prepared Statement
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            // Hash password (Manual Section 6.4)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role, area) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$full_name, $email, $phone, $hashed_password, $role, $area]);
                $user_id = $pdo->lastInsertId();

                if ($role === 'provider') {
                    $stmtProf = $pdo->prepare("INSERT INTO provider_profiles (user_id, category, experience_years, cnic_number) VALUES (?, ?, ?, ?)");
                    $stmtProf->execute([$user_id, $category, $experience_years, $cnic_number]);
                }

                $pdo->commit();
                $success = "Account created successfully! You can now log in.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<section class="section">
    <div class="container">
        <div class="form-box">
            <h2 style="font-size:2rem; margin-bottom:6px;">Create an Account</h2>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:24px;">Join GharTak in Johar Town, Lahore</p>

            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert-success"><?= htmlspecialchars($success) ?> <a href="login.php" style="text-decoration:underline; font-weight:700;">Login here</a></div>
            <?php endif; ?>

            <form id="authForm" method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="role">Register As</label>
                    <select id="role" name="role" class="form-control">
                        <option value="customer" <?= $default_role === 'customer' ? 'selected' : '' ?>>Household Customer</option>
                        <option value="provider" <?= $default_role === 'provider' ? 'selected' : '' ?>>Service Provider (Karigar)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" placeholder="e.g. Ayesha Khan" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
                    <span id="emailError" class="error-msg"></span>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="0300-1234567" required>
                </div>

                <div class="form-group">
                    <label for="area">Block / Area in Johar Town</label>
                    <input type="text" id="area" name="area" class="form-control" value="Johar Town, Lahore" required>
                </div>

                <!-- Provider Extra Fields (Shown via JS when role = provider) -->
                <div id="providerFields" style="display: <?= $default_role === 'provider' ? 'block' : 'none' ?>; padding:16px; background:var(--bg-cream); border-radius:12px; margin-bottom:18px;">
                    <div class="form-group">
                        <label for="category">Skill Category</label>
                        <select id="category" name="category" class="form-control">
                            <option value="Plumber">Plumber</option>
                            <option value="Electrician">Electrician</option>
                            <option value="Carpenter">Carpenter</option>
                            <option value="AC Technician">AC Technician</option>
                            <option value="Painter">Painter</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="experience_years">Years of Experience</label>
                        <input type="number" id="experience_years" name="experience_years" class="form-control" value="2" min="0" max="50">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="cnic_number">CNIC Number (For Verification)</label>
                        <input type="text" id="cnic_number" name="cnic_number" class="form-control" placeholder="35202-1234567-1">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                    <span id="passError" class="error-msg"></span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                    <span id="confirmError" class="error-msg"></span>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Create Account</button>
            </form>

            <p style="text-align:center; margin-top:18px; font-size:0.9rem; color:var(--text-muted);">
                Already have an account? <a href="login.php" style="color:var(--terracotta); font-weight:600;">Log in</a>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>