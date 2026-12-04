<?php
/**
 * Elementor integration.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Elementor category and widgets.
 */
class RTD_Elementor {

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register' ) );
	}

	/**
	 * Add the WoodeBee widget category.
	 *
	 * @param object $elements_manager Elementor elements manager.
	 * @return void
	 */
	public static function category( $elements_manager ) {
		if ( ! method_exists( $elements_manager, 'add_category' ) ) {
			return;
		}

		$elements_manager->add_category(
			'rtd',
			array(
				'title' => __( 'RTD Testimonials', 'rtd-client-testimonial' ),
				'icon'  => 'fa fa-quote-left',
			)
		);
	}

	/**
	 * Register the widgets.
	 *
	 * @param object $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public static function register( $widgets_manager ) {
		if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
			return;
		}

		require_once RTD_DIR . 'includes/class-rtd-elementor-base.php';
		require_once RTD_DIR . 'includes/class-rtd-elementor-widget.php';
		require_once RTD_DIR . 'includes/class-rtd-elementor-video-widget.php';

		$classes = array( 'RTD_Elementor_Widget', 'RTD_Elementor_Video_Widget' );

		foreach ( $classes as $class ) {
			if ( ! class_exists( $class ) ) {
				continue;
			}

			$widget = new $class();

			if ( method_exists( $widgets_manager, 'register' ) ) {
				$widgets_manager->register( $widget );
			} elseif ( method_exists( $widgets_manager, 'register_widget_type' ) ) {
				$widgets_manager->register_widget_type( $widget );
			}
		}
	}
}
