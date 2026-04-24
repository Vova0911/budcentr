<?php
/* Template name: page sidebar  */
get_header();
?>

    <div class="ws-row ws-sidebar-layout--right ">


        <main id="primary" class="site-main">

            <?php
            while ( have_posts() ) :
                the_post();

                get_template_part( 'template-parts/content/content', 'page' );

            endwhile; // End of the loop.
            ?>

        </main><!-- #main -->
        <?php

        $sidebar = 'template_page_sidebar';
        ?>

        <aside id="secondary" class="site-sidebar">

            <?php
            if ( is_active_sidebar( $sidebar ) ) {
                dynamic_sidebar( $sidebar );
            } elseif ( current_user_can( 'edit_theme_options' ) ) {
                ?>
                <section class="ws-no-widget">
                    <h2><?php echo esc_html( WS_Utils::get_sidebar_name_by_id( $sidebar ) ); ?></h2>
                    <a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Click here to add widgets for this area', 'webshop' ); ?></a>
                </section>
                <?php
            }



            ?>

        </aside><!-- #secondary -->

    </div>
<?php
get_footer();