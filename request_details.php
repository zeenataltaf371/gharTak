<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$req_id = (int)($_GET['id'] ?? 0);
if ($req_id <= 0) {
    header("Location: requests.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? 'guest';
$error = '';
$success = '';

// Fetch Request Details
$stmt = $pdo->prepare("SELECT sr.*, u.full_name AS customer_name, u.phone AS customer_phone FROM service_requests sr JOIN users u ON sr.customer_id = u.id WHERE sr.id = ?");
$stmt->execute([$req_id]);
$request = $stmt->fetch();

if (!$request) {
    header("Location: requests.php");
    exit;
}

// 1. PROVIDER SUBMITS AN OFFER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_offer']) && $role === 'provider') {
    $offered_price = (int)($_POST['offered_price'] ?? 0);
    $estimated_time = trim($_POST['estimated_time'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($offered_price <= 0 || empty($estimated_time)) {
        $error = "Please enter a valid price and estimated arrival time.";
    } elseif ($request['status'] !== 'open') {
        $error = "This request is no longer accepting offers.";
    } else {
        // Check if provider already sent an offer for this request
        $chk = $pdo->prepare("SELECT id FROM offers WHERE request_id = ? AND provider_id = ?");
        $chk->execute([$req_id, $user_id]);
        if ($chk->fetch()) {
            $error = "You have already submitted an offer for this job.";
        } else {
            $ins = $pdo->prepare("INSERT INTO offers (request_id, provider_id, offered_price, estimated_time, message) VALUES (?, ?, ?, ?, ?)");
            $ins->execute([$req_id, $user_id, $offered_price, $estimated_time, $message]);
            $success = "Your offer has been sent to the customer!";
        }
    }
}

// 2. CUSTOMER ACCEPTS AN OFFER (Transaction: Accept 1, Reject others, Assign Job)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept_offer_id']) && $role === 'customer' && $request['customer_id'] == $user_id) {
    $offer_id = (int)$_POST['accept_offer_id'];

    $pdo->beginTransaction();
    try {
        // Accept selected offer
        $pdo->prepare("UPDATE offers SET status = 'accepted' WHERE id = ? AND request_id = ?")->execute([$offer_id, $req_id]);
        // Reject remaining offers
        $pdo->prepare("UPDATE offers SET status = 'rejected' WHERE request_id = ? AND id != ?")->execute([$req_id, $offer_id]);
        // Mark request as assigned
        $pdo->prepare("UPDATE service_requests SET status = 'assigned' WHERE id = ?")->execute([$req_id]);

        $pdo->commit();
        $success = "Offer accepted! Your address has now been shared with the selected provider.";
        // Refresh request status
        $request['status'] = 'assigned';
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Could not accept offer. Please try again.";
    }
}

// Fetch All Offers for this Request
$offStmt = $pdo->prepare("
    SELECT o.*, u.full_name AS provider_name, u.phone AS provider_phone, p.category, p.experience_years, p.is_verified 
    FROM offers o 
    JOIN users u ON o.provider_id = u.id 
    LEFT JOIN provider_profiles p ON u.id = p.user_id 
    WHERE o.request_id = ? 
    ORDER BY o.created_at ASC
");
$offStmt->execute([$req_id]);
$offers = $offStmt->fetchAll();

// Check if current logged-in provider is the accepted winner
$is_winner = false;
foreach ($offers as $o) {
    if ($o['provider_id'] == $user_id && $o['status'] === 'accepted') {
        $is_winner = true;
    }
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <a href="requests.php" style="color:var(--terracotta); font-weight:600; font-size:0.9rem;">← Back to All Requests</a>

        <?php if ($error): ?>
            <div class="alert-error" style="margin-top:16px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert-success" style="margin-top:16px;"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="grid-2" style="margin-top:20px; align-items:start;">
            <!-- Left: Request Details -->
            <div class="card">
                <span class="badge"><?= htmlspecialchars($request['category']) ?> • <?= strtoupper(htmlspecialchars($request['status'])) ?></span>
                <h1 style="font-size:2rem; margin-bottom:12px;"><?= htmlspecialchars($request['title']) ?></h1>
                <p style="color:var(--text-muted); margin-bottom:20px;"><?= nl2br(htmlspecialchars($request['description'])) ?></p>

                <div style="border-top:1px solid var(--border-sand); padding-top:16px; font-size:0.92rem; line-height:2;">
                    <div><strong>Posted By:</strong> <?= htmlspecialchars($request['customer_name']) ?></div>
                    <div><strong>Public Area:</strong> <?= htmlspecialchars($request['public_area']) ?></div>
                    <div><strong>Estimated Budget:</strong> <?= $request['budget_estimate'] ? 'Rs. ' . number_format($request['budget_estimate']) : 'Open for quotes' ?></div>
                </div>

                <!-- Address Privacy Check -->
                <div style="margin-top:18px;">
                    <?php if (($role === 'customer' && $request['customer_id'] == $user_id) || $is_winner || $role === 'admin'): ?>
                        <div class="alert-success" style="margin-bottom:0;">
                            🔓 <strong>Exact Address:</strong> <?= htmlspecialchars($request['private_address']) ?><br>
                            📞 <strong>Contact Phone:</strong> <?= htmlspecialchars($request['customer_phone']) ?>
                        </div>
                    <?php else: ?>
                        <div class="privacy-box">
                            🔒 <strong>Address Privacy Active:</strong> Exact house and street address will be revealed automatically only if the customer accepts your offer.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Submit Offer (Provider) OR Compare Offers (Customer) -->
            <div>
                <?php if ($role === 'provider' && $request['status'] === 'open'): ?>
                    <div class="card" style="margin-bottom:24px;">
                        <h3 style="font-size:1.4rem; margin-bottom:14px;">Send Your Offer</h3>
                        <form method="POST" action="request_details.php?id=<?= $req_id ?>">
                            <input type="hidden" name="submit_offer" value="1">
                            <div class="form-group">
                                <label for="offered_price">Your Quoted Price (PKR)</label>
                                <input type="number" id="offered_price" name="offered_price" class="form-control" placeholder="e.g. 1200" required>
                            </div>
                            <div class="form-group">
                                <label for="estimated_time">Arrival / Completion Time</label>
                                <input type="text" id="estimated_time" name="estimated_time" class="form-control" placeholder="e.g. Within 40 mins" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Short Note to Customer</label>
                                <textarea id="message" name="message" rows="3" class="form-control" placeholder="Describe what is included in your price..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Submit Offer</button>
                        </form>
                    </div>
                <?php elseif ($role === 'guest'): ?>
                    <div class="card" style="margin-bottom:24px;">
                        <p style="margin-bottom:12px;">Are you a local technician? Log in as a Provider to send a quote.</p>
                        <a href="login.php" class="btn btn-primary">Log In to Send Offer</a>
                    </div>
                <?php endif; ?>

                <h3 style="font-size:1.5rem; margin-bottom:14px;">Offers Received (<?= count($offers) ?>)</h3>
                <?php if (empty($offers)): ?>
                    <div class="card">
                        <p style="color:var(--text-muted);">No offers submitted yet.</p>
                    </div>
                <?php else: ?>
                    <div style="display:grid; gap:14px;">
                        <?php foreach ($offers as $off): ?>
                            <div class="card" style="<?= $off['status'] === 'accepted' ? 'border:2px solid #166534;' : '' ?>">
                                <div style="display:flex; justify-content:space-between; align-items:start;">
                                    <div>
                                        <strong><?= htmlspecialchars($off['provider_name']) ?></strong>
                                        <?php if ($off['is_verified']): ?>
                                            <span style="background:#DCFCE7; color:#166534; padding:2px 8px; border-radius:12px; font-size:0.75rem; font-weight:700;">✓ Verified</span>
                                        <?php endif; ?>
                                        <div style="font-size:0.82rem; color:var(--text-muted);">
                                            <?= htmlspecialchars($off['category'] ?? 'Technician') ?> • <?= (int)($off['experience_years'] ?? 1) ?> yrs exp • ETA: <?= htmlspecialchars($off['estimated_time']) ?>
                                        </div>
                                    </div>
                                    <strong style="font-size:1.2rem; color:var(--terracotta);">Rs. <?= number_format($off['offered_price']) ?></strong>
                                </div>

                                <?php if (!empty($off['message'])): ?>
                                    <p style="font-size:0.88rem; color:var(--text-muted); margin-top:10px; background:var(--bg-ivory); padding:10px; border-radius:8px;">
                                        "<?= htmlspecialchars($off['message']) ?>"
                                    </p>
                                <?php endif; ?>

                                <div style="margin-top:12px; display:flex; justify-content:space-between; align-items:center;">
                                    <span style="font-size:0.8rem; font-weight:700; text-transform:uppercase; color:<?= $off['status'] === 'accepted' ? '#166534' : 'var(--text-muted)' ?>;">
                                        Status: <?= htmlspecialchars($off['status']) ?>
                                    </span>

                                    <?php if ($role === 'customer' && $request['customer_id'] == $user_id && $request['status'] === 'open'): ?>
                                        <form method="POST" action="request_details.php?id=<?= $req_id ?>">
                                            <input type="hidden" name="accept_offer_id" value="<?= $off['id'] ?>">
                                            <button type="submit" class="btn btn-primary" onclick="return confirm('Accept this offer and share your address?');">Accept Offer</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>