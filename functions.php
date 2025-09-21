<?php

function styleMusala() {
    wp_enqueue_style('swiper', 'https://unpkg.com/swiper@7/swiper-bundle.min.css');
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
    wp_enqueue_style('main-style', get_theme_file_uri('/css/style.css'));

    // script
    wp_enqueue_script('myJquery', get_theme_file_uri('/js/jquery-3.6.0.min.js'), [], '3.6.0', true);
    wp_enqueue_script('swiperJs', 'https://unpkg.com/swiper@7/swiper-bundle.min.js', [], '1.0', true);
    wp_enqueue_script('scriptJs', get_theme_file_uri('/js/script.js'), [], '1.0', true);
}

add_action('wp_enqueue_scripts', 'styleMusala');

// Theme Support
function MusalaSupportTheme() {
    register_nav_menu( 'top_menu', 'Menu Atas' );
}

add_action( 'after_setup_theme', 'MusalaSupportTheme' );