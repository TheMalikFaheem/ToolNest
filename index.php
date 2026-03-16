<?php
/**
 * ToolNest — Home Page (index.php)
 * 
 * Landing page with hero section, search bar, featured categories,
 * popular tools, feature highlights, newsletter signup, and footer.
 */

$currentPage     = 'home';
$pageDescription = 'ToolNest — Discover the best free online tools in one place. Browse calculators, converters, developer utilities, text tools, and more.';

// Load data
require_once 'data/categories.php';
require_once 'data/tools.php';

// Helper: count tools per category
function countToolsInCategory($tools, $slug) {
    return count(array_filter($tools, fn($t) => $t['category_slug'] === $slug));
}

// Get featured tools
$featuredTools = array_filter($tools, fn($t) => $t['featured'] === true);

// Get category name by slug
function getCategoryName($categories, $slug) {
    foreach ($categories as $cat) {
        if ($cat['slug'] === $slug) return $cat['name'];
    }
    return $slug;
}

// Include header
include 'includes/header.php';
?>

<!-- ──── Hero Section ──── -->
<section class="hero">
    <div class="container hero-content">
        <h1>Discover the Best Online Tools <span class="highlight">in One Place</span></h1>
        <p>Browse calculators, converters, developer utilities, text tools, and more — with a clean and simple experience.</p>
        <div class="hero-buttons">
            <a href="tools.php" class="btn btn-primary btn-lg">Browse All Tools</a>
            <a href="categories.php" class="btn btn-outline btn-lg">View Categories</a>
        </div>

        <!-- Search Bar -->
        <form class="search-bar" id="hero-search-form" action="tools.php" method="get">
            <input type="text" name="search" placeholder="Search for a tool… e.g. JSON Formatter, BMI Calculator" aria-label="Search tools">
            <button type="submit" aria-label="Search">🔍</button>
        </form>
    </div>
</section>

<!-- ──── Featured Categories ──── -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Browse by Category</h2>
            <p>Find the right tool fast — explore our curated categories.</p>
        </div>

        <div class="grid grid-3">
            <?php foreach ($categories as $cat): ?>
                <a href="tools.php?category=<?php echo urlencode($cat['slug']); ?>" class="card category-card" style="text-decoration:none;color:inherit;">
                    <span class="category-icon"><?php echo $cat['icon']; ?></span>
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <p><?php echo htmlspecialchars($cat['description']); ?></p>
                    <span class="tool-count"><?php echo countToolsInCategory($tools, $cat['slug']); ?> tools</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ──── Popular Tools ──── -->
<section class="section" style="background:var(--surface);">
    <div class="container">
        <div class="section-header">
            <h2>Popular Tools</h2>
            <p>Check out the most-loved tools from our growing collection.</p>
        </div>

        <div class="grid grid-3">
            <?php foreach ($featuredTools as $tool): ?>
                <div class="card tool-card">
                    <img src="assets/images/<?php echo htmlspecialchars($tool['image']); ?>"
                         alt="<?php echo htmlspecialchars($tool['name']); ?>"
                         class="tool-image"
                         loading="lazy">
                    <div class="tool-body">
                        <span class="tool-category"><?php echo htmlspecialchars(getCategoryName($categories, $tool['category_slug'])); ?></span>
                        <h3><?php echo htmlspecialchars($tool['name']); ?></h3>
                        <p><?php echo htmlspecialchars($tool['short_description']); ?></p>
                        <a href="tool.php?slug=<?php echo urlencode($tool['slug']); ?>" class="btn btn-primary btn-sm">View Tool</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top:40px;">
            <a href="tools.php" class="btn btn-outline">View All Tools →</a>
        </div>
    </div>
</section>

<!-- ──── Why Choose ToolNest ──── -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose ToolNest?</h2>
            <p>Everything you need, nothing you don't.</p>
        </div>

        <div class="grid grid-4">
            <div class="card feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Lightning Fast</h3>
                <p>All tools load instantly with no bloated frameworks or unnecessary dependencies slowing you down.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Curated Collection</h3>
                <p>Every tool is hand-picked and organized into clear categories so you can find exactly what you need.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">🆓</div>
                <h3>100% Free</h3>
                <p>No subscriptions, no hidden fees, no sign-up walls. Access every tool without paying a cent.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">📱</div>
                <h3>Mobile Friendly</h3>
                <p>Use ToolNest on any device — desktop, tablet, or phone — with a fully responsive design.</p>
            </div>
        </div>
    </div>
</section>

<!-- ──── Newsletter ──── -->
<section class="section">
    <div class="container">
        <div class="newsletter">
            <h2>Stay in the Loop</h2>
            <p>Get notified when we add new tools and features. No spam, just useful updates.</p>
            <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thanks for subscribing!');">
                <input type="email" placeholder="you@example.com" required aria-label="Email address">
                <button type="submit" class="btn btn-white">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
