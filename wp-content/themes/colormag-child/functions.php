<?php

// بارگذاری استایل قالب والد
function colormag_child_enqueue_parent() {
    wp_enqueue_style('colormag-parent-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'colormag_child_enqueue_parent');

// بارگذاری CSS و JS تست MBTI فقط در صفحه start-test
function mbti_assets() {
    if (is_page('start-test')) {
        wp_enqueue_style(
            'mbti-style',
            get_stylesheet_directory_uri() . '/assets/css/mbti.css',
            array(),
            '1.0'
        );

        wp_enqueue_script(
            'mbti-script',
            get_stylesheet_directory_uri() . '/assets/js/mbti.js',
            array(),
            '1.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'mbti_assets');
