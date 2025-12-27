<?php
/**
 * Cart Page - Classic Table Layout for Ashion Template
 * Columns: Image | Name | Quantity | Total | Actions
 */

defined( 'ABSPATH' ) || exit;

get_template_part('template-parts/breadcrumb'); 

do_action( 'woocommerce_before_cart' ); ?>

<section class="shop-cart spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                    <div class="shop__cart__table">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Product Image', 'woocommerce' ); ?></th>
                                    <th><?php esc_html_e( 'Product Name', 'woocommerce' ); ?></th>
                                    <th><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></th>
                                    <th><?php esc_html_e( 'Total', 'woocommerce' ); ?></th>
                                    <th><?php esc_html_e( 'Actions', 'woocommerce' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php do_action( 'woocommerce_before_cart_contents' ); ?>

                                <?php
                                foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                                    $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                                    $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                                    if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) {
                                        $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                                        ?>
                                        
                                        <tr class="woocommerce-cart-form__cart-item">
                                            
                                            <td class="cart__product__image" style="width: 150px;">
                                                <?php echo apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image('thumbnail'), $cart_item, $cart_item_key ); ?>
                                            </td>

                                            <td class="cart__product__name">
                                                <h6>
                                                    <?php
                                                    if ( ! $product_permalink ) {
                                                        echo wp_kses_post( $_product->get_name() );
                                                    } else {
                                                        echo wp_kses_post( sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ) );
                                                    }
                                                    ?>
                                                </h6>
                                            </td>

                                            <td class="cart__quantity">
                                                <div class="pro-qty">
                                                    <?php
                                                    echo woocommerce_quantity_input( array(
                                                        'input_name'   => "cart[{$cart_item_key}][qty]",
                                                        'input_value'  => $cart_item['quantity'],
                                                        'min_value'    => 1,
                                                        'max_value'    => $_product->get_max_purchase_quantity(),
                                                    ), $_product, false );
                                                    ?>
                                                </div>
                                            </td>

                                            <td class="cart__total">
                                                <?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?>
                                            </td>

                                            <td class="cart__actions">
                                                <a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" class="cart-remove">
                                                    <span class="icon_close"></span>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>

                                <?php do_action( 'woocommerce_cart_contents' ); ?>

                                <tr>
                                    <td colspan="5" class="cart__btn">
                                        <div class="row align-items-center">
                                            <div class="col-lg-6 col-md-6 col-sm-6">
                                                <div class="continue__btn w-50">
                                                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="bg-dark text-white fw-bold py-2 px-4">
                                                        <?php esc_html_e( 'Continue Shopping', 'woocommerce' ); ?>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 text-right">
                                                <button type="submit" class="site-btn update-btn bg-danger text-white fw-bold" name="update_cart" value="Update cart">
                                                    <span class="icon_loading"></span> <?php esc_html_e( 'Update cart', 'woocommerce' ); ?>
                                                </button>
                                                <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php do_action( 'woocommerce_after_cart_contents' ); ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <?php if ( wc_coupons_enabled() ) { ?>
                    <div class="">
                        <h6><?php esc_html_e( 'Discount codes', 'woocommerce' ); ?></h6>
                        <form action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                            <input type="text" name="coupon_code" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>">
                            <button type="submit" class="site-btn" name="apply_coupon"><?php esc_html_e( 'Apply', 'woocommerce' ); ?></button>
                        </form>
                    </div>
                <?php } ?> 
            </div>
            <div class="col-lg-4 offset-lg-2">
                <div class="cart__total__procced bg-light p-3 my-3">
                    <h6 class="py-3 fs-2 fw-bolder"><?php esc_html_e( 'Cart total', 'woocommerce' ); ?></h6>
                    <ul class="list-unstyled">
                        <li class="p-1 pb-1">Subtotal <span>: <?php wc_cart_totals_subtotal_html(); ?></span></li>
                        <li class="pb-3">Total <span>: <?php wc_cart_totals_order_total_html(); ?></span></li>
                    </ul>
                    <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="primary-btn"><?php esc_html_e( 'Proceed to checkout', 'woocommerce' ); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php do_action( 'woocommerce_after_cart' ); ?>
<?php get_template_part('template-parts/instagram'); ?>