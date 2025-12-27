<?php
function ec_ashion_customize_instagram($wp_customize) {

    $wp_customize->add_section('instagram_section', array(
        'title'    => __('Instagram Section', 'ec-ashion'),
        'priority' => 40,
    ));

    for ($i = 1; $i <= 6; $i++) {

        $wp_customize->add_setting("insta_img_$i", array(
            'default'           => get_template_directory_uri() . "/assets/img/instagram/insta-$i.jpg",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "insta_img_$i", array(
            'label'    => __("Instagram Image $i", 'ec-ashion'),
            'section'  => 'instagram_section',
            'settings' => "insta_img_$i",
        )));

        $wp_customize->add_setting("insta_link_$i", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("insta_link_$i", array(
            'label'    => __("Instagram Link $i", 'ec-ashion'),
            'section'  => 'instagram_section',
            'type'     => 'url',
        ));

        $wp_customize->add_setting("insta_text_$i", array(
            'default'           => '@ashion_shop',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("insta_text_$i", array(
            'label'    => __("Instagram Text $i", 'ec-ashion'),
            'section'  => 'instagram_section',
            'type'     => 'text',
        ));
    }
}
add_action('customize_register', 'ec_ashion_customize_instagram');
