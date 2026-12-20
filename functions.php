<?php

function load_stylesheets(){
    wp_register_style('style', get_template_directory_uri().'/style/style.css', array(), false, 'all');
    wp_enqueue_style('style');
}

add_action('wp_enqueue_scripts','load_stylesheets');

function loadjs(){
    wp_register_script('customjs', get_template_directory_uri() . '/js/scripts.js', array(), false, true);
    wp_enqueue_script('customjs');
}

add_action('wp_enqueue_scripts','loadjs');

function theme_support_options(){
    $default = array(
        'height' => false,
        'width' => false,
    );
    add_theme_support('custom-logo',$default);
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
}

add_action('after_setup_theme','theme_support_options');

add_theme_support('menus');

register_nav_menus(
    array(
        'main-menu' => __('Main Menu','theme'),
        'footer-menu'=> __('Footer Menu','theme'),
        'mobile-menu'=> __('Mobile Menu','theme')
    )
);

function main_menu(){
    wp_nav_menu(array(
        'theme_location' => 'main-menu',
        'container'=> false
    ));
}

add_theme_support('post-thumbnails');
add_image_size('smallest',300,300,true);
add_image_size('largest',800,800,true);