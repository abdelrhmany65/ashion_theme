<!-- Breadcrumb Begin -->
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
<!-- Breadcrumb End -->
