/**
 * ToolNest — Main JavaScript
 *
 * Handles:
 *   1. Mobile hamburger menu toggle
 *   2. Dark mode toggle with localStorage persistence
 *   3. FAQ accordion interaction
 *   4. Search input UI polish (optional live-filter)
 */

document.addEventListener('DOMContentLoaded', () => {

    /* ─── 1. Mobile Menu Toggle ──────────────────────────────── */
    const hamburger = document.getElementById('hamburger');
    const navMenu   = document.getElementById('nav-menu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('open');
        });

        // Close menu when a link is clicked (mobile UX)
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('open');
            });
        });
    }

    /* ─── 2. Dark Mode Toggle ────────────────────────────────── */
    const darkToggle  = document.getElementById('dark-toggle');
    const body        = document.body;
    const STORAGE_KEY = 'toolnest-dark-mode';

    // Apply saved preference on load
    if (localStorage.getItem(STORAGE_KEY) === 'true') {
        body.classList.add('dark-mode');
    }

    if (darkToggle) {
        // Update button icon based on current mode
        const updateIcon = () => {
            darkToggle.textContent = body.classList.contains('dark-mode') ? '☀️' : '🌙';
        };
        updateIcon();

        darkToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            localStorage.setItem(STORAGE_KEY, body.classList.contains('dark-mode'));
            updateIcon();
        });
    }

    /* ─── 3. FAQ Accordion ───────────────────────────────────── */
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (!question) return;

        question.addEventListener('click', () => {
            // Close other open items
            faqItems.forEach(other => {
                if (other !== item) other.classList.remove('open');
            });
            item.classList.toggle('open');
        });
    });

    /* ─── 4. Search Input UI (live filter on tools page) ─────── */
    const searchInput = document.getElementById('tool-search');
    const toolCards   = document.querySelectorAll('.tool-card-wrapper');

    if (searchInput && toolCards.length) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase().trim();

            toolCards.forEach(wrapper => {
                const name = (wrapper.dataset.name || '').toLowerCase();
                const desc = (wrapper.dataset.desc || '').toLowerCase();
                const match = name.includes(query) || desc.includes(query);
                wrapper.style.display = match ? '' : 'none';
            });
        });
    }

    /* ─── 5. Hero Search Bar (redirect to tools page) ───────── */
    const heroSearchForm = document.getElementById('hero-search-form');
    if (heroSearchForm) {
        heroSearchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const input = heroSearchForm.querySelector('input');
            if (input && input.value.trim()) {
                window.location.href = 'tools.php?search=' + encodeURIComponent(input.value.trim());
            }
        });
    }
});
