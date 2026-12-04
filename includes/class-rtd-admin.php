<?php
/**
 * Admin-facing tweaks.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small admin improvements that do not belong to a specific screen.
 */
class RTD_Admin {

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'post_updated_messages', array( __CLASS__, 'messages' ) );
		add_filter( 'plugin_row_meta', array( __CLASS__, 'row_meta' ), 10, 2 );
	}

	/**
	 * Friendlier post update messages.
	 *
	 * @param array $messages Messages.
	 * @return array
	 */
	public static function messages( $messages ) {
		$post = get_post();

		if ( ! $post || RTD_CPT::POST_TYPE !== $post->post_type ) {
			return $messages;
		}

		$permalink = get_permalink( $post->ID );
		$view      = $permalink
			? sprintf( ' <a href="%s">%s</a>', esc_url( $permalink ), esc_html__( 'View testimonial', 'rtd-client-testimonial' ) )
			: '';

		$messages[ RTD_CPT::POST_TYPE ] = array(
			0  => '',
			1  => __( 'Testimonial updated.', 'rtd-client-testimonial' ) . $view,
			2  => __( 'Custom field updated.', 'rtd-client-testimonial' ),
			3  => __( 'Custom field deleted.', 'rtd-client-testimonial' ),
			4  => __( 'Testimonial updated.', 'rtd-client-testimonial' ),
			5  => isset( $_GET['revision'] ) ? __( 'Testimonial restored from revision.', 'rtd-client-testimonial' ) : __( 'Testimonial updated.', 'rtd-client-testimonial' ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			6  => __( 'Testimonial published.', 'rtd-client-testimonial' ) . $view,
			7  => __( 'Testimonial saved.', 'rtd-client-testimonial' ),
			8  => __( 'Testimonial submitted.', 'rtd-client-testimonial' ) . $view,
			9  => __( 'Testimonial scheduled.', 'rtd-client-testimonial' ) . $view,
			10 => __( 'Testimonial draft updated.', 'rtd-client-testimonial' ) . $view,
		);

		return $messages;
	}

	/**
	 * Extra links on the Plugins screen.
	 *
	 * @param array  $links Plugin links.
	 * @param string $file  Plugin file.
	 * @return array
	 */
	public static function row_meta( $links, $file ) {
		if ( plugin_basename( RTD_FILE ) !== $file ) {
			return $links;
		}

		$links[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'edit.php?post_type=' . RTD_CPT::POST_TYPE ) ),
			esc_html__( 'Testimonials', 'rtd-client-testimonial' )
		);

		$links[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'edit.php?post_type=' . RTD_Templates::POST_TYPE ) ),
			esc_html__( 'Templates', 'rtd-client-testimonial' )
		);

		return $links;
	}
}
