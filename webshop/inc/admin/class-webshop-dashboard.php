<?php
/**
 * WebShop dashboard page.
 *
 * Class WebShop_Dashboard
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class WebShop_Dashboard
 */
class WebShop_Dashboard {

	/**
	 * Instance of class WebShop_Dashboard.
	 *
	 * @var $instance
	 *
	 * @since 1.0.0
	 * @static
	 */
	private static $instance;

	/**
	 * Initiator.
	 *
	 * @since 1.0.0
	 * @static
	 *
	 * @return object WebShop_Dashboard
	 */
	public static function instance() {

		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * WebShop_Dashboard constructor.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	private function __construct() {
		$this->setup_hooks();
	}

	/**
	 * Setup hooks.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	private function setup_hooks() {
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
	}

	/**
	 * Create menu.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function admin_menu() {

		/* translators: %s: Theme Name. */
		$theme_page_name = sprintf( esc_html__( '%s Options', 'webshop' ), 'WebShop' );

		$theme_page = add_theme_page(
			$theme_page_name,
			$theme_page_name,
			'edit_theme_options',
			'webshop-options',
			array(
				$this,
				'option_page',
			)
		);

		add_action( "admin_print_scripts-{$theme_page}", array( $this, 'enqueue' ) );
	}

	/**
	 * Enqueue required assets files.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function enqueue() {
		wp_enqueue_style( 'webshop-admin-style', get_template_directory_uri() . '/inc/admin/assets/css/admin.css', array(), WEBSHOP_VERSION );
	}

	/**
	 * Option page markup.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function option_page() {

		$customize_options = array(
			'site_logo' => array(
				'label' => __( 'Upload Logo', 'webshop' ),
				'link'  => admin_url( 'customize.php?autofocus[control]=custom_logo' ),
				'icon'  => 'dashicons-format-image',
			),
			'colors'    => array(
				'label' => __( 'Set Color', 'webshop' ),
				'link'  => admin_url( 'customize.php?autofocus[section]=webshop_global_colors_section' ),
				'icon'  => 'dashicons-admin-appearance',
			),
			'header'    => array(
				'label' => __( 'Header Options', 'webshop' ),
				'link'  => admin_url( 'customize.php?autofocus[panel]=webshop_header_panel' ),
				'icon'  => 'dashicons-insert-before',
			),
			'blog'      => array(
				'label' => __( 'Blog Options', 'webshop' ),
				'link'  => admin_url( 'customize.php?autofocus[section]=webshop_blog_section' ),
				'icon'  => ' dashicons-editor-bold',
			),
			'footer'    => array(
				'label' => __( 'Footer Options', 'webshop' ),
				'link'  => admin_url( 'customize.php?autofocus[panel]=webshop_footer_panel' ),
				'icon'  => 'dashicons-insert-after',
			),
		);
		?>
		<div class="wrap">
			<div class="metabox-holder">
				<div class="ws-header" >
					<div class="ws-container">
						<div class="ws-title">
							<img class="ws-icon" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/inc/admin/assets/icons/webshop.png' ); ?>" alt="webshop">
							<span class="ws-version">
									<?php
									echo esc_html( self::get_theme()->Version );
									?>
							</span>
						</div>
					</div><!--/.ws-container-->
				</div> <!--/.ws-header-->
				<div class="ws-container">
					<div class="postbox-container" style="float: none;">
						<div class="col-70">
							<h2 style="height:0;margin:0;"><!-- admin notices below this element --></h2>
							<div class="postbox">
								<h3 class="hndle"><?php esc_html_e( 'Quick customize settings', 'webshop' ); ?></h3>
								<div class="inside ws-quick-settings-section" style="padding: 0;margin: 0;">
									<ul>
										<?php foreach ( $customize_options as $customize_option ) : ?>
											<li>
												<a href="<?php echo esc_url( $customize_option['link'] ); ?>" target="_blank">
													<span class="dashicons <?php echo esc_attr( $customize_option['icon'] ); ?>"></span>
													<h4><?php echo esc_html( $customize_option['label'] ); ?></h4>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						</div> <!--/.col-70-->
						<div class="col-30">
							<div class="postbox">
								<h3 class="hndle" ><span class="dashicons dashicons-download"></span><span><?php esc_html_e( 'Starter Demo', 'webshop' ); ?></span></h3>
								<div class="inside">
									<p><?php esc_html_e( 'You do not need to build your store from scratch, WebShop provides a starter demo site.', 'webshop' ); ?></p>
									<p><?php esc_html_e( 'Import demo site and start editing as you like.', 'webshop' ); ?></p>
									<a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=themegrill+demo+importer&tab=search' ) ); ?>"><?php esc_html_e( 'Install ThemeGrill Demo Importer plugin', 'webshop' ); ?></a>
								</div>
							</div>
						</div><!--/.col-30-->
					</div><!--/.postbox-container-->
				</div><!--/.ws-container-->
			</div><!--/.metabox-holder-->
		</div><!--/.wrap-->
		<?php
	}

	/**
	 * Get theme.
	 *
	 * @since 1.0.0
	 *
	 * @return false|WP_Theme
	 */
	public static function get_theme() {

		if ( ! is_child_theme() ) {
			$theme = wp_get_theme();
		} else {
			$theme = wp_get_theme()->parent();
		}

		return $theme;
	}
}

WebShop_Dashboard::instance();
