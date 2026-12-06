<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Minimal_Blog
 */

get_header();
?>

<main id="primary" class="site-content">
    <div class="content-layout no-sidebar">
        <div class="main-content-area" style="text-align: center; padding: 3rem 1rem;">
            <div style="font-size: 5rem; font-weight: 800; color: var(--color-primary); line-height: 1; margin-bottom: 1rem;">
                404
            </div>
            <h1 style="font-size: 2.2rem; margin-bottom: 1rem;">
                <?php esc_html_e( 'Oops! Page Not Found', 'minimal-blog' ); ?>
            </h1>
            <p style="color: var(--color-text-muted); font-size: 1.15rem; max-width: 540px; margin: 0 auto 2.5rem;">
                <?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'minimal-blog' ); ?>
            </p>

            <div style="max-width: 450px; margin: 0 auto 2.5rem;">
                <?php get_search_form(); ?>
            </div>

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-block; background: var(--color-primary); color: #fff; padding: 0.85rem 1.85rem; border-radius: var(--radius-sm); font-weight: 600;">
                &larr; <?php esc_html_e( 'Back to Homepage', 'minimal-blog' ); ?>
            </a>
        </div>
    </div>
</main>

<?php
get_footer();
