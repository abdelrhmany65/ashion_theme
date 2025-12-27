<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package EC-ashion
 */

?>

<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- About -->
            <div class="col-lg-4 col-md-6 col-sm-7">
                <div class="footer__about">
                    <div class="footer__logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <img src="<?php echo esc_url(get_theme_mod('footer_logo', get_template_directory_uri() . '/assets/img/logo.png')); ?>" alt="Logo">
                        </a>
                    </div>
                    <p><?php echo esc_html(get_theme_mod('footer_about_text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.')); ?></p>
                    <div class="footer__payment">
                        <?php for ($i = 1; $i <= 5; $i++): 
                            $payment_img = get_theme_mod("footer_payment_$i", get_template_directory_uri() . "/assets/img/payment/payment-$i.png"); ?>
                            <a href="#"><img src="<?php echo esc_url($payment_img); ?>" alt="Payment"></a>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-3 col-sm-5">
                <div class="footer__widget">
                    <h6><?php echo esc_html(get_theme_mod('footer_quick_title', 'Quick Links')); ?></h6>
                    <ul>
                        <?php for ($i = 1; $i <= 4; $i++): 
                            $link_text = get_theme_mod("footer_quick_text_$i", "Link $i");
                            $link_url  = get_theme_mod("footer_quick_url_$i", "#"); ?>
                            <li><a href="<?php echo esc_url($link_url); ?>"><?php echo esc_html($link_text); ?></a></li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>

            <!-- Account -->
            <div class="col-lg-2 col-md-3 col-sm-4">
                <div class="footer__widget">
                    <h6><?php echo esc_html(get_theme_mod('footer_account_title', 'Account')); ?></h6>
                    <ul>
                        <?php for ($i = 1; $i <= 4; $i++): 
                            $acc_text = get_theme_mod("footer_account_text_$i", "Account Link $i");
                            $acc_url  = get_theme_mod("footer_account_url_$i", "#"); ?>
                            <li><a href="<?php echo esc_url($acc_url); ?>"><?php echo esc_html($acc_text); ?></a></li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>

            <!-- Newsletter & Social -->
            <div class="col-lg-4 col-md-8 col-sm-8">
                <div class="footer__newslatter">
                    <h6><?php echo esc_html(get_theme_mod('footer_newsletter_title', 'NEWSLETTER')); ?></h6>
                    <form action="#">
                        <input type="text" placeholder="Email">
                        <button type="submit" class="site-btn"><?php esc_html_e('Subscribe', 'ec-ashion'); ?></button>
                    </form>
                    <div class="footer__social">
                        <?php 
                        $socials = ['facebook','twitter','youtube','instagram','pinterest'];
                        foreach ($socials as $social): 
                            $url = get_theme_mod("footer_social_$social", "#"); ?>
                            <a href="<?php echo esc_url($url); ?>"><i class="fa fa-<?php echo esc_attr($social); ?>"></i></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__copyright__text">
                    <p><?php echo esc_html(get_theme_mod('footer_copyright', '© ' . date('Y') . ' All rights reserved | Made with ♥ by EC-ashion')); ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>


<?php wp_footer(); ?>

</body>
</html>
