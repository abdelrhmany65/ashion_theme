<?php
/* Template Name: Custom Wishlist */
get_header();
get_template_part('template-parts/breadcrumb');
?>

<section class="shop-cart spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop__cart__table wishlist-table-wrapper">
                    <?php echo do_shortcode('[yith_wcwl_wishlist]'); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_template_part('template-parts/instagram');
get_footer();