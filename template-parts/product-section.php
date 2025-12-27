<!-- Product Section Begin -->
<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <div class="section-title">
                    <h4>New product</h4>
                </div>
            </div>
            <div class="col-lg-8 col-md-8">
                <ul class="filter__controls">
                    <li class="active" data-filter="*">All</li>
                    <?php
                    $terms = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => true,
                    ));
                    foreach ($terms as $term) {
                        echo '<li data-filter=".' . esc_attr(strtolower($term->slug)) . '">' . esc_html($term->name) . '</li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
        <div class="row property__gallery">
            <?php
            // Query آخر 8 منتجات
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 8,
                'post_status' => 'publish',
            );
            $loop = new WP_Query($args);

            if ($loop->have_posts()) :
                while ($loop->have_posts()) : $loop->the_post();
                    global $product;
                    $classes = '';
                    $cats = wp_get_post_terms(get_the_ID(), 'product_cat');
                    foreach ($cats as $cat) {
                        $classes .= ' ' . strtolower($cat->slug);
                    }

                    // Labels
                    $label = '';
                    if (!$product->is_in_stock()) {
                        $label = '<div class="label stockout">out of stock</div>';
                    } elseif ($product->is_on_sale()) {
                        $label = '<div class="label sale">Sale</div>';
                    } else {
                        $new_days = 7;
                        $post_date = get_the_date('U');
                        if ((time() - $post_date) < ($new_days * DAY_IN_SECONDS)) {
                            $label = '<div class="label new">New</div>';
                        }
                    }
            ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mix<?php echo esc_attr($classes); ?>">
                        <div class="product__item">
                            <div class="product__item__pic set-bg" data-setbg="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>">
                                <?php echo $label; ?>
                                <ul class="product__hover">
                                    <li>
                                        <a href="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" class="image-popup">
                                            <span class="arrow_expand"></span>
                                        </a>
                                    </li>
                                    <li>
                                        <?php
                                        if (function_exists('do_shortcode')) {
                                            echo do_shortcode('[yith_wcwl_add_to_wishlist label=""]');
                                        }
                                        ?>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                                            data-quantity="1"
                                            class="add_to_cart_button ajax_add_to_cart"
                                            data-product_id="<?php echo esc_attr($product->get_id()); ?>"
                                            data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                                            aria-label="<?php echo esc_attr($product->add_to_cart_description()); ?>">
                                            <span class="icon_bag_alt"></span>
                                        </a>
                                    </li>

                                </ul>

                            </div>
                            <div class="product__item__text">
                                <h6><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                                <div class="rating">
                                    <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                                </div>
                                <div class="product__price"><?php echo $product->get_price_html(); ?></div>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>
<!-- Product Section End -->