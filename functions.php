<?php
/**
 * NeelixberliN Theme Functions and Definitions
 * @package NeelixberliN
 * @version 4.0.0 (Final & Complete Version)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Theme-Konstanten
define( 'NEELIXBERLIN_VERSION', '4.0.0' );
define( 'NEELIXBERLIN_THEME_URI', get_template_directory_uri() );
define( 'NEELIXBERLIN_THEME_DIR', get_template_directory() );

/**
 * --------------------------------------------------------------------------
 * Theme Setup
 * --------------------------------------------------------------------------
 */
function neelixberlin_theme_setup() {
	load_theme_textdomain( 'neelixberlin', NEELIXBERLIN_THEME_DIR . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 100, 'width' => 400, 'flex-height' => true, 'flex-width'  => true ) );
    add_theme_support('custom-background');
	add_theme_support( 'post-formats', array( 'aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles');

	register_nav_menus( array(
		'primary' => esc_html__( 'Primäre Navigation', 'neelixberlin' ),
		'footer'  => esc_html__( 'Footer Navigation', 'neelixberlin' ),
        'social'  => __('Social Media Links', 'neelixberlin'),
	) );

    add_image_size('neelixberlin-featured', 1200, 600, true);
    add_image_size('neelixberlin-thumbnail', 400, 300, true);
    add_image_size('neelixberlin-medium', 800, 600, true);
}
add_action( 'after_setup_theme', 'neelixberlin_theme_setup' );

/**
 * --------------------------------------------------------------------------
 * Styles und Scripts einbinden
 * --------------------------------------------------------------------------
 */
function neelixberlin_scripts() {
	wp_enqueue_style( 'neelixberlin-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'neelixberlin-style', get_stylesheet_uri(), array('neelixberlin-google-fonts'), NEELIXBERLIN_VERSION );
	
    // ENTFERNT: main.js wird nicht mehr geladen - Mobile Navigation ist jetzt in footer.php
    // wp_enqueue_script( 'neelixberlin-main', NEELIXBERLIN_THEME_URI . '/assets/js/main.js', array( 'jquery' ), NEELIXBERLIN_VERSION, true );
    
    if ( is_single() ) {
        wp_enqueue_script('neelixberlin-social', NEELIXBERLIN_THEME_URI . '/assets/js/social-share.js', array('jquery'), NEELIXBERLIN_VERSION, true);
        wp_localize_script('neelixberlin-social', 'neelixberlin_ajax', array(
            'strings'  => array(
                'copied'      => __('Link kopiert!', 'neelixberlin'),
                'copy_failed' => __('Kopieren fehlgeschlagen', 'neelixberlin'),
            )
        ));
    }

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'neelixberlin_scripts' );

/**
 * --------------------------------------------------------------------------
 * Widget-Bereiche
 * --------------------------------------------------------------------------
 */
function neelixberlin_widgets_init() {
    register_sidebar(array('name'=> __('Hauptsidebar', 'neelixberlin'),'id'=> 'sidebar-1','before_widget' => '<div id="%1$s" class="widget %2$s">','after_widget'  => '</div>','before_title'  => '<h3 class="widget-title">','after_title'   => '</h3>'));
    register_sidebar(array('name'=> __('Footer Widget 1', 'neelixberlin'),'id'=> 'footer-1','before_widget' => '<div id="%1$s" class="footer-widget %2$s">','after_widget'  => '</div>','before_title'  => '<h3 class="footer-widget-title">','after_title'   => '</h3>'));
    register_sidebar(array('name'=> __('Footer Widget 2', 'neelixberlin'),'id'=> 'footer-2','before_widget' => '<div id="%1$s" class="footer-widget %2$s">','after_widget'  => '</div>','before_title'  => '<h3 class="footer-widget-title">','after_title'   => '</h3>'));
    register_sidebar(array('name'=> __('Footer Widget 3', 'neelixberlin'),'id'=> 'footer-3','before_widget' => '<div id="%1$s" class="footer-widget %2$s">','after_widget'  => '</div>','before_title'  => '<h3 class="footer-widget-title">','after_title'   => '</h3>'));
}
add_action( 'widgets_init', 'neelixberlin_widgets_init' );

/**
 * --------------------------------------------------------------------------
 * Template-Funktionen
 * --------------------------------------------------------------------------
 */

// Social Media Share Buttons
function neelixberlin_social_share_buttons() {
    if (!is_single()) return '';
    ob_start();
    ?>
    <div class="neelixberlin-social-share">
        <h4><?php _e('📢 Teile diesen Beitrag', 'neelixberlin'); ?></h4>
        <div class="neelixberlin-social-buttons" role="group">
            <a href="#" class="neelixberlin-social-btn facebook" data-platform="facebook" aria-label="<?php _e('Auf Facebook teilen', 'neelixberlin'); ?>"><span aria-hidden="true">📘</span> <span>Facebook</span></a>
            <a href="#" class="neelixberlin-social-btn twitter" data-platform="twitter" aria-label="<?php _e('Auf Twitter teilen', 'neelixberlin'); ?>"><span aria-hidden="true">🐦</span> <span>Twitter</span></a>
            <a href="#" class="neelixberlin-social-btn linkedin" data-platform="linkedin" aria-label="<?php _e('Auf LinkedIn teilen', 'neelixberlin'); ?>"><span aria-hidden="true">💼</span> <span>LinkedIn</span></a>
            <a href="#" class="neelixberlin-social-btn whatsapp" data-platform="whatsapp" aria-label="<?php _e('Per WhatsApp teilen', 'neelixberlin'); ?>"><span aria-hidden="true">💬</span> <span>WhatsApp</span></a>
            <a href="#" class="neelixberlin-social-btn copy-link" data-platform="copy" aria-label="<?php _e('Link kopieren', 'neelixberlin'); ?>"><span aria-hidden="true">🔗</span> <span>Kopieren</span></a>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_filter('the_content', function($content) {
    if (is_single() && in_the_loop() && is_main_query()) {
        return $content . neelixberlin_social_share_buttons();
    }
    return $content;
});

// Breadcrumbs
function neelixberlin_breadcrumbs() {
    if (is_home() || is_front_page()) return;
    echo '<div class="breadcrumbs" role="navigation">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . __('Startseite', 'neelixberlin') . '</a>';
    if (is_category() || is_single()) {
        echo ' &rsaquo; ';
        the_category(' &bull; ');
        if (is_single()) {
            echo ' &rsaquo; <span>' . get_the_title() . '</span>';
        }
    } elseif (is_page()) {
        echo ' &rsaquo; <span>' . get_the_title() . '</span>';
    } elseif (is_search()) {
        echo ' &rsaquo; <span>' . __('Suchergebnisse für', 'neelixberlin') . ' "' . get_search_query() . '"</span>';
    }
    echo '</div>';
}

// Post Tags
function neelixberlin_post_tags() {
    $tags = get_the_tags();
    if (!$tags) return;
    echo '<div class="post-tags"><h4>' . __('Schlagwörter', 'neelixberlin') . '</h4><div class="tag-list">';
    foreach ($tags as $tag) {
        echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" rel="tag">' . esc_html($tag->name) . '</a>';
    }
    echo '</div></div>';
}

// Kommentar-Layout
function neelixberlin_comment($comment, $args, $depth) {
    $tag = ($args['style'] === 'div') ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('comment'); ?>>
        <div class="comment-body">
            <div class="comment-author vcard"><?php echo get_avatar($comment, 60); ?></div>
            <div class="comment-text">
                <div class="comment-meta">
                    <b class="fn"><?php comment_author_link(); ?></b>
                    <time datetime="<?php comment_time('c'); ?>"><?php comment_date(); ?> um <?php comment_time(); ?></time>
                    <?php edit_comment_link(__('Bearbeiten'), ' | ', ''); ?>
                </div>
                <?php if ($comment->comment_approved == '0') : ?>
                    <p class="comment-awaiting-moderation"><?php _e('Dein Kommentar wartet auf Freischaltung.', 'neelixberlin'); ?></p>
                <?php endif; ?>
                <?php comment_text(); ?>
                <div class="reply"><?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?></div>
            </div>
        </div>
    <?php
}

/**
 * --------------------------------------------------------------------------
 * Filter und Aktionen
 * --------------------------------------------------------------------------
 */
add_filter('excerpt_length', function($length) { return 25; });
add_filter('excerpt_more', function($more) { return '...'; });

function neelixberlin_body_classes($classes) {
    if (is_active_sidebar('sidebar-1')) $classes[] = 'has-sidebar';
    if (wp_is_mobile()) $classes[] = 'is-mobile';
    return $classes;
}
add_filter('body_class', 'neelixberlin_body_classes');

/**
 * --------------------------------------------------------------------------
 * Custom Post Types (Testimonials, FAQ)
 * --------------------------------------------------------------------------
 */
function neelixberlin_custom_post_types() {
    register_post_type('testimonial', array('labels' => array('name' => __('Testimonials'), 'singular_name' => __('Testimonial')), 'public' => true, 'has_archive' => true, 'supports' => array('title', 'editor', 'thumbnail'), 'menu_icon' => 'dashicons-format-quote'));
    register_post_type('faq', array('labels' => array('name' => __('FAQs'), 'singular_name' => __('FAQ')), 'public' => true, 'has_archive' => true, 'supports' => array('title', 'editor'), 'menu_icon' => 'dashicons-editor-help'));
}
add_action('init', 'neelixberlin_custom_post_types');

/**
 * --------------------------------------------------------------------------
 * SEO, Performance & Sicherheit
 * --------------------------------------------------------------------------
 */
function neelixberlin_schema_markup() {
    if (!is_single()) return;
    $schema = array('@context' => 'https://schema.org', '@type' => 'Article', 'headline' => get_the_title(), 'author' => array('@type' => 'Person', 'name' => get_the_author()), 'datePublished' => get_the_date('c'), 'dateModified' => get_the_modified_date('c'));
    if (has_post_thumbnail()) $schema['image'] = get_the_post_thumbnail_url(get_the_ID(), 'large');
    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>';
}
add_action('wp_head', 'neelixberlin_schema_markup');

function neelixberlin_performance_optimizations() {
    echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
}
add_action('wp_head', 'neelixberlin_performance_optimizations', 1);

function neelixberlin_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
    }
}
add_action('send_headers', 'neelixberlin_security_headers');

/**
 * --------------------------------------------------------------------------
 * Theme Customizer
 * --------------------------------------------------------------------------
 */
function neelixberlin_customize_register($wp_customize) {
    $wp_customize->add_section('neelixberlin_social', array('title' => __('Social Media', 'neelixberlin'), 'priority' => 30));
    $socials = ['facebook', 'twitter', 'linkedin'];
    foreach ($socials as $social) {
        $wp_customize->add_setting("neelixberlin_{$social}", array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
        $wp_customize->add_control("neelixberlin_{$social}", array('label' => ucfirst($social) . ' URL', 'section' => 'neelixberlin_social', 'type' => 'url'));
    }
}
add_action('customize_register', 'neelixberlin_customize_register');