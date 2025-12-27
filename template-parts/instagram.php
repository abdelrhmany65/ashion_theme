<div class="instagram">
    <div class="container-fluid">
        <div class="row">
            <?php for ($i = 1; $i <= 6; $i++) :
                // جلب القيم من الـ Customizer مع default
                $img  = get_theme_mod("insta_img_$i", get_template_directory_uri() . "/assets/img/instagram/insta-$i.jpg");
                $link = get_theme_mod("insta_link_$i", "#");
                $text = get_theme_mod("insta_text_$i", "@ashion_shop");
            ?>
            <div class="col-lg-2 col-md-4 col-sm-4 p-0">
                <!-- الطريقة الأصلية بالـ data-setbg -->
                <div class="instagram__item set-bg" data-setbg="<?php echo esc_url($img); ?>">
                    <div class="instagram__text">
                        <i class="fa fa-instagram"></i>
                        <a href="<?php echo esc_url($link); ?>"><?php echo esc_html($text); ?></a>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>
