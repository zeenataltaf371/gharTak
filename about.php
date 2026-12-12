<?php
include 'includes/header.php';
$sent = ($_SERVER['REQUEST_METHOD'] === 'POST');
?>

<section class="section">
    <div class="container grid-2" style="align-items:start;">
        <div>
            <span class="badge">About GharTak</span>
            <h1 style="font-size:2.5rem; margin-bottom:16px;">Built for Johar Town Households.</h1>
            <p style="color:var(--text-muted); margin-bottom:16px;">
                GharTak connects residents in Johar Town, Lahore with verified plumbers, electricians, carpenters, and AC technicians through a transparent bidding system.
            </p>
            <div class="card" style="margin-top:20px;">
                <h3 style="margin-bottom:8px;">How Address Privacy Works</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">
                    When you post a request, providers only see your general block (e.g. Block G1). Your exact house number and phone number stay hidden until you review their offers and click Accept.
                </p>
            </div>
        </div>

        <div class="card">
            <h2 style="font-size:1.8rem; margin-bottom:10px;">Contact Support</h2>
            <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:20px;">Need help with a booking or provider verification?</p>

            <?php if ($sent): ?>
                <div class="alert-success">Thank you! Your message has been received by the GharTak Johar Town team.</div>
            <?php endif; ?>

            <form method="POST" action="about.php">
                <div class="form-group">
                    <label for="cname">Your Name</label>
                    <input type="text" id="cname" name="cname" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="cemail">Email Address</label>
                    <input type="email" id="cemail" name="cemail" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="cmsg">Message</label>
                    <textarea id="cmsg" name="cmsg" rows="4" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>