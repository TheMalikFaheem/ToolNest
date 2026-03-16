<?php
/**
 * ToolNest - Header Include
 * 
 * Sticky navigation bar with logo, nav links, dark-mode toggle,
 * and a mobile hamburger menu. Include this at the top of every page.
 *
 * Expected variables before include:
 *   $pageTitle (optional) — used for <title> tag
 *   $pageDescription (optional) — used for meta description
 *   $currentPage (optional) — slug of current page for active-link highlighting
 */

require_once __DIR__ . '/config.php';

// Defaults
$pageTitle       = isset($pageTitle)       ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = isset($pageDescription) ? $pageDescription : META_DESCRIPTION;
$currentPage     = isset($currentPage)     ? $currentPage : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="<?php echo META_KEYWORDS; ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ──── Sticky Navigation ──── -->
<nav class="navbar" id="navbar">
    <div class="container">
        <!-- Brand -->
        <a href="index.php" class="navbar-brand">
            <span class="brand-icon">🧰</span> ToolNest
        </a>

        <!-- Nav Links -->
        <div class="navbar-nav" id="nav-menu">
            <a href="index.php"      class="<?php echo $currentPage === 'home'       ? 'active' : ''; ?>">Home</a>
            <a href="categories.php" class="<?php echo $currentPage === 'categories' ? 'active' : ''; ?>">Categories</a>
            <a href="tools.php"      class="<?php echo $currentPage === 'tools'      ? 'active' : ''; ?>">Tools</a>
            <a href="about.php"      class="<?php echo $currentPage === 'about'      ? 'active' : ''; ?>">About</a>
            <a href="contact.php"    class="<?php echo $currentPage === 'contact'    ? 'active' : ''; ?>">Contact</a>
        </div>

        <!-- Right Actions -->
        <div class="navbar-actions">
            <button class="dark-toggle" id="dark-toggle" aria-label="Toggle dark mode">🌙</button>
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</nav>
