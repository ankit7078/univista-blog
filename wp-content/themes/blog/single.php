<?php
/**
 * The template for displaying all single posts
 * Matches the "Our Blogs" theme aesthetic with clean container
 *
 * @package Minimal_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">

        <!-- Top Breadcrumb & Navigation -->
        <div class="article-top-nav">
            <nav class="article-breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumbs', 'minimal-blog'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'minimal-blog'); ?></a>
                <span class="breadcrumb-sep">&rsaquo;</span>
                <a
                    href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Our Blogs', 'minimal-blog'); ?></a>
                <span class="breadcrumb-sep">&rsaquo;</span>
                <span class="breadcrumb-current">
                    <?php echo esc_html(wp_trim_words(get_the_title(), 6)); ?>
                </span>
            </nav>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-back-blogs">
                &larr; <?php esc_html_e('Back to All Blogs', 'minimal-blog'); ?>
            </a>
        </div>

        <div class="article-content-wrapper">
            <?php
            if (have_posts()):
                while (have_posts()):
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('single-article'); ?>>
                        <!-- Header -->
                        <header class="single-article-header">
                            <?php
                            $categories = get_the_category();
                            if (!empty($categories)):
                                ?>
                                <div class="article-category-wrap">
                                    <span class="category-badge"><?php echo esc_html($categories[0]->name); ?></span>
                                </div>
                            <?php endif; ?>

                            <h1 class="single-article-title"><?php the_title(); ?></h1>

                            <div class="single-article-meta">
                                <span class="meta-item meta-author">
                                    <?php echo get_avatar(get_the_author_meta('ID'), 34); ?>
                                    <span><?php the_author(); ?></span>
                                </span>
                                <span class="meta-item meta-date">
                                    <i class="fa-regular fa-calendar-days" aria-hidden="true"></i> <?php echo esc_html(get_the_date()); ?>
                                </span>
                                <span class="meta-item meta-reading-time">
                                    <i class="fa-regular fa-clock" aria-hidden="true"></i> <?php echo esc_html(minimal_blog_reading_time()); ?>
                                    <?php esc_html_e('min read', 'minimal-blog'); ?>
                                </span>
                            </div>
                        </header>

                        <!-- Featured Image -->
                        <?php if (has_post_thumbnail()): ?>
                            <div class="single-featured-media">
                                <?php the_post_thumbnail('full', array('alt' => the_title_attribute(array('echo' => false)), 'class' => 'img-fluid')); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Article Content -->
                        <div class="entry-content article-body">
                            <?php
                            the_content();

                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'minimal-blog'),
                                'after' => '</div>',
                            ));
                            ?>
                        </div>

                        <!-- Article FAQs (Added directly from Post FAQs Meta Box) -->
                        <?php minimal_blog_display_post_faqs(); ?>

                        <!-- Article Tags -->
                        <?php
                        $tags_list = get_the_tag_list('<footer class="single-article-footer"><div class="article-tags"><span>' . esc_html__('Tags:', 'minimal-blog') . '</span> ', ' ', '</div></footer>');
                        if ($tags_list) {
                            echo $tags_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        }
                        ?>
                    </article>
                    <?php
                endwhile;
            endif;
            ?>
        </div>

        <!-- Related Articles Section (Dynamic WordPress Query) -->
        <?php
        $current_post_id = get_the_ID();
        $cats = wp_get_post_categories($current_post_id);
        $related_args = array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post__not_in'   => array($current_post_id),
            'orderby'        => 'date',
            'order'          => 'DESC',
        );
        if (!empty($cats)) {
            $related_args['category__in'] = $cats;
        }
        $related_query = new WP_Query($related_args);

        // Fallback to recent posts if no posts in the same category
        if (!$related_query->have_posts() && !empty($cats)) {
            unset($related_args['category__in']);
            $related_query = new WP_Query($related_args);
        }

        if ($related_query->have_posts()):
            ?>
            <section class="single-related-section">
                <div class="related-section-header">
                    <h2 class="related-title"><?php esc_html_e('Related Articles', 'minimal-blog'); ?></h2>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="related-view-all">
                        <?php esc_html_e('View All Blogs', 'minimal-blog'); ?> &rarr;
                    </a>
                </div>

                <div class="blog-cards-grid">
                    <?php
                    while ($related_query->have_posts()):
                        $related_query->the_post();
                        get_template_part('template-parts/content-card');
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </section>
        <?php endif; ?>

    </div>
</main>

<?php
get_footer();
