<?php

define('WP_TEST_THEME_VERSION', '1.0.0');


add_action('after_setup_theme', 'wp_test_theme_setup');
function wp_test_theme_setup()
{
    add_theme_support('menus');
    add_theme_support('post-thumbnails');
}


function wp_test_load_our_scripts()
{
    // Load CSS

    $style_url = get_template_directory_uri() . '/style.css';

    wp_enqueue_style('main-style', $style_url, array(), time());


    // Load JS
    $sweeper_url = get_template_directory_uri() . '/assets/js/sweeper.js';
    wp_enqueue_script('sweeper-js', $sweeper_url, array('jquery'), WP_TEST_THEME_VERSION, true);

    $js_url = get_template_directory_uri() . '/assets/js/my-js.js';
    wp_enqueue_script('my-js', $js_url, array('jquery', 'sweeper-js'), WP_TEST_THEME_VERSION, true);
}

add_action('wp_enqueue_scripts', 'wp_test_load_our_scripts');

add_action('admin_enqueue_scripts', 'wp_test_load_our_scripts');
