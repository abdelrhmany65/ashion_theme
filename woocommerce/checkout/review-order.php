<?php
/**
 * Review order list (Ashion style)
 */

defined( 'ABSPATH' ) || exit;
?>

<ul class="checkout__order__product">
    <li class="cart_item">
        <strong><?php esc_html_e( 'Product', 'woocommerce' ); ?></strong>
        <span><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
    </li>
    <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) : ?>
        <?php $_product = $cart_item['data']; ?>
        <li>
            <?php echo esc_html( $_product->get_name() ); ?>
            <span>
                <?php echo wc_price( $cart_item['line_total'] ); ?>
            </span>
        </li>
    <?php endforeach; ?>
</ul>

<ul class="checkout__order__total">
    <li>
        <?php esc_html_e( 'Subtotal', 'woocommerce' ); ?>
        <span><?php wc_cart_totals_subtotal_html(); ?></span>
    </li>
    <li>
        <?php esc_html_e( 'Total', 'woocommerce' ); ?>
        <span><?php wc_cart_totals_order_total_html(); ?></span>
    </li>
</ul>
