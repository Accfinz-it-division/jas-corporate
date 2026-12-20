<footer class="site-footer" id="contact">
    <div class="container">
        <div class="footer-main">
            <div class="footer-brand">
                <a class="brand brand-light" href="<?php echo esc_url(home_url('/')); ?>">
                    <img class="brand-logo footer-logo"
                         src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/jas-corporate-logo.jpg'); ?>"
                         alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </a>
                <p>Practical strategy, thoughtful execution and lasting business value.</p>
            </div>

            <div class="footer-links">
                <h2>Explore</h2>
                <a href="#services">Business Registration</a>
                <a href="#tax">Tax Services</a>
                <a href="#digital-marketing">Digital Marketing</a>
            </div>

            <div class="footer-contact">
                <h2>Start a conversation</h2>
                <a class="footer-email" href="mailto:jascorporate@gmail.com">jascorporate@gmail.com</a>
                <a class="footer-phone" href="tel:+94777440265">0777 440 265</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <div>
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </div>
        </div>
    </div>
</footer>

<div class="notice-overlay" id="notice-overlay" role="dialog" aria-modal="true" aria-labelledby="notice-title" aria-hidden="true">
    <div class="notice-modal">
        <button class="notice-close" type="button" aria-label="Close notice">
            <span aria-hidden="true">&times;</span>
        </button>
        <div class="notice-content">
            <p class="notice-label">Important notice</p>
            <h2 id="notice-title">TIN is mandatory</h2>
            <p class="notice-text">Starting from the 1st of November, a TIN number is required for the following services:</p>
            <ul class="notice-list">
                <li>Banking and financial transactions</li>
                <li>Property and land-related registrations</li>
                <li>Motor vehicle registrations and transfers</li>
                <li>Opening bank accounts and card services</li>
                <li>Business and professional registrations</li>
                <li>Company registrations and government applications</li>
                <li>Import and export activities</li>
                <li>Other applicable financial and government services</li>
            </ul>
            <p class="notice-tin">Apply for a TIN at <strong>https://www.ird.gov.lk</strong></p>
            <div class="notice-actions">
                <a class="notice-primary" href="#contact">Talk to us <span aria-hidden="true">&rarr;</span></a>
                <button class="notice-secondary" type="button">Continue to website</button>
            </div>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>