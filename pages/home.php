<?php
$page_title = "Home";
$page_css = "home.css";
$page_js = "home.js";
require "header.php";
?>
<section class="hero" id="top">
    <div class="hero-copy">
        <span class="eyebrow">LEARN. BUILD. GROW.</span>
        <h1>Turn your curiosity into <span>real skills.</span></h1>
        <p>Learn programming and computer science through clear lessons, practical topics, and a supportive learning community.</p>
        <div class="hero-actions">
            <a class="button primary" href="courses.php">Explore Courses</a>
            <a class="button secondary" href="about.php">Meet Our Team</a>
        </div>
        <p class="today-date" id="todayDate" aria-live="polite">Welcome to TechAcademy</p>
    </div>
    <div class="hero-image">
        <img src="../images/academy.jpeg" alt="Students learning together">
        <div class="floating-note"><strong>Keep learning</strong><br>One step at a time.</div>
    </div>
</section>

<section class="stats-grid" aria-label="Academy highlights">
    <div><strong>4+</strong><span>Learning paths</span></div>
    <div><strong>100%</strong><span>Practical mindset</span></div>
    <div><strong>1</strong><span>Goal: your growth</span></div>
</section>

<section class="section-block" id="why-us">
    <div class="section-heading">
        <span class="eyebrow">WHY TECHACADEMY?</span>
        <h2>Learning that moves you forward</h2>
        <p>Build a strong foundation and practice the skills that matter.</p>
    </div>
    <div class="feature-grid">
        <article class="feature-card"><span class="feature-icon">⌨</span><h3>Practical learning</h3><p>Explore programming concepts through structured topics and examples.</p></article>
        <article class="feature-card"><span class="feature-icon">◇</span><h3>Clear pathways</h3><p>Find courses in programming, algorithms, and emerging technologies.</p></article>
        <article class="feature-card"><span class="feature-icon">✦</span><h3>Keep growing</h3><p>Learn at your pace and take the next step toward your goals.</p></article>
    </div>
    <p class="anchor-link"><a href="#top">Back to the top ↑</a></p>
</section>
<script src="../scripts/home.js"></script>