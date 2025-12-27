<?php
/**
 * EC-ashion Customizer - Hero Section Settings
 * *
 * require get_template_directory() . '/inc/Customizer/heroimage.php';
 */

function ec_ashion_customize_hero( $wp_customize ) {


    $wp_customize->add_section('hero_section', array(
        'title'    => __('Hero Categories', 'ec-ashion'),
        'priority' => 30,
    ));


    $default_titles = [
        1 => 'Women’s fashion',
        2 => 'Men’s fashion',
        3 => 'Kid’s fashion',
        4 => 'Cosmetics',
        5 => 'Accessories'
    ];

    for ($i = 1; $i <= 5; $i++) {
        

        $wp_customize->add_setting("hero_img_$i", array(
            'default'           => get_template_directory_uri() . "/assets/img/categories/category-$i.jpg",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "hero_img_$i", array(
            'label'    => __("Category Image $i", 'ec-ashion'),
            'section'  => 'hero_section',
            'settings' => "hero_img_$i",
        )));

        $wp_customize->add_setting("hero_title_$i", array(
            'default'           => $default_titles[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("hero_title_$i", array(
            'label'    => __("Category Title $i", 'ec-ashion'),
            'section'  => 'hero_section',
            'type'     => 'text',
        ));


        if ($i === 1) {
            $wp_customize->add_setting("hero_desc_$i", array(
                'default'           => 'Sitamet, consectetur adipiscing elit, sed do eiusmod tempor incidid-unt labore edolore magna aliquapendisse ultrices gravida.',
                'sanitize_callback' => 'sanitize_textarea_field',
            ));
            $wp_customize->add_control("hero_desc_$i", array(
                'label'    => __('Large Item Description', 'ec-ashion'),
                'section'  => 'hero_section',
                'type'     => 'textarea',
            ));
        }


        $wp_customize->add_setting("hero_link_$i", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("hero_link_$i", array(
            'label'    => __("Category Link $i", 'ec-ashion'),
            'section'  => 'hero_section',
            'type'     => 'url',
        ));
    }
}

add_action( 'customize_register', 'ec_ashion_customize_hero', 20 );