<?php
/**
 * ToolNest — About Page (about.php)
 * 
 * Tells the story of ToolNest, mission, values, stats, and a CTA.
 */

$currentPage     = 'about';
$pageTitle       = 'About Us';
$pageDescription = 'Learn about ToolNest — our mission to curate the best free online tools in one beautiful, easy-to-navigate directory.';

// Load data for footer/stats
require_once 'data/categories.php';
require_once 'data/tools.php';

include 'includes/header.php';
?>

<!-- ──── Page Banner ──── -->
<section class="page-banner">
    <div class="container">
        <h1>About ToolNest</h1>
        <p>The story behind your favourite tool directory.</p>
    </div>
</section>

<!-- ──── Our Story ──── -->
<section class="section">
    <div class="container about-content">
        <h2 style="font-size:1.6rem; font-weight:800; margin-bottom:20px;">Our Story</h2>
        <p>ToolNest was born out of a simple frustration: every time we needed an online tool — a quick image resize, a JSON formatter, a unit converter — we'd waste minutes searching through ad-heavy, slow, and confusing websites. We thought, <em>"There has to be a better way."</em></p>
        <p>So we built ToolNest — a clean, thoughtfully organized directory of the best free web tools. No clutter, no sign-up walls, no shady ads. Just useful utilities, beautifully presented and always one click away.</p>

        <h2 style="font-size:1.6rem; font-weight:800; margin:40px 0 20px;">Our Mission</h2>
        <p>We believe that great tools should be easy to find and free to use. Our mission is to curate, organize, and present the internet's most useful utilities in a way that saves you time and makes your workflow smoother. Whether you're a student, a developer, a marketer, or just someone who needs a quick calculation — ToolNest is here for you.</p>

        <h2 style="font-size:1.6rem; font-weight:800; margin:40px 0 20px;">What We Value</h2>
        <div class="grid grid-3" style="margin-top:24px;">
            <div class="card feature-card">
                <div class="feature-icon">✨</div>
                <h3>Simplicity</h3>
                <p>Clean design, intuitive navigation, and zero learning curve. Find what you need in seconds.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">🤝</div>
                <h3>Accessibility</h3>
                <p>Every tool is free, works on every device, and requires no account or download.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">🚀</div>
                <h3>Quality</h3>
                <p>We only list tools that meet our standards for speed, reliability, and user experience.</p>
            </div>
        </div>
    </div>
</section>

<!-- ──── Stats ──── -->
<section class="section" style="background:var(--surface);">
    <div class="container">
        <div class="section-header">
            <h2>ToolNest by the Numbers</h2>
            <p>A growing collection built for productivity.</p>
        </div>

        <div class="stats-grid">
            <div class="card stat-card">
                <div class="stat-number"><?php echo count($tools); ?>+</div>
                <p>Tools Listed</p>
            </div>
            <div class="card stat-card">
                <div class="stat-number"><?php echo count($categories); ?></div>
                <p>Categories</p>
            </div>
            <div class="card stat-card">
                <div class="stat-number">100%</div>
                <p>Free to Browse</p>
            </div>
        </div>
    </div>
</section>

<!-- ──── CTA Banner ──── -->
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Ready to Explore?</h2>
            <p>Dive into our growing collection of free online tools and supercharge your workflow.</p>
            <a href="tools.php" class="btn btn-white btn-lg">Browse All Tools →</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
