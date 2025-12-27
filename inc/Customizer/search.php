<?php
function ec_ashion_customize_search($wp_customize) {

    $wp_customize->add_section('search_section', array(
        'title'    => __('Search Settings', 'ec-ashion'),
        'priority' => 45,
    ));

    // Placeholder text
    $wp_customize->add_setting('search_placeholder', array(
        'default'           => 'Search here.....',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('search_placeholder', array(
        'label'    => __('Search Placeholder Text', 'ec-ashion'),
        'section'  => 'search_section',
        'type'     => 'text',
    ));
}
add_action('customize_register', 'ec_ashion_customize_search');
