<?php
/**
 * WooCommerce Compatibility File
 *
 * @link https://woocommerce.com/
 * @package EC-ashion
 */

/**
 * 1. إعدادات دعم ووكومرس في القالب
 */
function ec_ashion_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 150,
			'single_image_width'    => 300,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 1,
				'max_columns'     => 6,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'ec_ashion_woocommerce_setup' );

/**
 * 2. استدعاء ملفات الستاين والسكربت
 */
function ec_ashion_woocommerce_scripts() {
	wp_enqueue_style( 'ec-ashion-woocommerce-style', get_template_directory_uri() . '/woocommerce.css', array(), _S_VERSION );

	$font_path   = WC()->plugin_url() . '/assets/fonts/';
	$inline_font = '@font-face {
			font-family: "star";
			src: url("' . $font_path . 'star.eot");
			src: url("' . $font_path . 'star.eot?#iefix") format("embedded-opentype"),
				url("' . $font_path . 'star.woff") format("woff"),
				url("' . $font_path . 'star.ttf") format("truetype"),
				url("' . $font_path . 'star.svg#star") format("svg");
			font-weight: normal;
			font-style: normal;
		}';

	wp_add_inline_style( 'ec-ashion-woocommerce-style', $inline_font );
}
add_action( 'wp_enqueue_scripts', 'ec_ashion_woocommerce_scripts' );

// تعطيل ستايلات ووكومرس الافتراضية
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// إضافة كلاس ووكومرس للـ Body
function ec_ashion_woocommerce_active_body_class( $classes ) {
	$classes[] = 'woocommerce-active';
	return $classes;
}
add_filter( 'body_class', 'ec_ashion_woocommerce_active_body_class' );

/**
 * 3. حذف العنوان والـ Breadcrumb الافتراضي
 */
// حذف عنوان الصفحة (الذي يظهر بشكل Shop كبير)
add_filter( 'woocommerce_show_page_title', '__return_false' ); 

// حذف الـ Breadcrumb الافتراضي الخاص بووكومرس
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * 4. إضافة الـ Breadcrumb الجديد (تصميمك الخاص)
 */
function ec_ashion_custom_breadcrumb() {
    ?>
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__links">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <i class="fa fa-home"></i> <?php esc_html_e('Home', 'ec-ashion'); ?>
                        </a>

                        <?php if ( is_shop() ) : ?>
                            <span><?php esc_html_e('Shop', 'ec-ashion'); ?></span>

                        <?php elseif ( is_product_category() ) : ?>
                            <span><?php single_cat_title(); ?></span>

                        <?php elseif ( is_product() ) : ?>
                            <span><?php the_title(); ?></span>

                        <?php elseif ( is_search() ) : ?>
                            <span><?php printf( esc_html__('Search Results for: %s', 'ec-ashion'), get_search_query() ); ?></span>

                        <?php elseif ( is_page() ) : ?>
                            <span><?php the_title(); ?></span>

                        <?php elseif ( is_single() ) : ?>
                            <span><?php the_title(); ?></span>

                        <?php elseif ( is_archive() ) : ?>
                            <span><?php the_archive_title(); ?></span>

                        <?php elseif ( is_404() ) : ?>
                            <span><?php esc_html_e('Page Not Found', 'ec-ashion'); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_before_main_content', 'ec_ashion_custom_breadcrumb', 5 );

/**
 * 5. تخصيص الـ Wrapper (السايد بار وتنسيق الصفحات)
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function ec_ashion_woocommerce_wrapper_before() {
    ?>
    <section class="shop spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="shop__sidebar"> <?php get_sidebar(); ?>
                    </div>
                </div>
                <div class="col-lg-9 col-md-9">
                    <?php
}
add_action( 'woocommerce_before_main_content', 'ec_ashion_woocommerce_wrapper_before', 10 );

function ec_ashion_woocommerce_wrapper_after() {
    ?>
                    </div> </div> </div> </div> </section>
    <?php
}
add_action( 'woocommerce_after_main_content', 'ec_ashion_woocommerce_wrapper_after', 10 );

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// 2. استبدال حاوية المنتجات الافتراضية <ul> بـ <div class="row"> لتناسب بوتستراب
add_filter( 'woocommerce_product_loop_start', function() {
    return '<div class="row">'; 
});
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
// 3. استبدال إغلاق الحاوية </ul> بـ </div>
add_filter( 'woocommerce_product_loop_end', function() {
    return '</div>';
});

/**
 * 7. وظائف السلة (Cart) في الهيدر
 */
if ( ! function_exists( 'ec_ashion_woocommerce_cart_link_fragment' ) ) {
	function ec_ashion_woocommerce_cart_link_fragment( $fragments ) {
		ob_start();
		ec_ashion_woocommerce_cart_link();
		$fragments['a.cart-contents'] = ob_get_clean();
		return $fragments;
	}
}
add_filter( 'woocommerce_add_to_cart_fragments', 'ec_ashion_woocommerce_cart_link_fragment' );

if ( ! function_exists( 'ec_ashion_woocommerce_cart_link' ) ) {
	function ec_ashion_woocommerce_cart_link() {
		?>
		<a class="cart-contents" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View your shopping cart', 'ec-ashion' ); ?>">
            <span class="icon_bag_alt"></span>
            <div class="tip"><?php echo WC()->cart->get_cart_contents_count(); ?></div>
		</a>
		<?php
	}
}

if ( ! function_exists( 'ec_ashion_woocommerce_header_cart' ) ) {
	function ec_ashion_woocommerce_header_cart() {
		if ( is_cart() ) {
			$class = 'current-menu-item';
		} else {
			$class = '';
		}
		?>
		<ul id="site-header-cart" class="site-header-cart">
			<li class="<?php echo esc_attr( $class ); ?>">
				<?php ec_ashion_woocommerce_cart_link(); ?>
			</li>
			<li>
				<?php
				$instance = array( 'title' => '' );
				the_widget( 'WC_Widget_Cart', $instance );
				?>
			</li>
		</ul>
		<?php
	}
}

/**
 * تخصيص الـ Pagination 
 */
add_filter('woocommerce_pagination_args', 'custom_woocommerce_pagination_args');
function custom_woocommerce_pagination_args($args) {
    
    $args['prev_text'] = '<i class="fa fa-angle-left"></i>';
    $args['next_text'] = '<i class="fa fa-angle-right"></i>';
    $args['type']      = 'list'; 
    return $args;
}

/**
 *
 */
add_filter( 'woocommerce_add_error', 'custom_wc_error_message' );
add_filter( 'woocommerce_add_message', 'custom_wc_success_message' );
add_filter( 'woocommerce_add_notice', 'custom_wc_info_message' );
// ضمان عدم تكرار التعريفات
if ( ! function_exists( 'ec_ashion_custom_wc_messages' ) ) {
    // استبدال رسائل وووكومرس بإشعارات Toast مخصصة
    add_filter( 'woocommerce_add_error', 'custom_wc_error_message' );
    add_filter( 'woocommerce_add_message', 'custom_wc_success_message' );
    add_filter( 'woocommerce_add_notice', 'custom_wc_info_message' );

    function custom_wc_error_message( $message ) {
        return '
            <div class="custom-wc-toast toast-danger" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-inner d-flex">
                    <div class="toast-icon"><i class="fa fa-exclamation-triangle"></i></div>
                    <div class="toast-body">' . wp_kses_post( $message ) . '</div>
                    <button type="button" class="toast-close" aria-label="Close">&times;</button>
                </div>
            </div>
        ';
    }

    function custom_wc_success_message( $message ) {
        return '
            <div class="custom-wc-toast toast-success" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-inner d-flex">
                    <div class="toast-icon"><i class="fa fa-check-circle"></i></div>
                    <div class="toast-body">' . wp_kses_post( $message ) . '</div>
                    <button type="button" class="toast-close" aria-label="Close">&times;</button>
                </div>
            </div>
        ';
    }

    function custom_wc_info_message( $message ) {
        return '
            <div class="custom-wc-toast toast-info" role="alert" aria-live="polite" aria-atomic="true">
                <div class="toast-inner d-flex">
                    <div class="toast-icon"><i class="fa fa-info-circle"></i></div>
                    <div class="toast-body">' . wp_kses_post( $message ) . '</div>
                    <button type="button" class="toast-close" aria-label="Close">&times;</button>
                </div>
            </div>
        ';
    }
}

/**
 * إجبار ووكومرس على استخدام صفحة السلة الكلاسيكية
 */
add_filter( 'woocommerce_is_checkout', function( $is_checkout ) {
    if ( is_page( 'cart' ) ) {
        return false; // يمنع معاملة الصفحة كصفحة بلوكات حديثة في بعض الحالات
    }
    return $is_checkout;
});

// هذا الكود يمنع ووكومرس من تحميل ستايلات البلوكات التي قد تتعارض مع ستايل قالبك
add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'wc-blocks-style' );
}, 100 );

// 3. حذف رابط "Edit" الذي يظهر للمديرين في نهاية الصفحة
add_filter( 'edit_post_link', '__return_false' );
