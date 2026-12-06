<?php
/**
 * The Header for Minimal Blog Theme (Univista EdTech)
 *
 * @package Minimal_Blog
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a class="skip-link" href="#primary"><?php esc_html_e('Skip to content', 'minimal-blog'); ?></a>

    <?php if (is_single()): ?>
        <div class="reading-progress-bar" id="readingProgressBar"></div>
    <?php endif; ?>

    <header id="masthead" class="site-header univista-header">
        <div class="header-inner container-fluid">
            <!-- Site Logo / Branding -->
            <div class="site-branding">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="custom-logo-link univista-logo-link" rel="home">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/univista-header-logo.png'); ?>"
                            alt="<?php bloginfo('name'); ?>" class="univista-header-logo" width="180" height="45">
                    </a>
                    <?php
                    $description = get_bloginfo('description', 'display');
                    if (($description || is_customize_preview()) && !empty($description)):
                        ?>
                        <p class="site-description screen-reader-text"><?php echo esc_html($description); ?></p>
                    <?php endif; ?>
                <?php } ?>
            </div>

            <!-- Primary Navigation -->
            <nav id="site-navigation" class="primary-navigation"
                aria-label="<?php esc_attr_e('Main Menu', 'minimal-blog'); ?>">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id' => 'primary-menu',
                        'menu_class' => 'nav-menu univista-menu',
                        'container' => false,
                        'fallback_cb' => false,
                    ));
                } else {
                    ?>
                    <ul id="primary-menu" class="nav-menu univista-menu">
                        <li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>">
                            <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'minimal-blog'); ?></a>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="#about">
                                <span><?php esc_html_e('About', 'minimal-blog'); ?></span>
                                <svg class="dropdown-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"
                                    aria-hidden="true">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="#our-story"><?php esc_html_e('Our Story', 'minimal-blog'); ?></a></li>
                                <li><a href="#founder"><?php esc_html_e('Founder', 'minimal-blog'); ?></a></li>
                                <li><a href="#leadership-nexus"><?php esc_html_e('Leadership Nexus', 'minimal-blog'); ?></a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="#admission">
                                <span><?php esc_html_e('Admission', 'minimal-blog'); ?></span>
                                <svg class="dropdown-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"
                                    aria-hidden="true">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                            <ul class="sub-menu">
                                <li><a
                                        href="#admission-process"><?php esc_html_e('Admission Procedure', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#eligibility"><?php esc_html_e('Eligibility & Criteria', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#scholarships"><?php esc_html_e('Scholarships & Grants', 'minimal-blog'); ?></a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="#programs">
                                <span><?php esc_html_e('Programs', 'minimal-blog'); ?></span>
                                <svg class="dropdown-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"
                                    aria-hidden="true">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                            <ul class="sub-menu">
                                <li><a
                                        href="#undergraduate"><?php esc_html_e('Undergraduate Programs', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#postgraduate"><?php esc_html_e('Postgraduate Programs', 'minimal-blog'); ?></a>
                                </li>
                                <li><a href="#executive"><?php esc_html_e('Executive Education', 'minimal-blog'); ?></a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="#placement-internships">
                                <span><?php esc_html_e('Placement & Internships', 'minimal-blog'); ?></span>
                                <svg class="dropdown-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"
                                    aria-hidden="true">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                            <ul class="sub-menu">
                                <li><a
                                        href="#placement-records"><?php esc_html_e('Placement Records', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#recruiting-partners"><?php esc_html_e('Recruiting Partners', 'minimal-blog'); ?></a>
                                </li>
                                <li><a href="#internship-cell"><?php esc_html_e('Internship Cell', 'minimal-blog'); ?></a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="#contact"><?php esc_html_e('Contact Us', 'minimal-blog'); ?></a>
                        </li>
                        <li class="menu-item-has-children menu-item-trending">
                            <a href="#trending-courses" class="trending-pill-link">
                                <span><?php esc_html_e('Trending Courses', 'minimal-blog'); ?></span>
                                <svg class="dropdown-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"
                                    aria-hidden="true">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                            <ul class="sub-menu">
                                <li><a
                                        href="#course-fullstack"><?php esc_html_e('Full Stack Web Development', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#course-datascience"><?php esc_html_e('Data Science & AI', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#course-cybersecurity"><?php esc_html_e('Cybersecurity Specialist', 'minimal-blog'); ?></a>
                                </li>
                                <li><a
                                        href="#course-cloud"><?php esc_html_e('Cloud Solutions Architect', 'minimal-blog'); ?></a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                <?php } ?>
            </nav>

            <!-- Mobile Menu Toggle Button (visible only on mobile viewports <= 992px) -->
            <button class="mobile-menu-toggle" aria-controls="site-navigation" aria-expanded="false" aria-label="<?php esc_attr_e('Open Navigation Menu', 'minimal-blog'); ?>">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>
        </div>

    </header>