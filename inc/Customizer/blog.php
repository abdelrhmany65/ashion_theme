<?php
/**
 * EC-ashion Customizer - blog Settings
 */

function ec_ashion_customize_blog( $wp_customize ) {
    // قسم جديد للمدونة
    $wp_customize->add_section('blog_section', array(
        'title'    => __('Blog Section', 'your-theme-textdomain'),
        'priority' => 30,
    ));

    // إعداد عدد المقالات
    $wp_customize->add_setting('blog_posts_count', array(
        'default'   => 6,
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('blog_posts_count', array(
        'label'   => __('Number of blog posts', 'your-theme-textdomain'),
        'section' => 'blog_section',
        'type'    => 'number',
    ));
}
add_action('customize_register', 'ec_ashion_customize_blog');
