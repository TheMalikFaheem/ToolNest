<?php
/**
 * ToolNest — Single Tool Page (tool.php)
 * 
 * Displays a single tool's full details, loaded from the
 * data array using ?slug=tool-slug in the URL.
 * 
 * Includes: title, category, image, full description,
 * feature list, CTA button, and related tools.
 */

$currentPage = 'tools';

// Load data
require_once 'data/categories.php';
require_once 'data/tools.php';

// ── Read & sanitize the slug ──
$slug = isset($_GET['slug']) ? htmlspecialchars(strip_tags(trim($_GET['slug']))) : '';

// ── Find the tool ──
$currentTool = null;
foreach ($tools as $t) {
    if ($t['slug'] === $slug) {
        $currentTool = $t;
        break;
    }
}

// ── Get category name helper ──
function getToolCategory($categories, $slug) {
    foreach ($categories as $cat) {
        if ($cat['slug'] === $slug) return $cat;
    }
    return null;
}

// ── Set page meta ──
if ($currentTool) {
    $pageTitle       = $currentTool['name'];
    $pageDescription = $currentTool['short_description'];
    $toolCategory    = getToolCategory($categories, $currentTool['category_slug']);

    // Get related tools (same category, excluding current, max 3)
    $relatedTools = array_filter($tools, fn($t) =>
        $t['category_slug'] === $currentTool['category_slug'] && $t['id'] !== $currentTool['id']
    );
    $relatedTools = array_slice($relatedTools, 0, 3);
} else {
    $pageTitle       = 'Tool Not Found';
    $pageDescription = 'The requested tool could not be found on ToolNest.';
}

include 'includes/header.php';
?>

<?php if ($currentTool): ?>

    <!-- ──── Tool Detail ──── -->
    <section class="tool-detail">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb" style="justify-content:flex-start; margin-bottom:32px;">
                <a href="index.php">Home</a>
                <span>/</span>
                <a href="tools.php">Tools</a>
                <span>/</span>
                <?php if ($toolCategory): ?>
                    <a href="tools.php?category=<?php echo urlencode($toolCategory['slug']); ?>">
                        <?php echo htmlspecialchars($toolCategory['name']); ?>
                    </a>
                    <span>/</span>
                <?php endif; ?>
                <span><?php echo htmlspecialchars($currentTool['name']); ?></span>
            </div>

            <div class="tool-detail-grid">
                <!-- Image -->
                <img src="assets/images/<?php echo htmlspecialchars($currentTool['image']); ?>"
                     alt="<?php echo htmlspecialchars($currentTool['name']); ?>"
                     class="tool-detail-image"
                     loading="lazy">

                <!-- Info -->
                <div class="tool-detail-info">
                    <?php if ($toolCategory): ?>
                        <span class="tool-category"><?php echo htmlspecialchars($toolCategory['name']); ?></span>
                    <?php endif; ?>
                    <h1><?php echo htmlspecialchars($currentTool['name']); ?></h1>
                    <p class="description"><?php echo htmlspecialchars($currentTool['full_description']); ?></p>

                    <!-- Features -->
                    <?php if (!empty($currentTool['features'])): ?>
                        <div class="features-list">
                            <h3>Key Features</h3>
                            <ul>
                                <?php foreach ($currentTool['features'] as $feature): ?>
                                    <li><?php echo htmlspecialchars($feature); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- CTA -->
                    <a href="#" class="btn btn-primary btn-lg" onclick="alert('This is a directory listing. The actual tool would open here!'); return false;">
                        🚀 Try This Tool
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ──── Benefits Section ──── -->
    <section class="section" style="background:var(--surface);">
        <div class="container">
            <div class="section-header">
                <h2>Why Use <?php echo htmlspecialchars($currentTool['name']); ?>?</h2>
                <p>Here's what makes this tool stand out from the crowd.</p>
            </div>
            <div class="grid grid-3">
                <div class="card feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Fast & Reliable</h3>
                    <p>Get results in seconds with a tool designed for speed and accuracy. No waiting, no lag.</p>
                </div>
                <div class="card feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Private & Secure</h3>
                    <p>Your data stays yours. Files are processed in-browser or deleted immediately after use.</p>
                </div>
                <div class="card feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Completely Free</h3>
                    <p>No hidden charges, no premium tiers, no sign-up walls. Use every feature at zero cost.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ──── Related Tools ──── -->
    <?php if (count($relatedTools) > 0): ?>
        <section class="related-tools">
            <div class="container">
                <div class="section-header">
                    <h2>Related Tools</h2>
                    <p>More tools in the <?php echo htmlspecialchars($toolCategory ? $toolCategory['name'] : ''); ?> category.</p>
                </div>

                <div class="grid grid-3">
                    <?php foreach ($relatedTools as $related): ?>
                        <div class="card tool-card">
                            <img src="assets/images/<?php echo htmlspecialchars($related['image']); ?>"
                                 alt="<?php echo htmlspecialchars($related['name']); ?>"
                                 class="tool-image"
                                 loading="lazy">
                            <div class="tool-body">
                                <span class="tool-category"><?php echo htmlspecialchars($toolCategory ? $toolCategory['name'] : ''); ?></span>
                                <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                                <p><?php echo htmlspecialchars($related['short_description']); ?></p>
                                <a href="tool.php?slug=<?php echo urlencode($related['slug']); ?>" class="btn btn-primary btn-sm">View Tool</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php else: ?>

    <!-- ──── Tool Not Found ──── -->
    <section class="section">
        <div class="container">
            <div class="empty-state">
                <span class="empty-icon">😕</span>
                <h3>Tool Not Found</h3>
                <p>Sorry, we couldn't find a tool matching "<strong><?php echo htmlspecialchars($slug ?: 'unknown'); ?></strong>". It may have been removed or the URL might be incorrect.</p>
                <a href="tools.php" class="btn btn-primary">Browse All Tools</a>
            </div>
        </div>
    </section>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
