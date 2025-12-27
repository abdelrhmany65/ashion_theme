<?php
/**
 * EC-ashion functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package EC-ashion
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function ec_ashion_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on EC-ashion, use a find and replace
		* to change 'ec-ashion' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'ec-ashion', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			
			'header' => esc_html__( 'Header Menu', 'ec-ashion' ),
			'footer' => esc_html__( 'Footer Menu', 'ec-ashion' ),

		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'ec_ashion_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'ec_ashion_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function ec_ashion_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ec_ashion_content_width', 640 );
}
add_action( 'after_setup_theme', 'ec_ashion_content_width', 0 );

/**
 * Register widget areas.
 *
 */
function ec_ashion_widgets_init() {

    // Sidebar 1
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidebar 1', 'ec-ashion' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here.', 'ec-ashion' ),
            'before_widget' => '<div id="%1$s" class="sidebar__item %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4>', 
            'after_title'   => '</h4>',
        )
    );

    // Blog Details Sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Blog Details Sidebar', 'ec-ashion' ),
        'id'            => 'blog-details-sidebar',
        'description'   => esc_html__( 'Sidebar for single blog post page', 'ec-ashion' ),
        'before_widget' => '<div id="%1$s" class="blog__sidebar__item %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="section-title"><h4>',
        'after_title'   => '</h4></div>',
    ) );

}
add_action( 'widgets_init', 'ec_ashion_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function ec_ashion_scripts() {
    // Google Fonts
    wp_enqueue_style( 'ec-ashion-cookie-font', 'https://fonts.googleapis.com/css2?family=Cookie&display=swap', array(), null );
    wp_enqueue_style( 'ec-ashion-montserrat-font', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', array(), null );

    // CSS Files
    wp_enqueue_style( 'ec-ashion-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '4.0' );
    wp_enqueue_style( 'ec-ashion-fontawesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), '4.7' );
    wp_enqueue_style( 'ec-ashion-elegant-icons', get_template_directory_uri() . '/assets/css/elegant-icons.css', array(), '1.0' );
    wp_enqueue_style( 'ec-ashion-jquery-ui', get_template_directory_uri() . '/assets/css/jquery-ui.min.css', array(), '1.12' );
    wp_enqueue_style( 'ec-ashion-magnific', get_template_directory_uri() . '/assets/css/magnific-popup.css', array(), '1.1' );
    wp_enqueue_style( 'ec-ashion-owl', get_template_directory_uri() . '/assets/css/owl.carousel.min.css', array(), '2.3' );
    wp_enqueue_style( 'ec-ashion-slicknav', get_template_directory_uri() . '/assets/css/slicknav.min.css', array(), '1.0' );
    wp_enqueue_style( 'ec-ashion-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION );

    // JS Files (jQuery already bundled with WordPress)
    wp_enqueue_script( 'ec-ashion-bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), '4.0', true );
    wp_enqueue_script( 'ec-ashion-magnific', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), '1.1', true );
    wp_enqueue_script( 'ec-ashion-jquery-ui', get_template_directory_uri() . '/assets/js/jquery-ui.min.js', array('jquery'), '1.12', true );
    wp_enqueue_script( 'ec-ashion-mixitup', get_template_directory_uri() . '/assets/js/mixitup.min.js', array('jquery'), '3.3', true );
    wp_enqueue_script( 'ec-ashion-countdown', get_template_directory_uri() . '/assets/js/jquery.countdown.min.js', array('jquery'), '2.2', true );
    wp_enqueue_script( 'ec-ashion-slicknav', get_template_directory_uri() . '/assets/js/jquery.slicknav.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'ec-ashion-owl', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), '2.3', true );
    wp_enqueue_script( 'ec-ashion-nicescroll', get_template_directory_uri() . '/assets/js/jquery.nicescroll.min.js', array('jquery'), '3.7', true );
    wp_enqueue_script( 'ec-ashion-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), _S_VERSION, true );
	wp_localize_script( 'ec-ashion-main', 'ec_ashion_vars', array('ajax_url' => admin_url( 'admin-ajax.php' )));

    // WordPress default comment-reply
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'ec_ashion_scripts' );


/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load WooCommerce compatibility file.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}
/**
 * Load Authentication and Security functions.
 */
require get_template_directory() . '/inc/auth.php';
require get_template_directory() . '/inc/Customizer/heroimage.php';
require get_template_directory() . '/inc/Customizer/banner.php';
require get_template_directory() . '/inc/Customizer/services.php';
require get_template_directory() . '/inc/Customizer/instagram.php';
require get_template_directory() . '/inc/Customizer/footer.php';
require get_template_directory() . '/inc/Customizer/search.php';
require get_template_directory() . '/inc/contact-functions.php';


add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

// AJAX handler لعدد الـ Wishlist
add_action( 'wp_ajax_ec_get_wishlist_count', 'ec_get_wishlist_count' );
add_action( 'wp_ajax_nopriv_ec_get_wishlist_count', 'ec_get_wishlist_count' );

function ec_get_wishlist_count() {
    if ( function_exists( 'yith_wcwl_count_products' ) ) {
        $count = yith_wcwl_count_products();
        wp_send_json_success( array( 'count' => intval( $count ) ) );
    } else {
        wp_send_json_error();
    }
}

function mytheme_add_woocommerce_support() {
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support' );

// استبدال نص Add to cart بأيقونة
add_filter( 'yith_wcwl_table_add_to_cart_custom_text', function() {
    return '<span class="icon_bag_alt" aria-hidden="true"></span>';
});

// استبدال أيقونة الحذف الافتراضية بنسخة من الفونت
add_filter( 'yith_wcwl_remove_icon', function() {
    return '<span class="icon_trash" aria-hidden="true"></span>';
});

