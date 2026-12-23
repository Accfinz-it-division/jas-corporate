<?php
/*
Template Name: Blog Page
*/

get_header();

$paged = max( 1, (int) get_query_var( 'paged'), (int) get_query_var( 'page' ) );
$blog_query = new WP_Query( array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => get_option( 'posts_per_page' ),
    'paged'          => $paged,
) );
?>

<main class="blog-page">
    <section class="blog-hero">
        <div class="container blog-hero-grid">
            <div>
                <p class="eyebrow"><span></span> JAS insights</p>
                <h1>Ideas for clearer decisions.<br><em>Strategies for stronger growth.</em></h1>
            </div>
            <p>Practical guidance on tax, corporate services, finance and digital growth for Sri Lankan businesses.</p>
        </div>
    </section>

    <section class="blog-content section">
        <div class="container">
            <?php if ( $blog_query->have_posts() ) : ?>
                <?php
                $post_index = 0;
                while ( $blog_query->have_posts() ) :
                    $blog_query->the_post();
                    if ( $post_index === 0 ) :
                        ?>
                        <article <?php post_class( 'blog-featured' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a class="blog-featured-image" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                    <?php the_post_thumbnail( 'largest' ); ?>
                                </a>
                            <?php else : ?>
                                <a class="blog-featured-image blog-featured-placeholder" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                    <span><?php echo esc_html( get_the_date( 'd' ) ); ?></span>
                                    <small><?php echo esc_html( get_the_date( 'M Y' ) ); ?></small>
                                </a>
                            <?php endif; ?>
                            <div class="blog-featured-copy">
                                <div class="blog-meta">
                                    <?php
                                    $categories = get_the_category();
                                    if ( ! empty( $categories ) ) :
                                        ?>
                                        <a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
                                    <?php endif; ?>
                                    <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                </div>
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '&hellip;' ) ); ?></p>
                                <a class="blog-read-link" href="<?php the_permalink(); ?>">Read article <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        </article>
                        <div class="blog-grid-heading">
                            <p class="eyebrow"><span></span> Latest articles</p>
                            <h2>From the journal</h2>
                        </div>
                        <div class="blog-grid">
                    <?php else : ?>
                        <article <?php post_class( 'blog-card' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a class="blog-card-image" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                    <?php the_post_thumbnail( 'largest' ); ?>
                                </a>
                            <?php else : ?>
                                <a class="blog-card-image blog-card-placeholder" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                    <span><?php echo esc_html( get_the_date( 'd' ) ); ?></span>
                                    <small><?php echo esc_html( get_the_date( 'M Y' ) ); ?></small>
                                </a>
                            <?php endif; ?>
                            <div class="blog-card-copy">
                                <div class="blog-meta">
                                    <?php
                                    $categories = get_the_category();
                                    if ( ! empty( $categories ) ) :
                                        ?>
                                        <a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
                                    <?php endif; ?>
                                    <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                </div>
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '&hellip;' ) ); ?></p>
                                <a class="blog-read-link" href="<?php the_permalink(); ?>">Read article <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        </article>
                    <?php endif; ?>
                    <?php $post_index++; ?>
                <?php endwhile; ?>
                        </div>
                <?php if ( $blog_query->max_num_pages > 1 ) : ?>
                    <nav class="blog-pagination" aria-label="<?php esc_attr_e( 'Blog pagination', 'theme' ); ?>">
                        <?php
                        echo paginate_links( array(
                            'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                            'format'    => '',
                            'current'   => $paged,
                            'total'     => $blog_query->max_num_pages,
                            'mid_size'  => 1,
                            'prev_text' => '&larr; Previous',
                            'next_text' => 'Next &rarr;',
                        ) );
                        ?>
                    </nav>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="blog-empty">
                    <p class="eyebrow"><span></span> JAS journal</p>
                    <h2>No articles have been published yet.</h2>
                    <p>Check back soon for practical insights from our team.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <p>Need practical advice?</p>
                <h2>Let&rsquo;s discuss your next move.</h2>
            </div>
            <a class="button button-light" href="mailto:jascorporate@gmail.com">Get in touch <span>&rarr;</span></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
