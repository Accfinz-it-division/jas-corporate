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

function jas_add_blog_navigation_link($items, $args){
    if ($args->theme_location !== 'main-menu') {
        return $items;
    }

    $posts_page_id = (int) get_option('page_for_posts');
    $blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/blog/');

    if (strpos($items, esc_url($blog_url)) !== false) {
        return $items;
    }

    $current_class = (is_home() || is_archive() || is_singular('post')) ? ' current-menu-item' : '';
    $aria_current = $current_class ? ' aria-current="page"' : '';

    return $items . '<li class="menu-item menu-item-blog' . esc_attr($current_class) . '"><a href="' . esc_url($blog_url) . '"' . $aria_current . '>Blog</a></li>';
}
add_filter('wp_nav_menu_items', 'jas_add_blog_navigation_link', 10, 2);

function jas_primary_menu_fallback(){
    $posts_page_id = (int) get_option('page_for_posts');
    $blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/blog/');

    echo '<ul class="nav-list"><li class="menu-item menu-item-blog"><a href="' . esc_url($blog_url) . '">Blog</a></li></ul>';
}

function main_menu(){
    wp_nav_menu(array(
        'theme_location' => 'main-menu',
        'container'=> false
    ));
}

add_theme_support('post-thumbnails');
add_image_size('smallest',300,300,true);
add_image_size('largest',800,800,true);

function my_theme_widgets_init() {
    register_sidebar(array(
        // 'name'          => __('Blog Sidebar', 'textdomain'),
        'name'          => 'Sidebar',
        'id'            => 'blog-sidebar',
        'description'   => __('Add widgets here to appear in your blog sidebar.', 'textdomain'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}

add_action('widgets_init', 'my_theme_widgets_init');