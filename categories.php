<?php
/**
 * ToolNest — Categories Page (categories.php)
 * 
 * Displays all tool categories in a responsive grid.
 * Each card shows icon, name, description, tool count, and a link.
 */

$currentPage     = 'categories';
$pageTitle       = 'All Categories';
$pageDescription = 'Browse all tool categories on ToolNest — Image Tools, Text Tools, PDF Tools, Developer Tools, Calculators, Converters, and more.';

// Load data
require_once 'data/categories.php';
require_once 'data/tools.php';

// Helper: count tools per category
function countToolsInCat($tools, $slug) {
    return count(array_filter($tools, fn($t) => $t['category_slug'] === $slug));
}

include 'includes/header.php';
?>

<!-- ──── Page Banner ──── -->
<section class="page-banner">
    <div class="container">
        <h1>Tool Categories</h1>
        <p>Explore our organized collection of online tools — pick a category to get started.</p>
    </div>
</section>

<!-- ──── Categories Grid ──── -->
<section class="section">
    <div class="container">
        <div class="grid grid-3">
            <?php foreach ($categories as $cat): ?>
                <a href="tools.php?category=<?php echo urlencode($cat['slug']); ?>"
                   class="card category-card"
                   style="text-decoration:none; color:inherit;">
                    <span class="category-icon"><?php echo $cat['icon']; ?></span>
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <p><?php echo htmlspecialchars($cat['description']); ?></p>
                    <span class="tool-count"><?php echo countToolsInCat($tools, $cat['slug']); ?> tools</span>
                    <br>
                    <span class="btn btn-primary btn-sm" style="margin-top:12px;">Browse Tools →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
