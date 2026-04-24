<?php
/**
 * Page header template.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<div class="ws-page-header">
	<div class="ws-container">

		<?php
		$args = array(
			'container_before' => '<div class="ws-breadcrumbs">',
			'container_after'  => '</div>',
		);

		if ( ! WS_Utils::page_header_has_breadcrumbs() ) {
			webshop_breadcrumb( $args );
		}
		?>

		<?php if ( ! is_singular( array( 'post', 'product' ) ) ) : ?>

			<?php if ( ! WS_Utils::page_header_has_title() ) : ?>
				<div class="ws-page-header-title">
					<h1 class="ws-page-title">
						<?php webshop_page_title(); ?>
					</h1>
					<?php webshop_archive_description(); ?>
				</div>
			<?php endif; ?>
		<?php endif ?>
	</div>
</div><!-- .ws-page-header -->
