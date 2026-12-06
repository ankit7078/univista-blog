<?php
/**
 * The template for displaying search results pages
 * Matches the "Our Blogs" list page design
 *
 * @package Minimal_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <header class="blog-page-header">
            <h1 class="page-main-title">
                <?php
                /* translators: %s: search query. */
                printf( esc_html__( 'Search: %s', 'minimal-blog' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
                ?>
            </h1>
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
                <h2><?php esc_html_e( 'Nothing Found', 'minimal-blog' ); ?></h2>
                <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'minimal-blog' ); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
