<?php
/**
 * ToolNest - Footer Include
 * 
 * Multi-column footer with brand info, quick links,
 * category links, contact info, and copyright.
 * Include this at the bottom of every page.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../data/categories.php';
?>

<!-- ──── Footer ──── -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-brand">
                <a href="index.php" class="navbar-brand">
                    <span class="brand-icon">🧰</span> ToolNest
                </a>
                <p>Your one-stop directory for discovering the best free online tools. Browse, compare, and find the right tool for every task — no signup required.</p>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="tools.php">All Tools</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-col">
                <h4>Categories</h4>
                <ul>
                    <?php foreach ($categories as $cat): ?>
                        <li><a href="tools.php?category=<?php echo urlencode($cat['slug']); ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a></li>
                    <li><a href="#"><?php echo SUPPORT_HOURS; ?></a></li>
                    <li><a href="#">Twitter / X</a></li>
                    <li><a href="#">LinkedIn</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. Built with ❤️ for productivity.
        </div>
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
