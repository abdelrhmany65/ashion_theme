<?php
/**
 * EC-ashion Customizer - Services Section
 */

function ec_ashion_customize_services($wp_customize) {

    $wp_customize->add_section('services_section', array(
        'title'    => __('Services Section', 'ec-ashion'),
        'priority' => 35,
    ));

    for ($i = 1; $i <= 4; $i++) {

        $wp_customize->add_setting("service_icon_$i", array(
            'default'           => 'fa fa-car',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("service_icon_$i", array(
            'label'    => __("Service Icon $i (FontAwesome class)", 'ec-ashion'),
            'section'  => 'services_section',
            'type'     => 'text',
        ));

        $wp_customize->add_setting("service_title_$i", array(
            'default'           => 'Service Title',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("service_title_$i", array(
            'label'    => __("Service Title $i", 'ec-ashion'),
            'section'  => 'services_section',
            'type'     => 'text',
        ));

        $wp_customize->add_setting("service_desc_$i", array(
            'default'           => 'Service description here...',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("service_desc_$i", array(
            'label'    => __("Service Description $i", 'ec-ashion'),
            'section'  => 'services_section',
            'type'     => 'textarea',
        ));
    }
}
add_action('customize_register', 'ec_ashion_customize_services');
