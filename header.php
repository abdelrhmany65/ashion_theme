<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package EC-ashion
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'ec-ashion'); ?></a>

        <!-- Page Preloder -->
        <div id="preloder">
            <div class="loader"></div>
        </div>

        <!-- Offcanvas Menu Begin -->
        <div class="offcanvas-menu-overlay"></div>
        <div class="offcanvas-menu-wrapper">
            <div class="offcanvas__close">+</div>
            <ul class="offcanvas__widget">
                <li><span class="icon_search search-switch"></span></li>
                <li><a href="<?php echo esc_url(get_permalink(get_option('yith_wcwl_wishlist_page_id'))); ?>"><span class="icon_heart_alt"></span>
                        <div class="tip wishlist-count"><?php echo yith_wcwl_count_products(); ?></div>
                    </a></li>
                <li><a href="#"><span class="icon_bag_alt"></span>
                        <div class="tip">2</div>
                    </a></li>
            </ul>
            <div class="offcanvas__logo">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        bloginfo('name');
                    }
                    ?>
                </a>
            </div>
            <div id="mobile-menu-wrap"></div>
            <div class="offcanvas__auth">
                <a href="<?php echo wp_login_url(); ?>">Login</a>
                <a href="<?php echo wp_registration_url(); ?>">Register</a>
            </div>
        </div>
        <!-- Offcanvas Menu End -->

        <!-- Header Section Begin -->
        <header class="header">
            <div class="container-fluid">
                <div class="row">
                    <!-- Logo -->
                    <div class="col-xl-3 col-lg-2">
                        <div class="header__logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php
                                if (has_custom_logo()) {
                                    the_custom_logo();
                                } else {
                                    bloginfo('name');
                                }
                                ?>
                            </a>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="col-xl-6 col-lg-7">
                        <nav class="header__menu">
                            <?php
                            wp_nav_menu(
                                array(
                                    'theme_location' => 'header',
                                    'menu_class'     => '',
                                    'container'      => false,
                                    'fallback_cb'    => false,
                                )
                            );
                            ?>
                        </nav>
                    </div>

                    <!-- Right Icons -->
                    <div class="col-lg-3">
                        <div class="header__right d-flex align-items-center justify-content-end">
                            <!-- Icons -->
                            <ul class="header__right__widget d-flex mb-0 px-3">
                                <li class="me-3">
                                    <span class="icon_search search-switch"></span>
                                </li>
                                <li class="me-3">
                                    <a href="<?php echo esc_url(get_permalink(get_option('yith_wcwl_wishlist_page_id'))); ?>">
                                        <span class="icon_heart_alt"></span>
                                        <div class="tip wishlist-count" id="wishlist-count"><?php echo yith_wcwl_count_products(); ?></div>
                                    </a>
                                </li>

                                <li>
                                    <a class="cart-contents" href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e('View your shopping cart', 'ec-ashion'); ?>">
                                        <span class="icon_bag_alt"></span>
                                        <div class="tip"><?php echo WC()->cart->get_cart_contents_count(); ?></div>
                                    </a>
                                </li>

                            </ul>

                            <?php get_template_part('template-parts/search-modal'); ?>

                                                        <!-- Auth Links -->
                            <div class="header__right__auth">
                                <?php if (is_user_logged_in()) :
                                    $current_user = wp_get_current_user();
                                ?>
                                    <a
                                        href="<?php echo esc_url(wp_logout_url(home_url())); ?>"
                                        class="logout-link">
                                        Logout
                                    </a>
                                <?php else : ?>
                                    <a href="<?php echo esc_url(site_url('/login')); ?>" class="login-link me-2">
                                        Login
                                    </a>
                                    <a href="<?php echo esc_url(site_url('/register')); ?>" class="register-link btn">
                                        Register
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>



                </div>
                <div class="canvas__open">
                    <i class="fa fa-bars"></i>
                </div>
            </div>
        </header>
        <!-- Header Section End -->