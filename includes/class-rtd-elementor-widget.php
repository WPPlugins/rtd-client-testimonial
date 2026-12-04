<?php
/**
 * Elementor widget: Testimonials.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Testimonials widget for Elementor.
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- rtd is the intentional plugin prefix.
class RTD_Elementor_Widget extends RTD_Elementor_Base {

	/**
	 * Widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'rtd_testimonial';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Testimonials (Wbee)', 'rtd-client-testimonial' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-testimonial';
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'testimonial', 'review', 'quote', 'slider', 'grid' );
	}
}
