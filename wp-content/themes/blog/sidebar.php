<?php
/**
 * The Sidebar containing the main widget area
 *
 * @package Minimal_Blog
 */
?>
<aside id="secondary" class="widget-area" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'minimal-blog' ); ?>">
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
        <?php dynamic_sidebar( 'sidebar-1' ); ?>
    <?php else : ?>
        <!-- Default Fallback Widgets -->
        <section class="widget author-bio-widget">
            <?php
            // Get admin email / avatar as default
            $admin_email = get_option( 'admin_email' );
            echo get_avatar( $admin_email, 80, '', '', array( 'class' => 'author-avatar' ) );
            ?>
            <h4><?php esc_html_e( 'Welcome to Our Blog', 'minimal-blog' ); ?></h4>
            <p><?php esc_html_e( 'Writing about technology, design, ideas, and thoughtful living. Follow along for regular articles and insights.', 'minimal-blog' ); ?></p>
        </section>

        <section class="widget widget_search">
            <h3 class="widget-title"><?php esc_html_e( 'Search Articles', 'minimal-blog' ); ?></h3>
            <?php get_search_form(); ?>
        </section>

        <section class="widget widget_recent_entries">
            <h3 class="widget-title"><?php esc_html_e( 'Latest Stories', 'minimal-blog' ); ?></h3>
            <ul>
                <?php
                $recent_posts = wp_get_recent_posts( array(
                    'numberposts' => 5,
                    'post_status' => 'publish',
                ) );
                if ( ! empty( $recent_posts ) ) :
                    foreach ( $recent_posts as $post ) :
                        ?>
                        <li>
                            <a href="<?php echo esc_url( get_permalink( $post['ID'] ) ); ?>">
                                <?php echo esc_html( $post['post_title'] ); ?>
                            </a>
                        </li>
                    <?php
                    endforeach;
                    wp_reset_query();
                else :
                    echo '<li>' . esc_html__( 'No posts yet', 'minimal-blog' ) . '</li>';
                endif;
                ?>
            </ul>
        </section>

        <section class="widget widget_categories">
            <h3 class="widget-title"><?php esc_html_e( 'Categories', 'minimal-blog' ); ?></h3>
            <ul>
                <?php
                wp_list_categories( array(
                    'title_li'   => '',
                    'show_count' => true,
                ) );
                ?>
            </ul>
        </section>

        <section class="widget widget_tag_cloud">
            <h3 class="widget-title"><?php esc_html_e( 'Popular Tags', 'minimal-blog' ); ?></h3>
            <div class="tagcloud">
                <?php
                $tags = get_tags();
                if ( ! empty( $tags ) ) :
                    foreach ( $tags as $tag ) :
                        ?>
                        <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
                    <?php
                    endforeach;
                else :
                    echo '<p>' . esc_html__( 'Tags will appear here.', 'minimal-blog' ) . '</p>';
                endif;
                ?>
            </div>
        </section>
    <?php endif; ?>
</aside>
