<?php

/**
 * Theme functions file
 */

// Add theme support + menus
function my_custom_theme_setup() {
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary'     => esc_html__('Primary Menu', 'eemi-custom-theme'),
        'menu_footer' => 'Menu Footer',
    ));
}
add_action('after_setup_theme', 'my_custom_theme_setup');


function my_custom_theme_scripts() {
    // CSS principal
    wp_enqueue_style(
        'theme-eemi', 
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        '1.0.0'
    );

    // CSS spécifique front-page
    if (is_front_page()) {
        wp_enqueue_style(
            'theme-eemi-front-page',
            get_template_directory_uri() . '/assets/css/front-page.css',
            array('theme-eemi'),
            '1.0.0'
        );
    }

    // JS principal
    wp_enqueue_script(
        'eemi-theme-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );

    // JS spécifique front-page
    if (is_front_page()) {
        wp_enqueue_script(
            'eemi-theme-script-front-page',
            get_template_directory_uri() . '/assets/js/toto.js',
            array(),
            '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'my_custom_theme_scripts');



// Menu images compte / panier
function remplacer_elements_menu_par_images($items, $args) {

    if ($args->theme_location !== 'primary') {
        return $items;
    }

    foreach ($items as $item) {

        if ($item->title === 'Connexion') {
            $item->title = '<img src="' . get_stylesheet_directory_uri() . '/assets/images/compte.png" alt="Compte">';
        }

        if ($item->title === 'Panier') {
            $item->title = '<img src="' . get_stylesheet_directory_uri() . '/assets/images/panier.png" alt="Panier">';
        }
    }

    return $items;
}
add_filter('wp_nav_menu_objects', 'remplacer_elements_menu_par_images', 10, 2);
