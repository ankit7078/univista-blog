<?php
/**
 * The template for displaying all pages
 *
 * @package Minimal_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="article-content-wrapper">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
                    <header class="single-article-header">
                        <h1 class="single-article-title"><?php the_title(); ?></h1>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="single-featured-media">
                            <?php the_post_thumbnail( 'minimal-blog-single' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content article-body">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'minimal-blog' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php
get_footer();
