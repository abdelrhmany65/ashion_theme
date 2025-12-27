<?php
/**
 * Template part for displaying the banner slider
 */

// جلب خلفية البانر من الكاستميزر مع وضع صورة افتراضية
$banner_bg = get_theme_mod('banner_bg', get_template_directory_uri() . '/assets/img/banner/banner-1.jpg');
?>

<section class="banner set-bg" data-setbg="<?php echo esc_url($banner_bg); ?>">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-8 m-auto">
                <div class="banner__slider owl-carousel">
                    
                    <?php for ( $i = 1; $i <= 3; $i++ ) : 
                        // جلب بيانات كل شريحة (Slide)
                        $subtitle = get_theme_mod("banner_subtitle_$i", 'The Chloe Collection');
                        $title    = get_theme_mod("banner_title_$i", 'The Project Jacket');
                        $link     = get_theme_mod("banner_link_$i", '#');
                        
                        // التحقق من وجود نص حتى لا تظهر شريحة فارغة
                        if ( ! empty($title) ) :
                    ?>
                        <div class="banner__item">
                            <div class="banner__text">
                                <span><?php echo esc_html($subtitle); ?></span>
                                <h1><?php echo esc_html($title); ?></h1>
                                <a href="<?php echo esc_url($link); ?>"><?php _e('Shop now', 'ec-ashion'); ?></a>
                            </div>
                        </div>
                    <?php 
                        endif;
                    endfor; 
                    ?>

                </div>
            </div>
        </div>
    </div>
</section>