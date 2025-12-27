<?php
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );
?>

<section class="checkout spad">
    <div class="container">
        <form name="checkout" method="post"
              class="checkout woocommerce-checkout"
              action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
              enctype="multipart/form-data">

            <div class="row">

                <!-- LEFT -->
                <div class="col-lg-8">
                    <div class="checkout__form">
                        <h4><?php esc_html_e( 'Billing details', 'woocommerce' ); ?></h4>

                        <?php do_action( 'woocommerce_checkout_billing' ); ?>
                        <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="col-lg-4">
                    <div class="checkout__order">
                        <h4><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h4>

                        <div id="order_review" class="woocommerce-checkout-review-order">
                            <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</section>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
