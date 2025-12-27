<?php
/**
 * EC-ashion Customizer - Banner Settings
 */

function ec_ashion_customize_banner( $wp_customize ) {

    // إنشاء سكشن جديد تماماً للبانر
    $wp_customize->add_section('banner_section', array(
        'title'    => __('Banner Slider', 'ec-ashion'),
        'priority' => 31, // ليظهر مباشرة بعد Hero Categories
    ));

    // إعداد خلفية البانر
    $wp_customize->add_setting('banner_bg', array(
        'default'           => get_template_directory_uri() . '/assets/img/banner/banner-1.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'banner_bg', array(
        'label'    => __('Banner Background Image', 'ec-ashion'),
        'section'  => 'banner_section', // تم التغيير من title_tagline
        'settings' => 'banner_bg',
    )));

    for ($j = 1; $j <= 3; $j++) {

        // Subtitle
        $wp_customize->add_setting("banner_subtitle_$j", array(
            'default'           => 'The Chloe Collection',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("banner_subtitle_$j", array(
            'label'    => __("Slide Subtitle $j", 'ec-ashion'),
            'section'  => 'banner_section', // تم التغيير
            'type'     => 'text',
        ));

        // Title
        $wp_customize->add_setting("banner_title_$j", array(
            'default'           => 'The Project Jacket',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("banner_title_$j", array(
            'label'    => __("Slide Main Title $j", 'ec-ashion'),
            'section'  => 'banner_section', // تم التغيير
            'type'     => 'text',
        ));

        // Link
        $wp_customize->add_setting("banner_link_$j", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("banner_link_$j", array(
            'label'    => __("Slide Link $j", 'ec-ashion'),
            'section'  => 'banner_section', // تم التغيير
            'type'     => 'url',
        ));
    }
}
add_action( 'customize_register', 'ec_ashion_customize_banner', 21 );