<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 */

defined( 'ABSPATH' ) || exit;

global $product;

// التأكد من وجود المنتج وصلاحية ظهوره
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$label = '';
if ( ! $product->is_in_stock() ) {
    $label = '<div class="label stockout">out of stock</div>';
} elseif ( $product->is_on_sale() ) {
    $label = '<div class="label sale">Sale</div>';
} else {
    $new_days = 7; 
    $post_date = get_the_date( 'U' );
    if ( ( time() - $post_date ) < ( $new_days * DAY_IN_SECONDS ) ) {
        $label = '<div class="label new">New</div>';
    }
}
?>

<div <?php wc_product_class( 'col-lg-4 col-md-6 col-sm-6', $product ); ?>>
    <div class="product__item">
        <?php
        $image_url = get_the_post_thumbnail_url( $product->get_id(), 'medium' );
        $full_image_url = get_the_post_thumbnail_url( $product->get_id(), 'full' );
        ?>
        
        <div class="product__item__pic set-bg" data-setbg="<?php echo esc_url( $image_url ); ?>">
            <?php echo $label; ?>
            
            <ul class="product__hover">
                <li>
                    <a href="<?php echo esc_url( $full_image_url ); ?>" class="image-popup">
                        <span class="arrow_expand"></span>
                    </a>
                </li>
                
                <li>
                    <?php
                    if ( function_exists( 'do_shortcode' ) ) {
                        echo do_shortcode( '[yith_wcwl_add_to_wishlist label=""]' );
                    }
                    ?>
                </li>
                
                <li>
                    <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" 
                       data-quantity="1" 
                       class="add_to_cart_button ajax_add_to_cart" 
                       data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" 
                       data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" 
                       aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>">
                        <span class="icon_bag_alt"></span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="product__item__text">
            <h6><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
            
            <div class="rating">
                <?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
            </div>
            
            <div class="product__price">
                <?php echo $product->get_price_html(); ?>
            </div>
        </div>
    </div>
</div>