<?php ?>

<div class="wc-block-featured-category alignnone has-background-dim has-background-dim-20 wp-block-woocommerce-featured-category" style="min-height:500px;"><div class="wc-block-featured-category__wrapper">
        <div class="background-dim__overlay" style="background-color: #000000"></div>
        <img decoding="async" alt="<?php echo esc_html( get_field( 'title' ) ); ?>" class="wc-block-featured-category__background-image" src="<?php echo esc_url( get_field( 'img' ) ); ?>" style="object-fit: cover;object-position: 51% 51%;">
        <?php if ( $title = get_field( 'title' ) ) : ?>

            <h2 class="wc-block-featured-category__title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>

        <?php
        $link = get_field( 'link' );
        if ( $link ) :
            $link_url = $link['url'];
            $link_title = $link['title'];
            $link_target = $link['target'] ? $link['target'] : '_self'; ?>
            <div class="wc-block-featured-category__link">
                <div class="wp-block-buttons is-content-justification-center is-layout-flex wp-container-14">
                    <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a></div>
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>