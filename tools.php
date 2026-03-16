<?php
/**
 * ToolNest — Tools Listing Page (tools.php)
 * 
 * Shows all tools in card format. Supports:
 *   - Filtering by category via ?category=slug
 *   - Search filtering via ?search=query
 *   - Dynamic page title based on selected category
 */

$currentPage = 'tools';

// Load data
require_once 'data/categories.php';
require_once 'data/tools.php';

// ── Read & sanitize query parameters ──
$selectedCategory = isset($_GET['category']) ? htmlspecialchars(strip_tags(trim($_GET['category']))) : '';
$searchQuery      = isset($_GET['search'])   ? htmlspecialchars(strip_tags(trim($_GET['search'])))   : '';

// ── Determine page title ──
$categoryName = 'All Tools';
if ($selectedCategory) {
    foreach ($categories as $cat) {
        if ($cat['slug'] === $selectedCategory) {
            $categoryName = $cat['name'];
            break;
        }
    }
    // If slug doesn't match any category, show a friendly message later
}

$pageTitle       = $categoryName;
$pageDescription = "Browse {$categoryName} on ToolNest — discover free online utilities, converters, calculators, and more.";

// ── Filter tools ──
$filteredTools = $tools;

// Category filter
if ($selectedCategory) {
    $filteredTools = array_filter($filteredTools, fn($t) => $t['category_slug'] === $selectedCategory);
}

// Search filter
if ($searchQuery) {
    $q = strtolower($searchQuery);
    $filteredTools = array_filter($filteredTools, function($t) use ($q) {
        return str_contains(strtolower($t['name']), $q) ||
               str_contains(strtolower($t['short_description']), $q);
    });
}

// Helper: get category name
function getToolCategoryName($categories, $slug) {
    foreach ($categories as $cat) {
        if ($cat['slug'] === $slug) return $cat['name'];
    }
    return $slug;
}

include 'includes/header.php';
?>

<!-- ──── Page Banner ──── -->
<section class="page-banner">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <?php if ($selectedCategory): ?>
                <a href="tools.php">Tools</a>
                <span>/</span>
                <span><?php echo htmlspecialchars($categoryName); ?></span>
            <?php else: ?>
                <span>Tools</span>
            <?php endif; ?>
        </div>
        <h1><?php echo htmlspecialchars($categoryName); ?></h1>
        <p>
            <?php if ($searchQuery): ?>
                Search results for "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
            <?php else: ?>
                Explore our collection of free, easy-to-use online tools.
            <?php endif; ?>
        </p>
    </div>
</section>

<!-- ──── Filters & Search ──── -->
<section class="section">
    <div class="container">
        <!-- Search Input -->
        <div class="page-search">
            <input type="text"
                   id="tool-search"
                   placeholder="Search tools…"
                   value="<?php echo htmlspecialchars($searchQuery); ?>"
                   aria-label="Search tools">
            <span class="search-icon">🔍</span>
        </div>

        <!-- Category Filter Bar -->
        <div class="filter-bar">
            <a href="tools.php" class="filter-btn <?php echo !$selectedCategory ? 'active' : ''; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="tools.php?category=<?php echo urlencode($cat['slug']); ?>"
                   class="filter-btn <?php echo $selectedCategory === $cat['slug'] ? 'active' : ''; ?>">
                    <?php echo $cat['icon']; ?> <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Tools Grid -->
        <?php if (count($filteredTools) > 0): ?>
            <div class="grid grid-3">
                <?php foreach ($filteredTools as $tool): ?>
                    <div class="tool-card-wrapper"
                         data-name="<?php echo htmlspecialchars($tool['name']); ?>"
                         data-desc="<?php echo htmlspecialchars($tool['short_description']); ?>">
                        <div class="card tool-card">
                            <img src="assets/images/<?php echo htmlspecialchars($tool['image']); ?>"
                                 alt="<?php echo htmlspecialchars($tool['name']); ?>"
                                 class="tool-image"
                                 loading="lazy">
                            <div class="tool-body">
                                <span class="tool-category"><?php echo htmlspecialchars(getToolCategoryName($categories, $tool['category_slug'])); ?></span>
                                <h3><?php echo htmlspecialchars($tool['name']); ?></h3>
                                <p><?php echo htmlspecialchars($tool['short_description']); ?></p>
                                <a href="tool.php?slug=<?php echo urlencode($tool['slug']); ?>" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="empty-state">
                <span class="empty-icon">🔍</span>
                <h3>No tools found</h3>
                <p>We couldn't find any tools matching your criteria. Try a different search or category.</p>
                <a href="tools.php" class="btn btn-primary">View All Tools</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
