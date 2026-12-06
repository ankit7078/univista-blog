<?php
/**
 * Template part for displaying posts in the exact card design
 *
 * @package Minimal_Blog
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="blog-card-media">
            <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>" tabindex="-1">
                <?php the_post_thumbnail( 'full', array( 'alt' => the_title_attribute( array( 'echo' => false ) ), 'class' => 'img-fluid' ) ); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="blog-card-body">
        <h2 class="blog-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>

        <div class="blog-card-excerpt">
            <?php the_excerpt(); ?>
        </div>

        <div class="blog-card-action">
            <a href="<?php the_permalink(); ?>" class="btn-read-more">
                <?php esc_html_e( 'Read More', 'minimal-blog' ); ?> &rarr;
            </a>
        </div>
    </div>
</article>
