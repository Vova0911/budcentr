<?php
/**
 * WebShop customizer class for theme customize options.
 *
 * Class WebShop_Customizer_FrameWork
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 3.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Include the Typography control fonts file.
require dirname( __FILE__ ) . '/class-webshop-fonts.php';
require dirname( __FILE__ ) . '/class-webshop-generate-fonts.php';

/**
 * WebShop customizer class.
 *
 * Class WebShop_Customizer_FrameWork
 */
class WebShop_Customizer_FrameWork {

	/**
	 * Customizer Dependency Array.
	 *
	 * @var array
	 */
	public static $dependency_array = array();

	/**
	 * All groups parent-child relation array data.
	 *
	 * @var array
	 */
	public static $group_configs = array();

	/**
	 * Customizer setup constructor.
	 *
	 * WebShop_Customizer_FrameWork constructor.
	 */
	public function __construct() {

		// Include the custom extending customize panels and sections files for customize options.
		add_action( 'customize_register', array( $this, 'customize_custom_panels_sections_includes' ) );

		// Include the custom controls for customize options.
		add_action( 'customize_register', array( $this, 'customize_custom_controls_includes' ) );

		// Register WebShop customize panels, sections and controls type.
		add_action( 'customize_register', array( $this, 'register_panels_sections_controls' ) );

		// Include the required customize options.
		add_action( 'customize_register', array( $this, 'get_customizer_configurations' ) );

		// Include the required register customize settings array.
		add_action( 'customize_register', array( $this, 'register_customize_settings' ) );

		// Include the required customizer sanitizations, callbacks and partials files.
		add_action( 'customize_register', array( $this, 'customize_sanitize_callback_include' ) );

		// Enqueue the required scripts for the custom customize controls for extending panels, sections and controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_customize_controls' ) );

		// Enqueue the preview JS for customize options.
		add_action( 'customize_preview_init', array( $this, 'customize_preview_js' ) );

	}

	/**
	 * Include the required files for extending the custom Customize controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function customize_custom_panels_sections_includes( $wp_customize ) {

		// Include the required customizer nested panels and sections files.
		require dirname( __FILE__ ) . '/extend-customizer/class-webshop-wp-customize-panel.php';
		require dirname( __FILE__ ) . '/extend-customizer/class-webshop-wp-customize-section.php';
		require dirname( __FILE__ ) . '/extend-customizer/class-webshop-wp-customize-separator.php';
		require dirname( __FILE__ ) . '/extend-customizer/class-webshop-upsell-section.php';

	}

	/**
	 * Include the required files for extending the custom Customize controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */

	/**
	 * Include the required files for extending the custom Customize controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function customize_custom_controls_includes( $wp_customize ) {

		// Include the customize base controls file.
		require dirname( __FILE__ ) . '/custom-controls/class-webshop-customize-base-control.php';
		require dirname( __FILE__ ) . '/custom-controls/class-webshop-customize-base-additional-control.php';

		// Include the required customize controls file.
		require dirname( __FILE__ ) . '/custom-controls/radio-image/class-webshop-radio-image-control.php';
		require dirname( __FILE__ ) . '/custom-controls/heading/class-webshop-heading-control.php';
		require dirname( __FILE__ ) . '/custom-controls/navigate/class-webshop-navigate-control.php';
		require dirname( __FILE__ ) . '/custom-controls/editor/class-webshop-editor-control.php';
		require dirname( __FILE__ ) . '/custom-controls/gradient/class-webshop-gradient-control.php';
		require dirname( __FILE__ ) . '/custom-controls/color/class-webshop-color-control.php';
		require dirname( __FILE__ ) . '/custom-controls/buttonset/class-webshop-buttonset-control.php';
		require dirname( __FILE__ ) . '/custom-controls/toggle/class-webshop-toggle-control.php';
		require dirname( __FILE__ ) . '/custom-controls/divider/class-webshop-divider-control.php';
		require dirname( __FILE__ ) . '/custom-controls/slider/class-webshop-slider-control.php';
		require dirname( __FILE__ ) . '/custom-controls/custom/class-webshop-custom-control.php';
		require dirname( __FILE__ ) . '/custom-controls/dropdown-categories/class-webshop-dropdown-categories-control.php';
		require dirname( __FILE__ ) . '/custom-controls/background/class-webshop-background-control.php';
		require dirname( __FILE__ ) . '/custom-controls/typography/class-webshop-typography-control.php';
		require dirname( __FILE__ ) . '/custom-controls/hidden/class-webshop-hidden-control.php';
		require dirname( __FILE__ ) . '/custom-controls/sortable/class-webshop-sortable-control.php';
		require dirname( __FILE__ ) . '/custom-controls/group/class-webshop-group-control.php';
		require dirname( __FILE__ ) . '/custom-controls/title/class-webshop-title-control.php';
		require dirname( __FILE__ ) . '/custom-controls/dimensions/class-webshop-dimensions-control.php';
		require dirname( __FILE__ ) . '/custom-controls/upgrade/class-webshop-upgrade-control.php';
		require dirname( __FILE__ ) . '/custom-controls/fontawesome/class-webshop-fontawesome-control.php';

	}

	/**
	 * Register WebShop customize panels, sections and controls type.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function register_panels_sections_controls( $wp_customize ) {

		// Register panels and sections.
		$wp_customize->register_panel_type( 'WebShop_WP_Customize_Panel' );
		$wp_customize->register_section_type( 'WebShop_WP_Customize_Section' );
		$wp_customize->register_section_type( 'WebShop_WP_Customize_Separator' );
		$wp_customize->register_panel_type( 'WebShop_WP_Customize_Panel' );
		$wp_customize->register_section_type( 'WebShop_Upsell_Section' );

		// Overrides sanitize callback if theme supports custom-background.
		if ( current_theme_supports( 'custom-background' ) ) {

			remove_filter(
				'customize_sanitize_background_color',
				$wp_customize->get_setting( 'background_color' )->sanitize_callback
			);

			$wp_customize->get_setting( 'background_color' )->sanitize_callback = array(
				'WebShop_Customizer_FrameWork_Sanitizes',
				'sanitize_alpha_color',
			);

			add_filter(
				'customize_sanitize_background_color',
				array( 'WebShop_Customizer_FrameWork_Sanitizes', 'sanitize_alpha_color' ),
				10,
				2
			);
		}

		// Overrides sanitize callback if theme supports custom-header.
		if ( current_theme_supports( 'custom-header' ) ) {

			remove_filter(
				'customize_sanitize_header_textcolor',
				$wp_customize->get_setting( 'header_textcolor' )->sanitize_callback
			);

			$wp_customize->get_setting( 'header_textcolor' )->sanitize_callback = array(
				'WebShop_Customizer_FrameWork_Sanitizes',
				'sanitize_alpha_color',
			);

			add_filter(
				'customize_sanitize_header_textcolor',
				array( 'WebShop_Customizer_FrameWork_Sanitizes', 'sanitize_alpha_color' ),
				10,
				2
			);
		}

		/**
		 * Register controls.
		 */
		/**
		 * WordPress default controls.
		 */
		// Checkbox control.
		WebShop_Customize_Base_Control::add_control(
			'checkbox',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_checkbox',
				),
			)
		);

		// Radio control.
		WebShop_Customize_Base_Control::add_control(
			'radio',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_radio_select',
				),
			)
		);

		// Select control.
		WebShop_Customize_Base_Control::add_control(
			'select',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_radio_select',
				),
			)
		);

		// Text control.
		WebShop_Customize_Base_Control::add_control(
			'text',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_nohtml',
				),
			)
		);

		// Number control.
		WebShop_Customize_Base_Control::add_control(
			'number',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_number',
				),
			)
		);

		// Email control.
		WebShop_Customize_Base_Control::add_control(
			'email',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_email',
				),
			)
		);

		// URL control.
		WebShop_Customize_Base_Control::add_control(
			'url',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_url',
				),
			)
		);

		// Textarea control.
		WebShop_Customize_Base_Control::add_control(
			'textarea',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_html',
				),
			)
		);

		// Dropdown pages control.
		WebShop_Customize_Base_Control::add_control(
			'dropdown-pages',
			array(
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_dropdown_pages',
				),
			)
		);

		// Color control.
		WebShop_Customize_Base_Control::add_control(
			'color',
			array(
				'callback'          => 'WP_Customize_Color_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_hex_color',
				),
			)
		);

		// Image upload control.
		WebShop_Customize_Base_Control::add_control(
			'image',
			array(
				'callback'          => 'WP_Customize_Image_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_image_upload',
				),
			)
		);

		/**
		 * Controls created via the theme.
		 */
		// Radio image control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-radio-image',
			array(
				'callback'          => 'WebShop_Radio_Image_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_radio_select',
				),
			)
		);

		// Heading control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-heading',
			array(
				'callback'          => 'WebShop_Heading_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_false_values',
				),
			)
		);

		// Navigate control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-navigate',
			array(
				'callback'          => 'WebShop_Navigate_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_false_values',
				),
			)
		);

		// Editor control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-editor',
			array(
				'callback'          => 'WebShop_Editor_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_html',
				),
			)
		);

		// Color control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-color',
			array(
				'callback'          => 'WebShop_Color_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_alpha_color',
				),
			)
		);

		// Buttonset control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-buttonset',
			array(
				'callback'          => 'WebShop_Buttonset_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_radio_select',
				),
			)
		);

		// Toggle control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-toggle',
			array(
				'callback'          => 'WebShop_Toggle_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_checkbox',
				),
			)
		);

		// Divider control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-divider',
			array(
				'callback'          => 'WebShop_Divider_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_false_values',
				),
			)
		);

		// Slider control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-slider',
			array(
				'callback'          => 'WebShop_Slider_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_number',
				),
			)
		);

		// Custom control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-custom',
			array(
				'callback'          => 'WebShop_Custom_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_false_values',
				),
			)
		);

		// Dropdown categories control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-dropdown-categories',
			array(
				'callback'          => 'WebShop_Dropdown_Categories_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_dropdown_categories',
				),
			)
		);

		// Background control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-background',
			array(
				'callback'          => 'WebShop_Background_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_background',
				),
			)
		);

		// Typography control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-typography',
			array(
				'callback'          => 'WebShop_Typography_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_typography',
				),
			)
		);

		// Gradient control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-gradient',
			array(
				'callback'          => 'WebShop_Gradient_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_gradient',
				),
			)
		);

		// Hidden control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-hidden',
			array(
				'callback'          => 'WebShop_Hidden_Control',
				'sanitize_callback' => '',
			)
		);

		// Sortable control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-sortable',
			array(
				'callback'          => 'WebShop_Sortable_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_sortable',
				),
			)
		);

		// Group control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-group',
			array(
				'callback' => 'WebShop_Group_Control',
			)
		);

		// Title control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-title',
			array(
				'callback' => 'WebShop_Title_Control',
			)
		);

		// Dimensions control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-dimensions',
			array(
				'callback' => 'WebShop_Dimensions_Control',
			)
		);

		// Upgrade control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-upgrade',
			array(
				'callback' => 'WebShop_Upgrade_Control',
			)
		);

		// Fontawesome control.
		WebShop_Customize_Base_Control::add_control(
			'webshop-fontawesome',
			array(
				'callback'          => 'WebShop_Fontawesome_Control',
				'sanitize_callback' => array(
					'WebShop_Customizer_FrameWork_Sanitizes',
					'sanitize_radio_select',
				),
			)
		);
	}

	/**
	 * Include the required customize options.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 *
	 * @return array Customizer options for registering panels, sections as well as controls.
	 */
	public function get_customizer_configurations( $wp_customize ) {

		/**
		 * Filter for customizer options.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_customizer_options', array(), $wp_customize );

	}

	/**
	 * Return default values for the Customize Configurations.
	 *
	 * @return array
	 */
	public function get_webshop_customizer_default_configuration() {

		$default_configuration = array(
			'priority'             => null,
			'title'                => null,
			'label'                => null,
			'name'                 => null,
			'type'                 => null,
			'description'          => null,
			'capability'           => 'edit_theme_options',
			'datastore_type'       => 'theme_mod',
			'settings'             => null,
			'active_callback'      => null,
			'sanitize_callback'    => null,
			'sanitize_js_callback' => null,
			'theme_supports'       => null,
			'transport'            => null,
			'default'              => null,
			'selector'             => null,
			'webshop_fields'      => array(),
		);

		/**
		 * Filter for customizer default configuration.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_customizer_default_configuration', $default_configuration );

	}

	/**
	 * Process and Register Customizer Panels, Sections, Settings and Controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Reference to WP_Customize_Manager.
	 *
	 * @return void
	 */
	public function register_customize_settings( $wp_customize ) {

		$configurations = $this->get_customizer_configurations( $wp_customize );

		foreach ( $configurations as $key => $config ) {
			$config = wp_parse_args(
				$config,
				$this->get_webshop_customizer_default_configuration()
			);

			switch ( $config['type'] ) {

				case 'panel':
					// Remove `panel` type from configuration for registering it in different way.
					unset( $config['type'] );

					$this->register_panel( $config, $wp_customize );

					break;

				case 'section':
					// Remove `section` type from configuration for registering it in different way.
					unset( $config['type'] );

					$this->register_section( $config, $wp_customize );

					break;

				case 'sub-control':
					// Remove `sub-control` type from configuration for registering it in different way.
					unset( $config['type'] );

					$this->register_sub_control_setting( $config, $wp_customize );

					break;

				case 'control':
					// Remove `control` type from configuration for registering it in different way.
					unset( $config['type'] );

					$this->register_setting_control( $config, $wp_customize );

					break;
			}
		}

	}

	/**
	 * Register Customizer Panel.
	 *
	 * @param array                $config       Customize options configuration settings.
	 * @param WP_Customize_Manager $wp_customize Instance of WP_Customize_Manager.
	 *
	 * @return void
	 */
	public function register_panel( $config, $wp_customize ) {

		$wp_customize->add_panel(
			new WebShop_WP_Customize_Panel(
				$wp_customize,
				$config['name'],
				$config
			)
		);

	}

	/**
	 * Register Customizer Section.
	 *
	 * @param array                $config       Customize options configuration settings.
	 * @param WP_Customize_Manager $wp_customize Instance of WP_Customize_Manager.
	 *
	 * @return void
	 */
	public function register_section( $config, $wp_customize ) {

		$section_callback = isset( $config['section_callback'] ) ? $config['section_callback'] : 'WebShop_WP_Customize_Section';

		$wp_customize->add_section(
			new $section_callback(
				$wp_customize,
				$config['name'],
				$config
			)
		);

	}

	/**
	 * Register Customizer Sub Control.
	 *
	 * @param array                $config       Customize options configuration settings.
	 * @param WP_Customize_Manager $wp_customize Instance of WP_Customize_Manager.
	 *
	 * @return void
	 */
	public function register_sub_control_setting( $config, $wp_customize ) {

		$sub_control_name = $config['name'];

		if ( isset( $wp_customize->get_control( $sub_control_name )->id ) ) {
			return;
		}

		$parent = $config['parent'];
		$tab    = ( isset( $config['tab'] ) ) ? $config['tab'] : '';

		if ( empty( self::$group_configs[ $parent ] ) ) {
			self::$group_configs[ $parent ] = array();
		}

		if ( array_key_exists( 'tab', $config ) ) {
			self::$group_configs[ $parent ]['tabs'][ $tab ][] = $config;
		} else {
			self::$group_configs[ $parent ][] = $config;
		}

		// For adding settings.
		$sanitize_callback = isset( $config['sanitize_callback'] ) ? $config['sanitize_callback'] : WebShop_Customize_Base_Control::get_sanitize_callback( $config['control'] );
		$transport         = isset( $config['transport'] ) ? $config['transport'] : 'refresh';
		$customize_config  = array(
			'name'              => $sub_control_name,
			/**
			 * Filter for data store type.
			 *
			 * @since 1.0.0
			 */
			'datastore_type'    => apply_filters( 'webshop_customize_datastore_type', 'theme_mod' ),
			'control'           => 'webshop-hidden',
			'section'           => $config['section'],
			'default'           => $config['default'],
			'transport'         => $transport,
			'sanitize_callback' => $sanitize_callback,
		);

		$wp_customize->add_setting(
			$customize_config['name'],
			array(
				'default'           => $customize_config['default'],
				'type'              => $customize_config['datastore_type'],
				'transport'         => $customize_config['transport'],
				'sanitize_callback' => $customize_config['sanitize_callback'],
			)
		);

		// For adding controls.
		$control_type = WebShop_Customize_Base_Control::get_control_instance( $customize_config['control'] );

		if ( false !== $control_type ) {
			$wp_customize->add_control(
				new $control_type(
					$wp_customize,
					$customize_config['name'],
					$customize_config
				)
			);
		} else {
			$wp_customize->add_control(
				$customize_config['name'],
				$customize_config
			);
		}

	}

	/**
	 * Register Customizer Control.
	 *
	 * @param array                $config       Customize options configuration settings.
	 * @param WP_Customize_Manager $wp_customize Instance of WP_Customize_Manager.
	 *
	 * @return void
	 */
	public function register_setting_control( $config, $wp_customize ) {

		// For adding settings.
		$sanitize_callback = isset( $config['sanitize_callback'] ) ? $config['sanitize_callback'] : WebShop_Customize_Base_Control::get_sanitize_callback( $config['control'] );
		$transport         = isset( $config['transport'] ) ? $config['transport'] : 'refresh';

		if ( 'webshop-group' === $config['control'] ) {
			$sanitize_callback = false;
		}

		$wp_customize->add_setting(
			$config['name'],
			array(
				'default'           => $config['default'],
				'type'              => $config['datastore_type'],
				'transport'         => $transport,
				'sanitize_callback' => $sanitize_callback,
			)
		);

		// For adding controls.
		$control_type   = WebShop_Customize_Base_Control::get_control_instance( $config['control'] );
		$config['type'] = $config['control'];

		if ( false !== $control_type ) {
			$wp_customize->add_control(
				new $control_type(
					$wp_customize,
					$config['name'],
					$config
				)
			);
		} else {
			$wp_customize->add_control(
				$config['name'],
				$config
			);
		}

		// For adding selective refresh.
		$selective_refresh = isset( $config['partial'] ) ? true : false;
		$render_callback   = isset( $config['partial']['render_callback'] ) ? $config['partial']['render_callback'] : '';

		if ( $selective_refresh ) {

			if ( isset( $wp_customize->selective_refresh ) ) {
				$wp_customize->selective_refresh->add_partial(
					$config['name'],
					array(
						'selector'        => $config['partial']['selector'],
						'render_callback' => $render_callback,
					)
				);
			}
		}

		// For dependency array.
		if ( isset( $config['dependency'] ) ) {
			$this->update_dependency_array( $config['name'], $config['dependency'] );
		}

	}

	/**
	 * Update dependency in the dependency array for controls and sections.
	 *
	 * @param string $key        Name of the Setting/Control for which the dependency is added.
	 * @param array  $dependency Dependency of the $name Setting/Control.
	 *
	 * @return void
	 */
	private function update_dependency_array( $key, $dependency ) {
		self::$dependency_array[ $key ] = $dependency;
	}

	/**
	 * Get dependency array.
	 *
	 * @return array Dependencies discovered when registering controls and settings.
	 */
	private function get_dependency_array() {
		return self::$dependency_array;
	}

	/**
	 * Include the required customizer sanitization, callbacks and partials file.
	 */
	public function customize_sanitize_callback_include() {

		require dirname( __FILE__ ) . '/class-webshop-customizer-sanitizes.php';
		require dirname( __FILE__ ) . '/class-webshop-customizer-callbacks.php';

	}

	/**
	 * Enqueue custom scripts for customize panels, sections and controls.
	 */
	public function enqueue_customize_controls() {

		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		/**
		 * Enqueue required Customize Controls CSS files.
		 */
		// Extend customizer CSS file.
		wp_enqueue_style(
			'webshop-extend-customizer',
			$this->get_assets_url() . '/assets/css/extend-customizer' . $suffix . '.css',
			array(),
			WEBSHOP_VERSION
		);
		wp_style_add_data( 'webshop-extend-customizer', 'rtl', 'replace' );

		/**
		 * Enqueue required Customize Controls JS files.
		 */
		// Extend customizer JS file.
		wp_enqueue_script(
			'webshop-extend-customizer',
			$this->get_assets_url() . '/assets/js/extend-customizer' . $suffix . '.js',
			array(
				'jquery',
			),
			WEBSHOP_VERSION,
			true
		);

		// Customizer controls toggle JS file.
		wp_enqueue_script(
			'webshop-customizer-controls-toggle',
			$this->get_assets_url() . '/assets/js/customizer-controls-toggle' . $suffix . '.js',
			array(),
			WEBSHOP_VERSION,
			true
		);

		// Customizer controls JS file.
		wp_enqueue_script(
			'webshop-customizer-controls',
			$this->get_assets_url() . '/assets/js/customizer-controls' . $suffix . '.js',
			array(
				'webshop-customizer-controls-toggle',
			),
			WEBSHOP_VERSION,
			true
		);

		// Customizer dependency control JS file.
		wp_enqueue_script(
			'webshop-customizer-dependency',
			$this->get_assets_url() . '/assets/js/customizer-dependency' . $suffix . '.js',
			array(
				'webshop-customizer-controls-toggle',
				'webshop-customizer-controls',
				'webshop-extend-customizer',
			),
			WEBSHOP_VERSION,
			true
		);

		// Localize for customizer controls toggle.
		wp_localize_script(
			'webshop-customizer-controls-toggle',
			'WebShopCustomizerControlsToggle',
			$this->get_dependency_array()
		);

	}

	/**
	 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
	 *
	 * @since WebShop 3.0.0
	 */
	public function customize_preview_js() {

		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		wp_enqueue_script(
			'webshop-customizer',
			$this->get_assets_url() . '/assets/js/customize-preview' . $suffix . '.js',
			array(
				'customize-preview',
			),
			WEBSHOP_VERSION,
			true
		);

	}

	public function get_assets_url() {
		// Get correct URL and path to wp-content.
		$content_url = untrailingslashit( dirname( dirname( get_stylesheet_directory_uri() ) ) );
		$content_dir = wp_normalize_path( untrailingslashit( WP_CONTENT_DIR ) );

		$url = str_replace( $content_dir, $content_url, wp_normalize_path( __DIR__ ) );
		$url = set_url_scheme( $url );

		return $url;
	}

}

return new WebShop_Customizer_FrameWork();
