<?php
function ec_ashion_customize_footer($wp_customize) {
    $wp_customize->add_section('footer_section', array(
        'title'    => __('Footer Settings', 'ec-ashion'),
        'priority' => 50,
    ));

    $wp_customize->add_setting('footer_logo', array(
        'default' => get_template_directory_uri() . '/assets/img/logo.png',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo', array(
        'label' => __('Footer Logo', 'ec-ashion'),
        'section' => 'footer_section',
        'settings' => 'footer_logo',
    )));

    $wp_customize->add_setting('footer_about_text', array(
        'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_about_text', array(
        'label' => __('Footer About Text', 'ec-ashion'),
        'section' => 'footer_section',
        'type' => 'textarea',
    ));

    for ($i = 1; $i <= 5; $i++) {
        $wp_customize->add_setting("footer_payment_$i", array(
            'default' => get_template_directory_uri() . "/assets/img/payment/payment-$i.png",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "footer_payment_$i", array(
            'label' => __("Payment Image $i", 'ec-ashion'),
            'section' => 'footer_section',
            'settings' => "footer_payment_$i",
        )));
    }

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("footer_quick_text_$i", array(
            'default' => "Link $i",
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("footer_quick_text_$i", array(
            'label' => __("Quick Link Text $i", 'ec-ashion'),
            'section' => 'footer_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("footer_quick_url_$i", array(
            'default' => "#",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("footer_quick_url_$i", array(
            'label' => __("Quick Link URL $i", 'ec-ashion'),
            'section' => 'footer_section',
            'type' => 'url',
        ));
    }

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("footer_account_text_$i", array(
            'default' => "Account Link $i",
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("footer_account_text_$i", array(
            'label' => __("Account Link Text $i", 'ec-ashion'),
            'section' => 'footer_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("footer_account_url_$i", array(
            'default' => "#",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("footer_account_url_$i", array(
            'label' => __("Account Link URL $i", 'ec-ashion'),
            'section' => 'footer_section',
            'type' => 'url',
        ));
    }

    $wp_customize->add_setting('footer_newsletter_title', array(
        'default' => 'NEWSLETTER',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_newsletter_title', array(
        'label' => __('Newsletter Title', 'ec-ashion'),
        'section' => 'footer_section',
        'type' => 'text',
    ));

    $socials = ['facebook','twitter','youtube','instagram','pinterest'];
    foreach ($socials as $social) {
        $wp_customize->add_setting("footer_social_$social", array(
            'default' => "#",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("footer_social_$social", array(
            'label' => __("Social Link ($social)", 'ec-ashion'),
            'section' => 'footer_section',
            'type' => 'url',
        ));
    }

    $wp_customize->add_setting('footer_copyright', array(
        'default' => 'Copyright © ' . date('Y') . ' All rights reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_copyright', array(
        'label' => __('Copyright Text', 'ec-ashion'),
        'section' => 'footer_section',
        'type' => 'text',
    ));
}
add_action('customize_register', 'ec_ashion_customize_footer');