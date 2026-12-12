<?php
require_once 'config/db.php';
include 'includes/header.php';

$cat_filter = trim($_GET['category'] ?? '');
$sql = "SELECT u.full_name, u.area, p.category, p.experience_years, p.is_verified, p.bio 
        FROM users u 
        JOIN provider_profiles p ON u.id = p.user_id 
        WHERE u.role = 'provider'";
$params = [];

if ($cat_filter !== '') {
    $sql .= " AND p.category = ?";
    $params[] = $cat_filter;
}
$sql .= " ORDER BY p.is_verified DESC, p.experience_years DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$providers = $stmt->fetchAll();
?>

<section class="section">
    <div class="container">
        <span class="badge">Johar Town Directory</span>
        <h1 style="font-size:2.4rem; margin-bottom:8px;">Local Service Providers</h1>
        <p style="color:var(--text-muted); margin-bottom:24px;">Browse registered karigars and technicians serving Johar Town households.</p>

        <form method="GET" action="providers.php" style="display:flex; gap:12px; margin-bottom:28px; flex-wrap:wrap;">
            <select name="category" class="form-control" style="max-width:260px;">
                <option value="">All Specialties</option>
                <?php foreach (['Plumber', 'Electrician', 'Carpenter', 'AC Technician', 'Painter'] as $c): ?>
                    <option value="<?= $c ?>" <?= $cat_filter === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="providers.php" class="btn btn-outline">Show All</a>
        </form>

        <?php if (empty($providers)): ?>
            <div class="card">
                <p style="color:var(--text-muted);">No providers found in this category yet.</p>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($providers as $p): ?>
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <span style="font-size:0.8rem; font-weight:700; color:var(--terracotta); text-transform:uppercase;"><?= htmlspecialchars($p['category']) ?></span>
                            <?php if ($p['is_verified']): ?>
                                <span style="background:#DCFCE7; color:#166534; padding:3px 10px; border-radius:12px; font-size:0.75rem; font-weight:700;">✓ CNIC Verified</span>
                            <?php else: ?>
                                <span style="background:var(--bg-cream); color:var(--text-muted); padding:3px 10px; border-radius:12px; font-size:0.75rem;">Pending Review</span>
                            <?php endif; ?>
                        </div>
                        <h3 style="font-size:1.3rem;"><?= htmlspecialchars($p['full_name']) ?></h3>
                        <p style="font-size:0.88rem; color:var(--text-muted); margin:6px 0 14px;">
                            📍 <?= htmlspecialchars($p['area']) ?> • <strong><?= (int)$p['experience_years'] ?>+ Years Experience</strong>
                        </p>
                        <a href="post_request.php" class="btn btn-outline" style="width:100%;">Request a Quote</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>