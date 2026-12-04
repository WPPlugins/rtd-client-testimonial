<?php
/**
 * Elementor widget: Video Testimonials.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Video-only testimonials widget for Elementor.
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- rtd is the intentional plugin prefix.
class RTD_Elementor_Video_Widget extends RTD_Elementor_Base {

	/**
	 * Widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'rtd_video_testimonial';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Video Testimonials (Wbee)', 'rtd-client-testimonial' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-video-playlist';
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'testimonial', 'video', 'review', 'story' );
	}

	/**
	 * Only render testimonials that have a video.
	 *
	 * @return bool
	 */
	protected function is_video_widget() {
		return true;
	}
}
