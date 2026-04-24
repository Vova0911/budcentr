<?php
$thumbnail_size = get_theme_mod( 'webshop_blog_post_featured_image_size', 'full' )
?>


<section class=" ws-container">
    <div class="last-news">
        <?php
        $args = array(
            'post_type'      =>'post',
            'post_status'    =>'publish',
            'posts_per_page' => get_field( 'post_count' ) ? get_field( 'post_count' ) : 10,
            'cat'       => get_field('post_category') ? get_field('post_category') : '',
        );

        $query = new WP_Query( $args );
        if( $query->have_posts() ):
            while( $query->have_posts() ): $query->the_post(); ?>

                <article class="f-carousel__slide last-news-block" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="entry-thumbnail">
                            <a class="entry-thumbnail__link" href="<?php the_permalink(); ?>">
                                <?php
                                the_post_thumbnail(
                                    $thumbnail_size,
                                    array(
                                        'alt' => the_title_attribute(
                                            array(
                                                'echo' => false,
                                            )
                                        ),
                                    )
                                );
                                ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <header class="entry-header">
                        <?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
                    </header>

                    <div class="entry-meta">
                        <?php webshop_entry_meta_date(); ?>
                    </div>
                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div><!-- .entry-summary -->

<!--                    <footer class="entry-footer">-->
<!--                        <a href="--><?php //the_permalink(); ?><!--" class="ws-entry-cta">-->
<!--                            <span class="read-more-text">-->
<!--                                --><?php
//                                $currentlang = get_bloginfo('language');
//                                if($currentlang=="ru-RU"): echo 'Читать далее';
//                                else: echo 'Читати більше'; endif; ?>
<!--                                </span>-->
<!--                            --><?php //webshop_get_icon( 'arrow-right' ); ?>
<!--                        </a>-->
<!--                    </footer>-->

                </article><!-- #post-<?php the_ID(); ?> -->


            <?php
            endwhile;
            wp_reset_postdata();
        endif; ?>
    </div>


</section>

