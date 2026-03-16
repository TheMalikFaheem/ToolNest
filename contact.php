<?php
/**
 * ToolNest — Contact Page (contact.php)
 * 
 * Static contact form UI (no backend processing), contact info cards,
 * and an FAQ accordion section.
 */

$currentPage     = 'contact';
$pageTitle       = 'Contact Us';
$pageDescription = 'Get in touch with the ToolNest team — we\'d love to hear from you. Ask questions, suggest tools, or just say hello.';

include 'includes/header.php';
?>

<!-- ──── Page Banner ──── -->
<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Have a question, suggestion, or just want to say hello? We're all ears.</p>
    </div>
</section>

<!-- ──── Contact Section ──── -->
<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form">
                <h2 style="font-size:1.4rem; font-weight:700; margin-bottom:24px;">Send Us a Message</h2>
                <form onsubmit="event.preventDefault(); alert('Thank you! Your message has been received (this is a demo).');">
                    <div class="form-group">
                        <label for="contact-name">Your Name</label>
                        <input type="text" id="contact-name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-email">Email Address</label>
                        <input type="email" id="contact-email" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-subject">Subject</label>
                        <select id="contact-subject" required>
                            <option value="" disabled selected>Choose a subject…</option>
                            <option value="general">General Inquiry</option>
                            <option value="suggestion">Tool Suggestion</option>
                            <option value="bug">Report a Bug</option>
                            <option value="partnership">Partnership</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" placeholder="Tell us what's on your mind…" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Send Message</button>
                </form>
            </div>

            <!-- Contact Info Cards -->
            <div>
                <h2 style="font-size:1.4rem; font-weight:700; margin-bottom:24px;">Get in Touch</h2>
                <div style="display:flex; flex-direction:column; gap:16px;">
                    <div class="card contact-info-card">
                        <span class="info-icon">📧</span>
                        <h3>Email Us</h3>
                        <p><?php echo CONTACT_EMAIL; ?></p>
                    </div>
                    <div class="card contact-info-card">
                        <span class="info-icon">🕐</span>
                        <h3>Support Hours</h3>
                        <p><?php echo SUPPORT_HOURS; ?></p>
                    </div>
                    <div class="card contact-info-card">
                        <span class="info-icon">🌐</span>
                        <h3>Follow Us</h3>
                        <p>Twitter / X  ·  LinkedIn  ·  GitHub</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ──── FAQ Section ──── -->
        <div class="faq-section">
            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions.</p>
            </div>

            <div style="max-width:720px; margin:0 auto;">
                <div class="faq-item">
                    <button class="faq-question">
                        Is ToolNest completely free to use?
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! ToolNest is 100% free. All tools listed in our directory can be accessed without any signup, subscription, or payment. We believe great tools should be accessible to everyone.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Can I suggest a tool to be added?
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Absolutely! We love hearing about useful tools we might have missed. Use the contact form above with the subject "Tool Suggestion" and tell us about the tool. We'll review it and add it to our directory if it meets our quality standards.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Do you store or share my data?
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>No. ToolNest is a directory — we don't process your files or data. The individual tools listed may have their own privacy policies, which we encourage you to review. Our site itself collects no personal data.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        How often do you add new tools?
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>We regularly research and add new tools to our collection. Subscribe to our newsletter on the homepage to get notified whenever we update the directory with fresh utilities.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Can I use ToolNest on my phone or tablet?
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! ToolNest is fully responsive and works beautifully on all devices — desktops, tablets, and smartphones. The layout adapts automatically to your screen size for the best browsing experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
