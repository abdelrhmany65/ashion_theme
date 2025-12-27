<section class="services spad">
    <div class="container">
        <div class="row">
            
           <?php for ($i = 1; $i <= 4; $i++) :
                $icon = get_theme_mod("service_icon_$i", "fa fa-car");
                $title = get_theme_mod("service_title_$i", "Service Title");
                $desc = get_theme_mod("service_desc_$i", "Service description here...");
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="services__item">
                    <i class="<?php echo esc_attr($icon); ?>"></i>
                    <h6><?php echo esc_html($title); ?></h6>
                    <p><?php echo esc_html($desc); ?></p>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
