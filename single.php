<?php get_header(); ?>

<main class="single-post-page">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <header class="single-post-header">
                    <div class="container single-post-header-inner">
                        <p class="eyebrow"><span></span> JAS insights</p>
                        <div class="blog-meta">
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) :
                                ?>
                                <a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
                            <?php endif; ?>
                            <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        </div>
                        <h1><?php the_title(); ?></h1>
                        <?php if ( has_excerpt() ) : ?>
                            <p class="single-post-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="container single-post-feature">
                        <?php the_post_thumbnail( 'largest' ); ?>
                    </div>
                <?php endif; ?>

                <aside>
                    <?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
                        <?php dynamic_sidebar( 'blog-sidebar' ); ?>
                    <?php endif; ?>
                </aside>

                <div class="container single-post-layout">
                    <div class="single-post-content">
                        <?php the_content(); ?>
                        <?php
                        wp_link_pages( array(
                            'before' => '<nav class="post-pages"><span>' . esc_html__( 'Pages:', 'theme' ) . '</span>',
                            'after'  => '</nav>',
                        ) );
                        ?>
                    </div>
                    <aside class="single-post-sidebar" aria-label="Article information">
                        <p>Written by</p>
                        <strong><?php the_author(); ?></strong>
                        <p>Published</p>
                        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        <?php
                        $posts_page_id = get_option( 'page_for_posts' );
                        $posts_page_url = $posts_page_id ? get_permalink( $posts_page_id ) : get_post_type_archive_link( 'post' );
                        ?>
                        <a href="<?php echo esc_url( $posts_page_url ); ?>/blog/">Back to journal <span>&rarr;</span></a>
                    </aside>
                </div>

                <div class="container single-post-navigation">
                    <?php
                    the_post_navigation( array(
                        'prev_text' => '<span>Previous article</span><strong>%title</strong>',
                        'next_text' => '<span>Next article</span><strong>%title</strong>',
                    ) );
                    ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>