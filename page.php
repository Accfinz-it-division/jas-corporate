<?php get_header(); ?>
<section>
    <div>
        <?php the_post_thumbnail('full'); ?>
</div>
<div>
    <h1><?php the_title(); ?></h1>
    <div>
        <?php
        if(function_exists('yoast_breadcrumb')){
            youst_breadcrumb('<span id="breadcrumbs">','</span>');
        }
        ?>
        </div>
</div>
</section>
<div>
    <?php if(have_posts()) : while(have_posts()) : the_post();?>
    <?php the_content();?>
    <?php endwhile; endif;?>
</div>
<?php get_footer();?>