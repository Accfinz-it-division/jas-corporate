<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> home">
            <img class="brand-logo"
                 src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/jas-corporate-logo.jpg'); ?>"
                 alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
        </a>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="screen-reader-text">Toggle menu</span>
            <span></span><span></span><span></span>
        </button>

        <nav id="primary-navigation" class="primary-navigation" aria-label="Primary navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'fallback_cb'    => 'jas_primary_menu_fallback',
            ));
            ?>
            <a class="header-cta" href="#contact">Let's talk <span aria-hidden="true">&rarr;</span></a>
        </nav>
    </div>
</header>