<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Role Guard: Sirf logged-in customer hi request post/edit kar sakta hai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$edit_mode = false;
$req = [
    'id' => '',
    'category' => 'Electrician',
    'title' => '',
    'description' => '',
    'public_area' => 'Block G1, Johar Town',
    'private_address' => '',
    'budget_estimate' => ''
];

// Check if editing an existing request
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM service_requests WHERE id = ? AND customer_id = ? AND status = 'open'");
    $stmt->execute([$edit_id, $user_id]);
    $existing = $stmt->fetch();
    if ($existing) {
        $edit_mode = true;
        $req = $existing;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $public_area = trim($_POST['public_area'] ?? '');
    $private_address = trim($_POST['private_address'] ?? '');
    $budget_estimate = !empty($_POST['budget_estimate']) ? (int)$_POST['budget_estimate'] : null;
    $post_edit_id = (int)($_POST['edit_id'] ?? 0);

    if (empty($title) || empty($description) || empty($public_area) || empty($private_address)) {
        $error = "Please fill in all required fields including your private address.";
    } else {
        if ($post_edit_id > 0) {
            // UPDATE existing request
            $stmt = $pdo->prepare("
                UPDATE service_requests 
                SET category = ?, title = ?, description = ?, public_area = ?, private_address = ?, budget_estimate = ? 
                WHERE id = ? AND customer_id = ? AND status = 'open'
            ");
            $stmt->execute([$category, $title, $description, $public_area, $private_address, $budget_estimate, $post_edit_id, $user_id]);
        } else {
            // CREATE new request
            $stmt = $pdo->prepare("
                INSERT INTO service_requests (customer_id, category, title, description, public_area, private_address, budget_estimate) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $category, $title, $description, $public_area, $private_address, $budget_estimate]);
        }
        header("Location: dashboard.php");
        exit;
    }
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-box" style="max-width:600px;">
            <h2 style="font-size:2rem; margin-bottom:6px;"><?= $edit_mode ? 'Edit Service Request' : 'Post a Service Request' ?></h2>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:24px;">
                Describe what you need fixed. Local providers will send you offers.
            </p>

            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="post_request.php">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="edit_id" value="<?= (int)$req['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="category">Service Category</label>
                    <select id="category" name="category" class="form-control">
                        <?php
                        $cats = ['Plumber', 'Electrician', 'Carpenter', 'AC Technician', 'Painter'];
                        foreach ($cats as $c):
                        ?>
                            <option value="<?= $c ?>" <?= $req['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Problem Title</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Kitchen sink pipe leaking" value="<?= htmlspecialchars($req['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Detailed Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control" placeholder="Explain the issue, preferred time, etc." required><?= htmlspecialchars($req['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="public_area">Public Block / Landmark (Visible to all providers)</label>
                    <input type="text" id="public_area" name="public_area" class="form-control" value="<?= htmlspecialchars($req['public_area']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="private_address">Exact House & Street Address (🔒 Hidden until you accept an offer)</label>
                    <input type="text" id="private_address" name="private_address" class="form-control" placeholder="e.g. House 42-B, Street 5, Block G1" value="<?= htmlspecialchars($req['private_address']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="budget_estimate">Estimated Budget in PKR (Optional)</label>
                    <input type="number" id="budget_estimate" name="budget_estimate" class="form-control" placeholder="e.g. 1500" value="<?= htmlspecialchars((string)$req['budget_estimate']) ?>">
                </div>

                <div style="display:flex; gap:12px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;"><?= $edit_mode ? 'Save Changes' : 'Publish Request' ?></button>
                    <a href="dashboard.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>