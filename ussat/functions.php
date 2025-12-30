<?php

require get_template_directory() . '/inc/shortcodes/index.php';
require get_template_directory() . '/inc/classes/nav-walker.php';

//filters
add_filter( 'auto_update_plugin', '__return_false' );
add_filter( 'auto_update_theme', '__return_false' );
add_filter( 'should_load_separate_core_block_assets', '__return_false' );
function ussat_remove_wp_defaults()
{
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-block-style');
    wp_dequeue_style('wp-embed');
    wp_dequeue_style('classic-theme-styles');
    wp_dequeue_style('global-styles');
	wp_deregister_style('global-styles');
}
add_action('wp_enqueue_scripts', 'ussat_remove_wp_defaults', 20);

function ussat_enqueue_assets()
{
    wp_enqueue_style(
        'ussat-style',
        get_template_directory_uri() . '/assets/css/style.css',
        [],
        filemtime(get_template_directory() . '/assets/css/style.css')
    );

    wp_enqueue_script(
        'flowbite',
        get_template_directory_uri() . '/assets/js/flowbite.min.js',
        [],
        '1.9.2',
        true
    );
}
add_action('wp_enqueue_scripts', 'ussat_enqueue_assets', 30);

function ussat_remove_global_styles()
{
    remove_action('wp_head', 'wp_enqueue_global_styles');
    remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');

    remove_theme_support('wp-block-styles');
    remove_theme_support('core-block-patterns');
}
add_action('after_setup_theme', 'ussat_remove_global_styles');

function ussat_register_menus()
{
    register_nav_menus([
        'primary_menu' => __('Primary Menu', 'ussat'),
        'footer_menu'  => __('Footer Menu', 'ussat'),
    ]);
}
add_action('after_setup_theme', 'ussat_register_menus');
