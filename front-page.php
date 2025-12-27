<?php 
get_header();
?>

<section class="categories">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 p-0">
                <div class="categories__item categories__large__item set-bg" 
                     data-setbg="<?php echo esc_url(get_theme_mod('hero_img_1', get_template_directory_uri() . '/assets/img/categories/category-1.jpg')); ?>">
                    <div class="categories__text">
                        <h1><?php echo esc_html(get_theme_mod('hero_title_1', 'Women’s fashion')); ?></h1>
                        <p><?php echo esc_html(get_theme_mod('hero_desc_1', 'Sitamet, consectetur adipiscing elit, sed do eiusmod tempor incidid-unt labore edolore magna aliquapendisse ultrices gravida.')); ?></p>
                        <a href="<?php echo esc_url(get_theme_mod('hero_link_1', '#')); ?>">Shop now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 p-0">
                        <div class="categories__item set-bg" 
                             data-setbg="<?php echo esc_url(get_theme_mod('hero_img_2', get_template_directory_uri() . '/assets/img/categories/category-2.jpg')); ?>">
                            <div class="categories__text">
                                <h4><?php echo esc_html(get_theme_mod('hero_title_2', 'Men’s fashion')); ?></h4>
                                <a href="<?php echo esc_url(get_theme_mod('hero_link_2', '#')); ?>">Shop now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 p-0">
                        <div class="categories__item set-bg" 
                             data-setbg="<?php echo esc_url(get_theme_mod('hero_img_3', get_template_directory_uri() . '/assets/img/categories/category-3.jpg')); ?>">
                            <div class="categories__text">
                                <h4><?php echo esc_html(get_theme_mod('hero_title_3', 'Kid’s fashion')); ?></h4>
                                <a href="<?php echo esc_url(get_theme_mod('hero_link_3', '#')); ?>">Shop now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 p-0">
                        <div class="categories__item set-bg" 
                             data-setbg="<?php echo esc_url(get_theme_mod('hero_img_4', get_template_directory_uri() . '/assets/img/categories/category-4.jpg')); ?>">
                            <div class="categories__text">
                                <h4><?php echo esc_html(get_theme_mod('hero_title_4', 'Cosmetics')); ?></h4>
                                <a href="<?php echo esc_url(get_theme_mod('hero_link_4', '#')); ?>">Shop now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 p-0">
                        <div class="categories__item set-bg" 
                             data-setbg="<?php echo esc_url(get_theme_mod('hero_img_5', get_template_directory_uri() . '/assets/img/categories/category-5.jpg')); ?>">
                            <div class="categories__text">
                                <h4><?php echo esc_html(get_theme_mod('hero_title_5', 'Accessories')); ?></h4>
                                <a href="<?php echo esc_url(get_theme_mod('hero_link_5', '#')); ?>">Shop now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 

    get_template_part('template-parts/product-section'); 
    get_template_part('template-parts/banner'); 
    get_template_part('template-parts/services'); 
    get_template_part('template-parts/instagram'); 

    get_footer();
?>
