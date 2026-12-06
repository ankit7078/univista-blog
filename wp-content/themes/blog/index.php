<?php
/**
 * The main template file for Minimal Blog
 * Matches the "Our Blogs" list page design
 *
 * @package Minimal_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <header class="blog-page-header">
            <h1 class="page-main-title"><?php esc_html_e('Our Blogs', 'minimal-blog'); ?></h1>
        </header>

        <?php if (have_posts()): ?>
            <div class="blog-cards-grid">
                <?php
                while (have_posts()):
                    the_post();
                    get_template_part('template-parts/content-card');
                endwhile;
                ?>
            </div>

            <?php minimal_blog_pagination(); ?>

        <?php else: ?>
            <div class="no-posts-found" style="text-align: center; padding: 4rem 1rem;">
                <p style="font-size: 1.15rem; color: var(--color-text-muted);"><?php esc_html_e('No blog posts found.', 'minimal-blog'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
