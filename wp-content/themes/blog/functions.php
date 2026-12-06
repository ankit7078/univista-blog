<?php
/**
 * Minimal Blog Theme Functions and Definitions
 *
 * @package Minimal_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'MINIMAL_BLOG_VERSION', '1.0.2' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function minimal_blog_setup() {
    // Make theme available for translation.
    load_theme_textdomain( 'minimal-blog', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 800, 480, false );
    add_image_size( 'minimal-blog-card', 640, 400, false );
    add_image_size( 'minimal-blog-single', 1200, 800, false );

    // Register navigation menus.
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'minimal-blog' ),
        'footer'  => esc_html__( 'Footer Menu', 'minimal-blog' ),
    ) );

    // Switch default core markup for search form, comment form, etc. to HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Support custom logo.
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Responsive embedded content (YouTube, Vimeo, etc.).
    add_theme_support( 'responsive-embeds' );

    // Align wide support for block editor.
    add_theme_support( 'align-wide' );
}
add_action( 'after_setup_theme', 'minimal_blog_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function minimal_blog_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'minimal_blog_content_width', 840 );
}
add_action( 'after_setup_theme', 'minimal_blog_content_width', 0 );

/**
 * Register widget areas.
 */
function minimal_blog_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'minimal-blog' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'minimal-blog' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer 1', 'minimal-blog' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Footer column 1 widget area.', 'minimal-blog' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer 2', 'minimal-blog' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Footer column 2 widget area.', 'minimal-blog' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer 3', 'minimal-blog' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Footer column 3 widget area.', 'minimal-blog' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'minimal_blog_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function minimal_blog_scripts() {
    // Google Fonts (Open Sans, Outfit & Plus Jakarta Sans)
    wp_enqueue_style(
        'minimal-blog-fonts',
        'https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
        array(),
        null
    );

    // Font Awesome 6 Icons
    wp_enqueue_style(
        'font-awesome-6',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // Main stylesheet
    wp_enqueue_style(
        'minimal-blog-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        MINIMAL_BLOG_VERSION
    );

    // Root style.css for metadata/fallbacks
    wp_enqueue_style(
        'minimal-blog-root-style',
        get_stylesheet_uri(),
        array( 'minimal-blog-style' ),
        MINIMAL_BLOG_VERSION
    );

    // Main theme javascript
    wp_enqueue_script(
        'minimal-blog-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        MINIMAL_BLOG_VERSION,
        true
    );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'minimal_blog_scripts' );

/**
 * Calculate estimated reading time for a post.
 */
function minimal_blog_reading_time() {
    $content = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( strip_tags( $content ) );
    $reading_time = ceil( $word_count / 200 );
    return max( 1, $reading_time );
}

/**
 * Custom excerpt length.
 */
function minimal_blog_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'minimal_blog_excerpt_length', 999 );

/**
 * Custom excerpt more string.
 */
function minimal_blog_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'minimal_blog_excerpt_more' );

/**
 * Display pagination with numbers and modern arrows.
 */
function minimal_blog_pagination() {
    the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => '<span class="nav-arrow">&larr;</span> ' . esc_html__( 'Previous', 'minimal-blog' ),
        'next_text' => esc_html__( 'Next', 'minimal-blog' ) . ' <span class="nav-arrow">&rarr;</span>',
    ) );
}

/**
 * Get category badge helper.
 */
function minimal_blog_category_badge() {
    $categories = get_the_category();
    if ( ! empty( $categories ) ) {
        $first_cat = $categories[0];
        return sprintf(
            '<a href="%1$s" class="category-badge">%2$s</a>',
            esc_url( get_category_link( $first_cat->term_id ) ),
            esc_html( $first_cat->name )
        );
    }
    return '';
}

/**
 * Add special classes to navigation menu items (e.g. Trending Courses pill).
 */
function minimal_blog_nav_menu_css_class( $classes, $item, $args, $depth = 0 ) {
    if ( ! empty( $item->title ) && strcasecmp( trim( $item->title ), 'Trending Courses' ) === 0 ) {
        $classes[] = 'menu-item-trending';
    }
    return $classes;
}
add_filter( 'nav_menu_css_class', 'minimal_blog_nav_menu_css_class', 10, 4 );

/**
 * Add dropdown chevron icon to primary menu items that have children.
 */
function minimal_blog_nav_menu_dropdown_icon( $item_output, $item, $depth, $args ) {
    if ( ( ! empty( $args->theme_location ) && 'primary' === $args->theme_location ) || ( ! empty( $args->menu_id ) && 'primary-menu' === $args->menu_id ) ) {
        if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
            $chevron = '<svg class="dropdown-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            if ( false !== strpos( $item_output, '</a>' ) ) {
                $item_output = preg_replace( '/(<\/a>)/i', ' ' . $chevron . '$1', $item_output, 1 );
            }
        }
    }
    return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'minimal_blog_nav_menu_dropdown_icon', 10, 4 );

/**
 * FAQ Accordion Shortcodes for Blog Posts
 *
 * Usage in Gutenberg / Classic Editor:
 * [faq_accordion title="Frequently Asked Questions"]
 *     [faq question="Is an Online MBA recognized by employers?"]Yes, UGC-DEB approved online MBAs are recognized...[/faq]
 *     [faq question="What is the course duration?"]The program duration is 2 years (4 semesters)...[/faq]
 * [/faq_accordion]
 */
function minimal_blog_faq_accordion_shortcode( $atts, $content = null ) {
    $atts = shortcode_atts( array(
        'title' => esc_html__( 'Frequently Asked Questions', 'minimal-blog' ),
    ), $atts, 'faq_accordion' );

    $output = '<section class="blog-faq-section" itemscope itemtype="https://schema.org/FAQPage">';
    if ( ! empty( $atts['title'] ) ) {
        $output .= '<h3 class="faq-section-title"><i class="fa-solid fa-circle-question" aria-hidden="true"></i> ' . esc_html( $atts['title'] ) . '</h3>';
    }
    $output .= '<div class="faq-accordion">';
    $output .= do_shortcode( $content );
    $output .= '</div>';
    $output .= '</section>';

    return $output;
}
add_shortcode( 'faq_accordion', 'minimal_blog_faq_accordion_shortcode' );
add_shortcode( 'faqs', 'minimal_blog_faq_accordion_shortcode' );

function minimal_blog_faq_item_shortcode( $atts, $content = null ) {
    $atts = shortcode_atts( array(
        'question' => '',
        'open'     => 'false',
    ), $atts, 'faq_item' );

    $is_open = filter_var( $atts['open'], FILTER_VALIDATE_BOOLEAN );
    $open_attr = $is_open ? ' open' : '';
    $item_class = 'faq-item' . ( $is_open ? ' is-open' : '' );

    $output = '<details class="' . esc_attr( $item_class ) . '"' . $open_attr . ' itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">';
    $output .= '<summary class="faq-question">';
    $output .= '<span class="faq-question-text" itemprop="name">' . esc_html( $atts['question'] ) . '</span>';
    $output .= '<span class="faq-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>';
    $output .= '</summary>';
    $output .= '<div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">';
    $output .= '<div class="faq-answer-inner" itemprop="text">';
    $output .= wpautop( do_shortcode( $content ) );
    $output .= '</div>';
    $output .= '</div>';
    $output .= '</details>';

    return $output;
}
add_shortcode( 'faq_item', 'minimal_blog_faq_item_shortcode' );
add_shortcode( 'faq', 'minimal_blog_faq_item_shortcode' );

/**
 * ============================================================================
 * Post FAQs Meta Box (Direct Question & Answer Inputs in WordPress Post Editor)
 * ============================================================================
 */

/**
 * Register "Post FAQs" Meta Box for blog posts.
 */
function minimal_blog_add_faqs_meta_box() {
    add_meta_box(
        'minimal_blog_post_faqs',
        __( 'Post FAQs', 'minimal-blog' ),
        'minimal_blog_render_faqs_meta_box',
        'post',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'minimal_blog_add_faqs_meta_box' );

/**
 * Render the Meta Box in Post Editor.
 */
function minimal_blog_render_faqs_meta_box( $post ) {
    wp_nonce_field( 'minimal_blog_save_faqs', 'minimal_blog_faqs_nonce' );
    $faqs = get_post_meta( $post->ID, '_blog_faqs', true );

    // If empty or not an array, show 1 empty row by default
    if ( empty( $faqs ) || ! is_array( $faqs ) ) {
        $faqs = array(
            array(
                'question' => '',
                'answer'   => '',
            ),
        );
    }
    ?>
    <style>
        .faq-meta-wrap {
            margin: 6px 0 10px;
            font-family: inherit;
        }
        .faq-meta-rows {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .faq-meta-item {
            background: #ffffff;
            border: 1px solid #dcdcde;
            border-radius: 6px;
            padding: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
            transition: border-color 0.2s ease;
        }
        .faq-meta-item:focus-within {
            border-color: #00B8D1;
        }
        .faq-meta-field {
            margin-bottom: 12px;
        }
        .faq-meta-label {
            display: block;
            font-weight: 600;
            color: #3c434a;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .faq-meta-input {
            width: 100% !important;
            padding: 8px 12px !important;
            border: 1px solid #8c8f94 !important;
            border-radius: 4px !important;
            font-size: 14px !important;
            line-height: 1.4 !important;
            box-sizing: border-box !important;
        }
        .faq-meta-input:focus,
        .faq-meta-textarea:focus {
            border-color: #00B8D1 !important;
            box-shadow: 0 0 0 1px #00B8D1 !important;
            outline: 2px solid transparent !important;
        }
        .faq-meta-textarea {
            width: 100% !important;
            padding: 8px 12px !important;
            border: 1px solid #8c8f94 !important;
            border-radius: 4px !important;
            font-size: 14px !important;
            line-height: 1.45 !important;
            box-sizing: border-box !important;
            min-height: 90px;
            resize: vertical;
        }
        .faq-meta-item-footer {
            display: flex;
            justify-content: flex-start;
            padding-top: 4px;
        }
        .faq-meta-btn-remove {
            background: #ffffff !important;
            border: 1px solid #2271b1 !important;
            color: #2271b1 !important;
            padding: 4px 14px !important;
            border-radius: 4px !important;
            font-size: 13px !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
        }
        .faq-meta-btn-remove:hover {
            background: #f0f6fc !important;
            border-color: #d63638 !important;
            color: #d63638 !important;
        }
        .faq-meta-footer {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .faq-meta-btn-add {
            background: #2271b1 !important;
            border-color: #2271b1 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 13px !important;
            padding: 6px 16px !important;
            border-radius: 4px !important;
            cursor: pointer !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        .faq-meta-btn-add:hover {
            background: #135e96 !important;
            border-color: #135e96 !important;
        }
    </style>

    <div class="faq-meta-wrap">
        <div id="faq-meta-rows-container" class="faq-meta-rows">
            <?php foreach ( $faqs as $index => $faq ) : ?>
                <div class="faq-meta-item" data-index="<?php echo esc_attr( $index ); ?>">
                    <div class="faq-meta-field">
                        <label class="faq-meta-label"><?php esc_html_e( 'Question', 'minimal-blog' ); ?></label>
                        <input type="text"
                               name="blog_faqs[<?php echo esc_attr( $index ); ?>][question]"
                               class="faq-meta-input"
                               value="<?php echo esc_attr( $faq['question'] ?? '' ); ?>"
                               placeholder="<?php esc_attr_e( 'e.g. Is an Online MBA degree valid for jobs?', 'minimal-blog' ); ?>" />
                    </div>

                    <div class="faq-meta-field">
                        <label class="faq-meta-label"><?php esc_html_e( 'Answer', 'minimal-blog' ); ?></label>
                        <textarea name="blog_faqs[<?php echo esc_attr( $index ); ?>][answer]"
                                  class="faq-meta-textarea"
                                  placeholder="<?php esc_attr_e( 'Type the detailed answer here...', 'minimal-blog' ); ?>"><?php echo esc_textarea( $faq['answer'] ?? '' ); ?></textarea>
                    </div>

                    <div class="faq-meta-item-footer">
                        <button type="button" class="button faq-meta-btn-remove"><?php esc_html_e( 'Remove', 'minimal-blog' ); ?></button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="faq-meta-footer">
            <button type="button" id="faq-meta-add-btn" class="button faq-meta-btn-add">
                + <?php esc_html_e( 'Add FAQ', 'minimal-blog' ); ?>
            </button>
        </div>
    </div>

    <script>
    (function() {
        var container = document.getElementById('faq-meta-rows-container');
        var addBtn = document.getElementById('faq-meta-add-btn');
        if (!container || !addBtn) return;

        addBtn.addEventListener('click', function(e) {
            e.preventDefault();
            var uniqueId = Date.now();
            var item = document.createElement('div');
            item.className = 'faq-meta-item';
            item.setAttribute('data-index', uniqueId);
            item.innerHTML = '' +
                '<div class="faq-meta-field">' +
                    '<label class="faq-meta-label">Question</label>' +
                    '<input type="text" name="blog_faqs[' + uniqueId + '][question]" class="faq-meta-input" placeholder="e.g. What is the eligibility criteria?" />' +
                '</div>' +
                '<div class="faq-meta-field">' +
                    '<label class="faq-meta-label">Answer</label>' +
                    '<textarea name="blog_faqs[' + uniqueId + '][answer]" class="faq-meta-textarea" placeholder="Type the detailed answer here..."></textarea>' +
                '</div>' +
                '<div class="faq-meta-item-footer">' +
                    '<button type="button" class="button faq-meta-btn-remove">Remove</button>' +
                '</div>';
            container.appendChild(item);
            var input = item.querySelector('input');
            if (input) input.focus();
        });

        container.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('faq-meta-btn-remove')) {
                e.preventDefault();
                var item = e.target.closest('.faq-meta-item');
                if (item) {
                    var allItems = container.querySelectorAll('.faq-meta-item');
                    if (allItems.length === 1) {
                        // Clear fields if it is the only remaining row
                        var inp = item.querySelector('input');
                        var txt = item.querySelector('textarea');
                        if (inp) inp.value = '';
                        if (txt) txt.value = '';
                    } else {
                        item.remove();
                    }
                }
            }
        });
    })();
    </script>
    <?php
}

/**
 * Save Post FAQs Meta Box Data.
 */
function minimal_blog_save_faqs_meta_box( $post_id ) {
    // Check nonce
    if ( ! isset( $_POST['minimal_blog_faqs_nonce'] ) || ! wp_verify_nonce( $_POST['minimal_blog_faqs_nonce'], 'minimal_blog_save_faqs' ) ) {
        return;
    }

    // Check autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check permissions
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Only save for 'post' post type
    if ( get_post_type( $post_id ) !== 'post' ) {
        return;
    }

    if ( isset( $_POST['blog_faqs'] ) && is_array( $_POST['blog_faqs'] ) ) {
        $clean_faqs = array();
        foreach ( $_POST['blog_faqs'] as $faq ) {
            $question = isset( $faq['question'] ) ? sanitize_text_field( $faq['question'] ) : '';
            $answer   = isset( $faq['answer'] ) ? wp_kses_post( $faq['answer'] ) : '';

            if ( ! empty( trim( $question ) ) || ! empty( trim( $answer ) ) ) {
                $clean_faqs[] = array(
                    'question' => $question,
                    'answer'   => $answer,
                );
            }
        }

        if ( ! empty( $clean_faqs ) ) {
            update_post_meta( $post_id, '_blog_faqs', $clean_faqs );
        } else {
            delete_post_meta( $post_id, '_blog_faqs' );
        }
    } else {
        delete_post_meta( $post_id, '_blog_faqs' );
    }
}
add_action( 'save_post', 'minimal_blog_save_faqs_meta_box' );

/**
 * Display Meta Box FAQs in Single Blog Post with Schema.org markup.
 */
function minimal_blog_display_post_faqs( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    $faqs = get_post_meta( $post_id, '_blog_faqs', true );
    if ( empty( $faqs ) || ! is_array( $faqs ) ) {
        return;
    }

    // Filter valid questions
    $valid_faqs = array_filter( $faqs, function( $item ) {
        return ! empty( trim( $item['question'] ?? '' ) ) && ! empty( trim( $item['answer'] ?? '' ) );
    } );

    if ( empty( $valid_faqs ) ) {
        return;
    }

    echo '<section class="blog-faq-section" itemscope itemtype="https://schema.org/FAQPage">';
    echo '<h3 class="faq-section-title"><i class="fa-solid fa-circle-question" aria-hidden="true"></i> ' . esc_html__( 'Frequently Asked Questions', 'minimal-blog' ) . '</h3>';
    echo '<div class="faq-accordion">';

    $is_first = true;
    foreach ( $valid_faqs as $faq ) {
        $question = esc_html( $faq['question'] );
        $answer   = wpautop( wp_kses_post( $faq['answer'] ) );
        $open_attr = $is_first ? ' open' : '';
        $item_class = 'faq-item' . ( $is_first ? ' is-open' : '' );

        echo '<details class="' . esc_attr( $item_class ) . '"' . $open_attr . ' itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">';
        echo '<summary class="faq-question">';
        echo '<span class="faq-question-text" itemprop="name">' . $question . '</span>';
        echo '<span class="faq-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>';
        echo '</summary>';
        echo '<div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">';
        echo '<div class="faq-answer-inner" itemprop="text">' . $answer . '</div>';
        echo '</div>';
        echo '</details>';

        $is_first = false;
    }

    echo '</div>';
    echo '</section>';
}


