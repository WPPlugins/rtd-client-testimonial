<?php
/**
 * Gutenberg block (dynamic, no build step).
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the testimonial block.
 */
class RTD_Block {

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 20 );
	}

	/**
	 * Register the block and its editor script.
	 *
	 * @return void
	 */
	public static function register() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		wp_register_script(
			'rtd-block',
			RTD_URL . 'blocks/testimonial/index.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n', 'wp-server-side-render' ),
			RTD_VERSION,
			true
		);

		$template_choices = array(
			array(
				'value' => '',
				'label' => __( 'Custom settings', 'rtd-client-testimonial' ),
			),
		);

		foreach ( RTD_Templates::choices() as $slug => $name ) {
			$template_choices[] = array(
				'value' => $slug,
				'label' => $name,
			);
		}

		wp_localize_script(
			'rtd-block',
			'rtdBlockData',
			array(
				'templates' => $template_choices,
			)
		);

		wp_set_script_translations( 'rtd-block', 'rtd-client-testimonial', RTD_DIR . 'languages' );

		register_block_type(
			'rtd/testimonial',
			array(
				'api_version'     => 3,
				'title'           => __( 'Testimonials', 'rtd-client-testimonial' ),
				'description'     => __( 'Display client testimonials as a slider, carousel or grid.', 'rtd-client-testimonial' ),
				'category'        => 'widgets',
				'icon'            => 'format-quote',
				'keywords'        => array( 'testimonial', 'review', 'quote' ),
				'editor_script'   => 'rtd-block',
				'attributes'      => array(
					'template' => array(
						'type'    => 'string',
						'default' => '',
					),
					'layout'   => array(
						'type'    => 'string',
						'default' => 'slider',
					),
					'columns'  => array(
						'type'    => 'number',
						'default' => 3,
					),
					'limit'    => array(
						'type'    => 'number',
						'default' => 6,
					),
					'category' => array(
						'type'    => 'string',
						'default' => '',
					),
					'orderby'  => array(
						'type'    => 'string',
						'default' => 'menu_order',
					),
					'order'    => array(
						'type'    => 'string',
						'default' => 'ASC',
					),
					'heading'  => array(
						'type'    => 'string',
						'default' => '',
					),
				),
				'render_callback' => array( __CLASS__, 'render' ),
				'supports'        => array(
					'html'  => false,
					'align' => array( 'wide', 'full' ),
				),
			)
		);
	}

	/**
	 * Server-side render.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render( $attributes = array() ) {
		$attributes = is_array( $attributes ) ? $attributes : array();
		$atts       = array();

		if ( ! empty( $attributes['template'] ) ) {
			// A template provides every display option. Manual block attributes
			// are intentionally ignored so their defaults cannot override it.
			$atts['template'] = $attributes['template'];
		} else {
			$atts = array(
				'layout'   => isset( $attributes['layout'] ) ? $attributes['layout'] : 'slider',
				'columns'  => isset( $attributes['columns'] ) ? $attributes['columns'] : 3,
				'limit'    => isset( $attributes['limit'] ) ? $attributes['limit'] : 6,
				'category' => isset( $attributes['category'] ) ? $attributes['category'] : '',
				'orderby'  => isset( $attributes['orderby'] ) ? $attributes['orderby'] : 'menu_order',
				'order'    => isset( $attributes['order'] ) ? $attributes['order'] : 'ASC',
				'heading'  => isset( $attributes['heading'] ) ? $attributes['heading'] : '',
			);
		}

		return RTD_Renderer::render( $atts );
	}
}
