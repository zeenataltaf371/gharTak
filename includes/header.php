<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GharTak — Trusted Local Services in Johar Town, Lahore</title>
    <!-- Pure Custom CSS (No Frameworks) -->
    <link rel="stylesheet" href="assets/style.css">
    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>

<header class="navbar">
    <div class="container nav-flex">
        <a href="index.php" class="brand serif">
            <span class="brand-icon">G</span>
            <span>Ghar<span class="accent">Tak</span></span>
        </a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="requests.php">Browse Requests</a>
            <a href="providers.php">Find Providers</a>
            <a href="about.php">About & Contact</a>
        </nav>

        <div style="display:flex; gap:10px; align-items:center;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="font-size:0.9rem; color:var(--text-muted);">Hi, <?= htmlspecialchars($_SESSION['full_name']) ?></span>
                <a href="dashboard.php" class="btn btn-dark">Dashboard</a>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Log in</a>
                <a href="register.php" class="btn btn-primary">+ Book a Service</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main>