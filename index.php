<?php
require_once 'config/db.php';
include 'includes/header.php';
?>

<!-- 1. HERO SECTION -->
<section class="section">
    <div class="container grid-2">
        <div>
            <span class="badge">📍 Exclusively serving Johar Town, Lahore</span>
            <h1 class="hero-title">Your home deserves the right help, <span>right to your doorstep.</span></h1>
            <p class="lead-text">
                Post your home repair request in seconds, receive competitive offers from verified neighborhood professionals, and keep your address private until you choose who to hire.
            </p>
            <div style="display:flex; gap:14px; flex-wrap:wrap; margin-bottom:24px;">
                <a href="register.php" class="btn btn-primary">+ Book a Service</a>
                <a href="register.php?role=provider" class="btn btn-outline">Become a Provider</a>
            </div>
            <div style="display:flex; gap:20px; font-size:0.9rem; color:var(--text-muted); flex-wrap:wrap;">
                <span>✓ CNIC Verified Providers</span>
                <span>✓ Compare Multiple Offers</span>
                <span>✓ Address Privacy Lock</span>
            </div>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--bg-cream); padding-bottom:14px; margin-bottom:16px;">
                <div>
                    <small style="color:var(--terracotta); font-weight:700; text-transform:uppercase;">Live Job Example</small>
                    <h3 style="font-size:1.2rem;">UPS & Inverter Wiring Fix</h3>
                </div>
                <span style="background:#DCFCE7; color:#166534; padding:4px 12px; border-radius:20px; font-size:0.8rem; font-weight:600;">3 Offers</span>
            </div>

            <div class="offer-row">
                <div>
                    <strong>Ustad Tariq (Electrician)</strong>
                    <div style="font-size:0.8rem; color:var(--text-muted);">⭐ 4.9 • 8 yrs exp • Arrives in 30 mins</div>
                </div>
                <strong style="color:var(--terracotta);">Rs. 1,200</strong>
            </div>

            <div class="offer-row">
                <div>
                    <strong>Kamran Technicals</strong>
                    <div style="font-size:0.8rem; color:var(--text-muted);">⭐ 4.7 • 5 yrs exp • Arrives in 45 mins</div>
                </div>
                <strong style="color:var(--terracotta);">Rs. 1,500</strong>
            </div>

            <div class="privacy-box">
                🔒 <strong>Address Protected:</strong> Exact house & street number stay hidden until you click Accept.
            </div>
        </div>
    </div>
</section>

<!-- 2. THREE STEPS SECTION -->
<section class="section bg-white">
    <div class="container grid-2">
        <div>
            <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80" alt="Technician at doorstep" style="width:100%; border-radius:20px; border:1px solid var(--border-sand);">
        </div>
        <div>
            <h2 style="font-size:2.4rem; margin-bottom:24px;">Three steps. You stay in control.</h2>

            <div class="step-item">
                <div class="icon-box">📝</div>
                <div>
                    <small style="color:var(--terracotta); font-weight:700;">STEP 01</small>
                    <h3>Tell Us What You Need</h3>
                    <p style="font-size:0.9rem; color:var(--text-muted);">Select a service and describe your problem. Add your preferred time and budget.</p>
                </div>
            </div>

            <div class="step-item step-active">
                <div class="icon-box icon-terracotta">⚖️</div>
                <div>
                    <small style="color:var(--terracotta); font-weight:700;">STEP 02</small>
                    <h3>Compare Nearby Offers</h3>
                    <p style="font-size:0.9rem; color:var(--text-muted);">Relevant providers near you send their price, timing and a short note. Compare them side by side.</p>
                </div>
            </div>

            <div class="step-item">
                <div class="icon-box">✅</div>
                <div>
                    <small style="color:var(--terracotta); font-weight:700;">STEP 03</small>
                    <h3>Choose and Get It Done</h3>
                    <p style="font-size:0.9rem; color:var(--text-muted);">Accept the offer that suits you, then track your booking from confirmation to completion.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. SERVICES SECTION -->
<section class="section">
    <div class="container">
        <div style="margin-bottom:36px;">
            <small style="color:var(--terracotta); font-weight:700; text-transform:uppercase;">Categories</small>
            <h2 style="font-size:2.2rem;">Explore Home Services</h2>
        </div>
        <div class="grid-4">
            <div class="card">
                <div style="font-size:2rem; margin-bottom:12px;">🔧</div>
                <h3>Plumber</h3>
                <p style="font-size:0.9rem; color:var(--text-muted); margin-top:8px;">Pipe leaks, water motor repair, geyser & bathroom fittings.</p>
            </div>
            <div class="card">
                <div style="font-size:2rem; margin-bottom:12px;">⚡</div>
                <h3>Electrician</h3>
                <p style="font-size:0.9rem; color:var(--text-muted); margin-top:8px;">UPS & inverter wiring, breaker box, fan & light installations.</p>
            </div>
            <div class="card">
                <div style="font-size:2rem; margin-bottom:12px;">🪚</div>
                <h3>Carpenter</h3>
                <p style="font-size:0.9rem; color:var(--text-muted); margin-top:8px;">Door locks, furniture repair, cabinet & custom woodwork.</p>
            </div>
            <div class="card">
                <div style="font-size:2rem; margin-bottom:12px;">❄️</div>
                <h3>AC Technician</h3>
                <p style="font-size:0.9rem; color:var(--text-muted); margin-top:8px;">AC general service, gas refill, cooling & split installation.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. WHY CHOOSE GHARTAK -->
<section class="section bg-cream">
    <div class="container grid-2">
        <div>
            <small style="color:var(--terracotta); font-weight:700; text-transform:uppercase;">Why Choose GharTak?</small>
            <h2 style="font-size:2.4rem; margin:10px 0 16px;">Built on trust, not guesswork.</h2>
            <p style="color:var(--text-muted); margin-bottom:20px;">
                No more calling five numbers from a WhatsApp group. GharTak brings nearby professionals to you — with clear prices and real accountability.
            </p>
            <img src="https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=800&q=80" alt="Carpenter workbench" style="width:100%; height:220px; object-fit:cover; border-radius:16px;">
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
            <div class="card">
                <h3 style="font-size:1.1rem; margin-bottom:8px;">01. Compare Offers</h3>
                <p style="font-size:0.85rem; color:var(--text-muted);">Get several quotes for the same job instead of accepting the first price.</p>
            </div>
            <div class="card">
                <h3 style="font-size:1.1rem; margin-bottom:8px;">02. Verified Profiles</h3>
                <p style="font-size:0.85rem; color:var(--text-muted);">Verified badge appears after our team reviews provider identity documents.</p>
            </div>
            <div class="card">
                <h3 style="font-size:1.1rem; margin-bottom:8px;">03. Transparent Pricing</h3>
                <p style="font-size:0.85rem; color:var(--text-muted);">Every offer shows its price up front, saved securely on your booking.</p>
            </div>
            <div class="card">
                <h3 style="font-size:1.1rem; margin-bottom:8px;">04. Local Availability</h3>
                <p style="font-size:0.85rem; color:var(--text-muted);">Providers set their Johar Town service blocks so you know who can come.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. TESTIMONIALS -->
<section class="section">
    <div class="container">
        <h2 style="font-size:2.2rem; margin-bottom:28px;">What households say</h2>
        <div class="grid-3">
            <div class="card">
                <div style="color:var(--terracotta); margin-bottom:10px;">★★★★★</div>
                <p style="font-weight:600; margin-bottom:16px;">"Posted my AC problem in the morning and had three offers to compare before lunch."</p>
                <small style="color:var(--text-muted);">Ayesha K. (Block G1) • AC Technician</small>
            </div>
            <div class="card-dark">
                <div style="color:var(--terracotta); margin-bottom:10px;">★★★★★</div>
                <p style="font-weight:600; margin-bottom:16px;">"I liked that my address was only shared once I accepted. The electrician arrived on time."</p>
                <small style="color:#A3ABA6;">Usman T. (Block H3) • Electrician</small>
            </div>
            <div class="card">
                <div style="color:var(--terracotta); margin-bottom:10px;">★★★★☆</div>
                <p style="font-weight:600; margin-bottom:16px;">"Comparing prices side by side saved me from overpaying for a simple plumbing fix."</p>
                <small style="color:var(--text-muted);">Bilal M. (Block E2) • Plumber</small>
            </div>
        </div>
    </div>
</section>

<!-- 6. MAP SECTION -->
<section class="section bg-dark">
    <div class="container grid-2">
        <div>
            <small style="color:var(--terracotta); font-weight:700; text-transform:uppercase;">Explore Johar Town on the Map</small>
            <h2 style="font-size:2.4rem; margin:12px 0;">Find Local Help Around You.</h2>
            <p style="color:#A3ABA6; margin-bottom:24px;">
                See registered service providers and neighbourhood hubs across Johar Town — G1 Market, Allah Hoo Chowk, and Shaukat Khanum Road.
            </p>
            <a href="register.php" class="btn btn-primary">Post a Request in Your Block →</a>
        </div>
        <div style="background:white; padding:10px; border-radius:20px;">
            <div id="joharMap"></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>