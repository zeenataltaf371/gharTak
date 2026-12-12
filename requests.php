<?php
require_once 'config/db.php';
include 'includes/header.php';

// Server-side Search & Filter (Manual Section 6.4)
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT sr.*, u.full_name AS customer_name, COUNT(o.id) AS offer_count 
        FROM service_requests sr 
        JOIN users u ON sr.customer_id = u.id 
        LEFT JOIN offers o ON sr.id = o.request_id 
        WHERE sr.status = 'open'";
$params = [];

if ($search !== '') {
    $sql .= " AND (sr.title LIKE ? OR sr.description LIKE ? OR sr.public_area LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($category !== '') {
    $sql .= " AND sr.category = ?";
    $params[] = $category;
}

$sql .= " GROUP BY sr.id ORDER BY sr.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();
?>

<section class="section">
    <div class="container">
        <div style="margin-bottom:28px;">
            <span class="badge">Open Jobs in Johar Town</span>
            <h1 style="font-size:2.4rem;">Browse Service Requests</h1>
            <p style="color:var(--text-muted);">Filter by category or search by block/issue to send your offer.</p>
        </div>

        <!-- Search & Filter Form (Server-side + Live JS filter) -->
        <form method="GET" action="requests.php" class="card" style="margin-bottom:28px; display:flex; gap:14px; flex-wrap:wrap; align-items:end;">
            <div style="flex:2; min-width:220px;">
                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:6px;">Search Keyword or Block</label>
                <input type="text" id="liveSearchInput" name="search" class="form-control" placeholder="e.g. UPS, leak, Block G1..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div style="flex:1; min-width:180px;">
                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:6px;">Category</label>
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach (['Plumber', 'Electrician', 'Carpenter', 'AC Technician', 'Painter'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="requests.php" class="btn btn-outline">Reset</a>
            </div>
        </form>

        <!-- Results List -->
        <?php if (empty($requests)): ?>
            <div class="card">
                <p style="color:var(--text-muted);">No open service requests match your filter right now.</p>
            </div>
        <?php else: ?>
            <div id="requestsList" style="display:grid; gap:18px;">
                <?php foreach ($requests as $req): ?>
                    <article class="card request-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                        <div style="max-width:720px;">
                            <span style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--terracotta);">
                                <?= htmlspecialchars($req['category']) ?> • 📍 <?= htmlspecialchars($req['public_area']) ?>
                            </span>
                            <h3 style="font-size:1.3rem; margin:6px 0;"><?= htmlspecialchars($req['title']) ?></h3>
                            <p style="font-size:0.92rem; color:var(--text-muted); margin-bottom:8px;">
                                <?= htmlspecialchars($req['description']) ?>
                            </p>
                            <small style="color:var(--text-muted);">
                                Posted by <?= htmlspecialchars($req['customer_name']) ?> • 
                                Est. Budget: <strong><?= $req['budget_estimate'] ? 'Rs. ' . number_format($req['budget_estimate']) : 'Open to quotes' ?></strong> • 
                                Offers: <strong><?= $req['offer_count'] ?></strong>
                            </small>
                        </div>
                        <div>
                            <a href="request_details.php?id=<?= $req['id'] ?>" class="btn btn-primary">View Details & Offers →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>