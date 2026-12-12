<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Guard: Login check (Manual Section 7.1)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$msg = '';

// DELETE Action (Customer apni open request delete kar sakta hai)
if ($role === 'customer' && isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM service_requests WHERE id = ? AND customer_id = ? AND status = 'open'");
    $stmt->execute([$del_id, $user_id]);
    $msg = "Service request deleted.";
}

// ADMIN Action: Verify Provider
if ($role === 'admin' && isset($_GET['verify_provider'])) {
    $prov_user_id = (int)$_GET['verify_provider'];
    $stmt = $pdo->prepare("UPDATE provider_profiles SET is_verified = 1 WHERE user_id = ?");
    $stmt->execute([$prov_user_id]);
    $msg = "Provider verified successfully.";
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:32px;">
            <div>
                <span class="badge" style="margin-bottom:8px;">Role: <?= ucfirst(htmlspecialchars($role)) ?></span>
                <h1 style="font-size:2.4rem;">Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
            </div>
            <?php if ($role === 'customer'): ?>
                <a href="post_request.php" class="btn btn-primary">+ Post New Request</a>
            <?php elseif ($role === 'provider'): ?>
                <a href="requests.php" class="btn btn-primary">Browse Open Jobs →</a>
            <?php endif; ?>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <?php if ($role === 'customer'): ?>
            <?php
            // Customer Summary & Requests
            $stmt = $pdo->prepare("
                SELECT sr.*, COUNT(o.id) AS offer_count 
                FROM service_requests sr 
                LEFT JOIN offers o ON sr.id = o.request_id 
                WHERE sr.customer_id = ? 
                GROUP BY sr.id 
                ORDER BY sr.created_at DESC
            ");
            $stmt->execute([$user_id]);
            $my_requests = $stmt->fetchAll();

            $open_count = count(array_filter($my_requests, fn($r) => $r['status'] === 'open'));
            $assigned_count = count(array_filter($my_requests, fn($r) => $r['status'] === 'assigned'));
            ?>

            <!-- Summary Cards (Manual Section 3.1) -->
            <div class="grid-3" style="margin-bottom:36px;">
                <div class="card">
                    <small style="color:var(--text-muted); font-weight:600;">Total Requests</small>
                    <h2 style="font-size:2.2rem; margin-top:4px;"><?= count($my_requests) ?></h2>
                </div>
                <div class="card">
                    <small style="color:var(--text-muted); font-weight:600;">Open for Offers</small>
                    <h2 style="font-size:2.2rem; color:var(--terracotta); margin-top:4px;"><?= $open_count ?></h2>
                </div>
                <div class="card">
                    <small style="color:var(--text-muted); font-weight:600;">Assigned Jobs</small>
                    <h2 style="font-size:2.2rem; color:#166534; margin-top:4px;"><?= $assigned_count ?></h2>
                </div>
            </div>

            <h2 style="font-size:1.6rem; margin-bottom:18px;">Your Service Requests</h2>
            <?php if (empty($my_requests)): ?>
                <div class="card">
                    <p style="color:var(--text-muted);">You haven't posted any service requests yet. Click "+ Post New Request" to get started.</p>
                </div>
            <?php else: ?>
                <div style="display:grid; gap:16px;">
                    <?php foreach ($my_requests as $req): ?>
                        <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                            <div>
                                <span style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--terracotta);">
                                    <?= htmlspecialchars($req['category']) ?> • <?= strtoupper(htmlspecialchars($req['status'])) ?>
                                </span>
                                <h3 style="font-size:1.25rem; margin:4px 0;"><?= htmlspecialchars($req['title']) ?></h3>
                                <p style="font-size:0.88rem; color:var(--text-muted);">
                                    Area: <?= htmlspecialchars($req['public_area']) ?> • Offers Received: <strong><?= $req['offer_count'] ?></strong>
                                </p>
                            </div>
                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <a href="request_details.php?id=<?= $req['id'] ?>" class="btn btn-primary">View Offers (<?= $req['offer_count'] ?>)</a>
                                <?php if ($req['status'] === 'open'): ?>
                                    <a href="post_request.php?edit_id=<?= $req['id'] ?>" class="btn btn-outline">Edit</a>
                                    <a href="dashboard.php?delete_id=<?= $req['id'] ?>" class="btn btn-outline" style="color:#B91C1C;" onclick="return confirm('Delete this request?');">Delete</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php elseif ($role === 'provider'): ?>
            <?php
            // Provider Submitted Offers
            $stmt = $pdo->prepare("
                SELECT o.*, sr.title, sr.category, sr.public_area, sr.private_address, sr.status AS req_status 
                FROM offers o 
                JOIN service_requests sr ON o.request_id = sr.id 
                WHERE o.provider_id = ? 
                ORDER BY o.created_at DESC
            ");
            $stmt->execute([$user_id]);
            $my_offers = $stmt->fetchAll();
            ?>

            <div class="grid-3" style="margin-bottom:36px;">
                <div class="card">
                    <small style="color:var(--text-muted); font-weight:600;">Offers Sent</small>
                    <h2 style="font-size:2.2rem; margin-top:4px;"><?= count($my_offers) ?></h2>
                </div>
                <div class="card">
                    <small style="color:var(--text-muted); font-weight:600;">Jobs Won</small>
                    <h2 style="font-size:2.2rem; color:#166534; margin-top:4px;">
                        <?= count(array_filter($my_offers, fn($o) => $o['status'] === 'accepted')) ?>
                    </h2>
                </div>
                <div class="card">
                    <small style="color:var(--text-muted); font-weight:600;">Pending Replies</small>
                    <h2 style="font-size:2.2rem; color:var(--terracotta); margin-top:4px;">
                        <?= count(array_filter($my_offers, fn($o) => $o['status'] === 'pending')) ?>
                    </h2>
                </div>
            </div>

            <h2 style="font-size:1.6rem; margin-bottom:18px;">Your Submitted Offers</h2>
            <?php if (empty($my_offers)): ?>
                <div class="card">
                    <p style="color:var(--text-muted);">No offers sent yet. Go to "Browse Open Jobs" to send your first quote.</p>
                </div>
            <?php else: ?>
                <div style="display:grid; gap:16px;">
                    <?php foreach ($my_offers as $off): ?>
                        <div class="card">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                                <div>
                                    <span style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--terracotta);">
                                        <?= htmlspecialchars($off['category']) ?> • Offer Status: <?= strtoupper(htmlspecialchars($off['status'])) ?>
                                    </span>
                                    <h3 style="font-size:1.2rem; margin:4px 0;"><?= htmlspecialchars($off['title']) ?></h3>
                                    <p style="font-size:0.9rem; color:var(--text-muted);">
                                        Your Quote: <strong>Rs. <?= number_format($off['offered_price']) ?></strong> • ETA: <?= htmlspecialchars($off['estimated_time']) ?>
                                    </p>
                                </div>
                                <a href="request_details.php?id=<?= $off['request_id'] ?>" class="btn btn-outline">Open Job</a>
                            </div>

                            <!-- Address Privacy Control (Core Business Rule) -->
                            <?php if ($off['status'] === 'accepted'): ?>
                                <div class="alert-success" style="margin-top:14px; margin-bottom:0;">
                                    🔓 <strong>Offer Accepted! Customer Address Unlocked:</strong> <?= htmlspecialchars($off['private_address']) ?>
                                </div>
                            <?php else: ?>
                                <div class="privacy-box" style="margin-top:14px;">
                                    🔒 Exact house address stays hidden until the customer accepts your offer (Area: <?= htmlspecialchars($off['public_area']) ?>).
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php elseif ($role === 'admin'): ?>
            <?php
            // Admin: Manage Users & Verify Providers (Manual Section 6.4)
            $providers = $pdo->query("
                SELECT u.id, u.full_name, u.email, u.phone, p.category, p.cnic_number, p.is_verified 
                FROM users u 
                JOIN provider_profiles p ON u.id = p.user_id 
                ORDER BY p.is_verified ASC, u.id DESC
            ")->fetchAll();
            ?>
            <h2 style="font-size:1.6rem; margin-bottom:18px;">Provider Verification Panel</h2>
            <div style="display:grid; gap:14px;">
                <?php foreach ($providers as $p): ?>
                    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                        <div>
                            <strong><?= htmlspecialchars($p['full_name']) ?></strong> (<?= htmlspecialchars($p['category']) ?>)
                            <div style="font-size:0.85rem; color:var(--text-muted);">
                                Email: <?= htmlspecialchars($p['email']) ?> • Phone: <?= htmlspecialchars($p['phone']) ?> • CNIC: <?= htmlspecialchars($p['cnic_number']) ?>
                            </div>
                        </div>
                        <div>
                            <?php if ($p['is_verified']): ?>
                                <span style="background:#DCFCE7; color:#166534; padding:6px 14px; border-radius:20px; font-size:0.82rem; font-weight:700;">✓ Verified</span>
                            <?php else: ?>
                                <a href="dashboard.php?verify_provider=<?= $p['id'] ?>" class="btn btn-primary">Approve & Verify</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>