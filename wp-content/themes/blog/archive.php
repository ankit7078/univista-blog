<?php
/**
 * The template for displaying archive pages (Categories, Tags, Authors, Dates)
 * Matches the "Our Blogs" list page design
 *
 * @package Minimal_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <header class="blog-page-header">
            <?php the_archive_title( '<h1 class="page-main-title">', '</h1>' ); ?>
            <?php the_archive_description( '<div class="archive-description"><p>', '</p></div>' ); ?>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="blog-cards-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content-card' );
                endwhile;
                ?>
            </div>

            <?php minimal_blog_pagination(); ?>

        <?php else : ?>
            <div class="no-posts-found widget">
                <h2><?php esc_html_e( 'No Articles Found', 'minimal-blog' ); ?></h2>
                <p><?php esc_html_e( 'No posts were found in this archive. Try exploring other categories or search below.', 'minimal-blog' ); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
