<?php
/**
 * The Footer for Minimal Blog Theme (Univista EdTech)
 *
 * @package Minimal_Blog
 */
?>

<!-- Pre-Footer Callout / Free Trial Banner -->
<section class="footer-callout-section" aria-label="<?php esc_attr_e('Free Trial Banner', 'minimal-blog'); ?>">
    <div class="container footer-callout-container">
        <div class="footer-callout-card">
            <!-- Left Watermark Icon -->
            <div class="callout-watermark" aria-hidden="true">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/univista-u-watermark.png'); ?>"
                    alt="" class="watermark-img" width="280" height="278">
            </div>

            <!-- Centered Banner Content -->
            <div class="callout-content-centered">
                <h2 class="callout-heading">
                    <?php esc_html_e('Join Us by Creating Account or', 'minimal-blog'); ?><br>
                    <?php esc_html_e('Start a Free Trial', 'minimal-blog'); ?>
                </h2>
                <p class="callout-description">
                    <?php esc_html_e('At Univista EdTech, we believe that higher education should not be a pause in your career—it should be a powerful step forward.', 'minimal-blog'); ?>
                </p>
                <div class="callout-actions">
                    <a href="#demo-trial" class="callout-btn btn-filled">
                        <span><?php esc_html_e('Start Demo Trial', 'minimal-blog'); ?></span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#contact-us" class="callout-btn btn-outlined">
                        <span><?php esc_html_e('Contact Us', 'minimal-blog'); ?></span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Black Footer -->
<footer id="colophon" class="site-footer univista-footer">
    <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')): ?>
        <div class="footer-widgets-area container">
            <?php if (is_active_sidebar('footer-1')): ?>
                <div class="footer-col"><?php dynamic_sidebar('footer-1'); ?></div>
            <?php endif; ?>
            <?php if (is_active_sidebar('footer-2')): ?>
                <div class="footer-col"><?php dynamic_sidebar('footer-2'); ?></div>
            <?php endif; ?>
            <?php if (is_active_sidebar('footer-3')): ?>
                <div class="footer-col"><?php dynamic_sidebar('footer-3'); ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="container footer-main-container">
        <!-- Main Top Row: Logo | Menu Links | Social Icons -->
        <div class="footer-main-row">
            <!-- Footer Branding -->
            <div class="footer-branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo-link" rel="home">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/univista-logo-white.png'); ?>"
                        alt="<?php bloginfo('name'); ?>" class="univista-footer-logo" width="155" height="34">
                </a>
            </div>

            <!-- Footer Horizontal Navigation -->
            <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer Navigation', 'minimal-blog'); ?>">
                <?php
                if (has_nav_menu('footer')) {
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class' => 'footer-menu-links',
                        'container' => false,
                        'depth' => 1,
                    ));
                } else {
                    ?>
                    <ul class="footer-menu-links">
                        <li><a href="#our-story"><?php esc_html_e('Our Story', 'minimal-blog'); ?></a></li>
                        <li><a href="#programs"><?php esc_html_e('Programs', 'minimal-blog'); ?></a></li>
                        <li><a href="#student-vibes"><?php esc_html_e('Student Vibes', 'minimal-blog'); ?></a></li>
                        <li><a
                                href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>"><?php esc_html_e('Blogs', 'minimal-blog'); ?></a>
                        </li>
                        <li><a href="#connect"><?php esc_html_e('Connect', 'minimal-blog'); ?></a></li>
                    </ul>
                <?php } ?>
            </nav>

            <!-- Social Media Icons -->
            <div class="footer-social-icons">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-icon-btn"
                    aria-label="<?php esc_attr_e('Facebook', 'minimal-blog'); ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z" />
                    </svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-icon-btn"
                    aria-label="<?php esc_attr_e('Instagram', 'minimal-blog'); ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Horizontal Divider Line -->
        <hr class="footer-separator" aria-hidden="true">

        <!-- Bottom Copyright Row -->
        <div class="footer-bottom-row">
            <p class="footer-copyright-text">
                <?php
                /* translators: %s: Current Year */
                printf(
                    esc_html__('Copyright &copy; %s | Univista Global Tech Private Limited | All Rights Reserved', 'minimal-blog'),
                    esc_html(date_i18n('Y'))
                );
                ?>
            </p>
        </div>
    </div>
</footer>

<!-- Left Floating Sticky Tab: Download Brochure -->
<!-- <a href="#download-brochure" class="sticky-side-tab sticky-tab-left" id="btnDownloadBrochure" aria-label="<?php esc_attr_e('Download Brochure', 'minimal-blog'); ?>">
    <span><?php esc_html_e('Download Brochure', 'minimal-blog'); ?></span>
</a> -->

<!-- Right Floating Sticky Tab: Enquire Now -->
<!-- <a href="#enquire-now" class="sticky-side-tab sticky-tab-right" id="btnEnquireNow" aria-label="<?php esc_attr_e('Enquire Now', 'minimal-blog'); ?>">
    <span><?php esc_html_e('Enquire Now', 'minimal-blog'); ?></span>
</a> -->

<!-- Floating Circular Back-to-Top Button -->
<button class="floating-back-to-top" id="floatingBackToTop"
    aria-label="<?php esc_attr_e('Back to top', 'minimal-blog'); ?>"
    title="<?php esc_attr_e('Back to top', 'minimal-blog'); ?>">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"
        stroke-linecap="round" stroke-linejoin="round">
        <line x1="12" y1="19" x2="12" y2="5"></line>
        <polyline points="5 12 12 5 19 12"></polyline>
    </svg>
</button>

<?php wp_footer(); ?>
</body>

</html>