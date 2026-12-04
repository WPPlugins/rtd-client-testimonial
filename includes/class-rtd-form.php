<?php
/**
 * Front-end testimonial submission form.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the form and handles the AJAX submission.
 */
class RTD_Form {

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( 'woodebee_testimonial_form', array( __CLASS__, 'render' ) );
		add_shortcode( 'rtd_testimonial_form', array( __CLASS__, 'render' ) );

		add_action( 'wp_ajax_rtd_submit_testimonial', array( __CLASS__, 'handle' ) );
		add_action( 'wp_ajax_nopriv_rtd_submit_testimonial', array( __CLASS__, 'handle' ) );
	}

	/**
	 * Render the form.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public static function render( $atts = array() ) {
		$atts = shortcode_atts(
			array(
				'heading'      => __( 'Share your experience', 'rtd-client-testimonial' ),
				'button'       => __( 'Submit testimonial', 'rtd-client-testimonial' ),
				'category'     => '',
				'show_company' => 'yes',
				'show_video'   => 'yes',
				'show_photo'   => 'yes',
				'class'        => '',
			),
			is_array( $atts ) ? $atts : array(),
			'woodebee_testimonial_form'
		);

		RTD_Assets::enqueue();
		wp_enqueue_script( 'rtd-form' );

		$categories = get_terms(
			array(
				'taxonomy'   => RTD_CPT::TAX_CAT,
				'hide_empty' => false,
			)
		);

		$user = wp_get_current_user();

		$form = array(
			'id'           => wp_unique_id( 'rtd-form-' ),
			'action'       => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'rtd_submit_testimonial' ),
			'heading'      => (string) $atts['heading'],
			'button'       => (string) $atts['button'],
			'categories'   => is_wp_error( $categories ) ? array() : $categories,
			'preselected'  => sanitize_title( (string) $atts['category'] ),
			'show_company' => RTD_Renderer::to_bool( $atts['show_company'] ),
			'show_video'   => RTD_Renderer::to_bool( $atts['show_video'] ),
			'show_photo'   => RTD_Renderer::to_bool( $atts['show_photo'] ),
			'class'        => implode( ' ', array_filter( array_map( 'sanitize_html_class', explode( ' ', (string) $atts['class'] ) ) ) ),
			'name'         => $user->exists() ? $user->display_name : '',
			'email'        => $user->exists() ? $user->user_email : '',
			'privacy'      => function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : '',
		);

		ob_start();
		include RTD_DIR . 'templates/form.php';

		return (string) ob_get_clean();
	}

	/**
	 * Handle the AJAX submission.
	 *
	 * @return void
	 */
	public static function handle() {
		if ( ! check_ajax_referer( 'rtd_submit_testimonial', 'rtd_nonce', false ) ) {
			self::error( __( 'Your session has expired. Please reload the page and try again.', 'rtd-client-testimonial' ), 403 );
		}

		// Honeypot: accept silently so bots do not learn the rule.
		if ( ! empty( $_POST['rtd_hp'] ) ) {
			wp_send_json_success( array( 'message' => self::success_message() ) );
		}

		$timestamp = isset( $_POST['rtd_ts'] ) ? absint( $_POST['rtd_ts'] ) : 0;

		if ( ! $timestamp || ( time() - $timestamp ) < 3 ) {
			self::error( __( 'Please take a moment to complete the form.', 'rtd-client-testimonial' ) );
		}

		$rate_key = 'rtd_form_' . md5( self::ip_hash() );

		if ( get_transient( $rate_key ) ) {
			self::error( __( 'You have already submitted a testimonial. Please wait a minute before trying again.', 'rtd-client-testimonial' ), 429 );
		}

		$name        = isset( $_POST['rtd_name'] ) ? sanitize_text_field( wp_unslash( $_POST['rtd_name'] ) ) : '';
		$email       = isset( $_POST['rtd_email'] ) ? sanitize_email( wp_unslash( $_POST['rtd_email'] ) ) : '';
		$designation = isset( $_POST['rtd_designation'] ) ? sanitize_text_field( wp_unslash( $_POST['rtd_designation'] ) ) : '';
		$company     = isset( $_POST['rtd_company'] ) ? sanitize_text_field( wp_unslash( $_POST['rtd_company'] ) ) : '';
		$website_raw = isset( $_POST['rtd_website'] ) ? sanitize_text_field( wp_unslash( $_POST['rtd_website'] ) ) : '';
		$content     = isset( $_POST['rtd_content'] ) ? sanitize_textarea_field( wp_unslash( $_POST['rtd_content'] ) ) : '';
		$rating      = isset( $_POST['rtd_rating'] ) ? absint( $_POST['rtd_rating'] ) : 0;
		$video_raw   = isset( $_POST['rtd_video'] ) ? sanitize_text_field( wp_unslash( $_POST['rtd_video'] ) ) : '';
		$category    = isset( $_POST['rtd_category'] ) ? absint( $_POST['rtd_category'] ) : 0;
		$consent     = ! empty( $_POST['rtd_consent'] );

		$website = $website_raw ? esc_url_raw( $website_raw ) : '';
		$video   = $video_raw ? esc_url_raw( $video_raw ) : '';

		if ( '' === $name || '' === $email || '' === $content ) {
			self::error( __( 'Please fill in your name, email and testimonial.', 'rtd-client-testimonial' ) );
		}

		// Enforce the same limits on the server that the form sets in the browser.
		if ( self::length( $name ) > 100 || self::length( $email ) > 190 || self::length( $designation ) > 120 || self::length( $company ) > 120 ) {
			self::error( __( 'One of the fields is too long. Please shorten it and try again.', 'rtd-client-testimonial' ) );
		}

		if ( self::length( $website_raw ) > 2083 || self::length( $video_raw ) > 2083 ) {
			self::error( __( 'One of the URLs is too long. Please use a shorter link.', 'rtd-client-testimonial' ) );
		}

		if ( ! is_email( $email ) ) {
			self::error( __( 'Please enter a valid email address.', 'rtd-client-testimonial' ) );
		}

		if ( $website_raw && ! $website ) {
			self::error( __( 'Please enter a valid website URL.', 'rtd-client-testimonial' ) );
		}

		if ( $video_raw && ! $video ) {
			self::error( __( 'Please enter a valid video URL.', 'rtd-client-testimonial' ) );
		}

		if ( $rating < 1 || $rating > 5 ) {
			self::error( __( 'Please choose a star rating.', 'rtd-client-testimonial' ) );
		}

		if ( ! $consent ) {
			self::error( __( 'Please agree to the testimonial being published.', 'rtd-client-testimonial' ) );
		}

		$content_length = function_exists( 'mb_strlen' ) ? mb_strlen( $content ) : strlen( $content );

		if ( $content_length < 10 ) {
			self::error( __( 'Please write at least 10 characters.', 'rtd-client-testimonial' ) );
		}

		if ( $content_length > 5000 ) {
			self::error( __( 'Your testimonial is too long. Please keep it under 5000 characters.', 'rtd-client-testimonial' ) );
		}

		$photo     = isset( $_FILES['rtd_photo'] ) && is_array( $_FILES['rtd_photo'] ) ? $_FILES['rtd_photo'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- file array is validated below.
		$has_photo = ! empty( $photo['name'] ) && isset( $photo['tmp_name'], $photo['size'], $photo['error'] );

		if ( $has_photo ) {
			if ( ! empty( $photo['error'] ) ) {
				self::error( __( 'The photo could not be uploaded. Please try again.', 'rtd-client-testimonial' ) );
			}

			if ( (int) $photo['size'] > 3 * MB_IN_BYTES ) {
				self::error( __( 'The photo must be smaller than 3 MB.', 'rtd-client-testimonial' ) );
			}

			$checked = wp_check_filetype_and_ext( $photo['tmp_name'], $photo['name'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- file type is validated on the next line.

			if ( empty( $checked['type'] ) || ! in_array( $checked['type'], array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
				self::error( __( 'Please upload a JPG, PNG or WebP image.', 'rtd-client-testimonial' ) );
			}
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => RTD_CPT::POST_TYPE,
				'post_status'  => 'pending',
				'post_title'   => $name,
				'post_content' => $content,
				'post_excerpt' => wp_trim_words( $content, 30 ),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			self::error( __( 'Your testimonial could not be saved. Please try again.', 'rtd-client-testimonial' ), 500 );
		}

		update_post_meta( $post_id, 'client_name', $name );
		update_post_meta( $post_id, 'client_Designation', $designation );
		update_post_meta( $post_id, 'rtd_company', $company );
		update_post_meta( $post_id, 'rtd_website', $website );
		update_post_meta( $post_id, 'rtd_email', $email );
		update_post_meta( $post_id, 'rtd_rating', (string) $rating );
		update_post_meta( $post_id, 'rtd_date', wp_date( 'Y-m-d' ) );
		update_post_meta( $post_id, '_rtd_submission', 1 );

		if ( $video ) {
			update_post_meta( $post_id, 'rtd_video_url', $video );
			update_post_meta( $post_id, 'rtd_video_type', 'auto' );
		}

		if ( $category && term_exists( $category, RTD_CPT::TAX_CAT ) ) {
			wp_set_object_terms( $post_id, array( (int) $category ), RTD_CPT::TAX_CAT );
		}

		if ( $has_photo ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			$attachment_id = media_handle_upload(
				'rtd_photo',
				$post_id,
				array(),
				array(
					'test_form' => false,
					'mimes'     => array(
						'jpg|jpeg|jpe' => 'image/jpeg',
						'png'          => 'image/png',
						'webp'         => 'image/webp',
					),
				)
			);

			if ( is_wp_error( $attachment_id ) ) {
				wp_delete_post( $post_id, true );
				self::error( __( 'The photo could not be uploaded. Please try again.', 'rtd-client-testimonial' ) );
			}

			set_post_thumbnail( $post_id, (int) $attachment_id );
		}

		self::notify_admin( $post_id, $name, $email, $rating, $content );

		set_transient( $rate_key, 1, MINUTE_IN_SECONDS );

		wp_send_json_success( array( 'message' => self::success_message() ) );
	}

	/**
	 * Email the site admin about a new submission.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $name    Reviewer name.
	 * @param string $email   Reviewer email.
	 * @param int    $rating  Rating.
	 * @param string $content Testimonial text.
	 * @return void
	 */
	private static function notify_admin( $post_id, $name, $email, $rating, $content ) {
		$admin_email = get_option( 'admin_email' );

		if ( ! $admin_email ) {
			return;
		}

		$subject = sprintf(
			/* translators: %s: reviewer name. */
			__( 'New testimonial from %s', 'rtd-client-testimonial' ),
			$name
		);

		$lines = array(
			__( 'A new testimonial is waiting for review.', 'rtd-client-testimonial' ),
			'',
			sprintf( /* translators: %s: reviewer name. */ __( 'Name: %s', 'rtd-client-testimonial' ), $name ),
			sprintf( /* translators: %s: reviewer email. */ __( 'Email: %s', 'rtd-client-testimonial' ), $email ),
			sprintf( /* translators: %d: rating. */ __( 'Rating: %d/5', 'rtd-client-testimonial' ), $rating ),
			'',
			$content,
			'',
			__( 'Review it:', 'rtd-client-testimonial' ) . ' ' . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ),
		);

		wp_mail(
			$admin_email,
			$subject,
			implode( "\n", $lines ),
			array( 'Content-Type: text/plain; charset=UTF-8' )
		);
	}

	/**
	 * Success message.
	 *
	 * @return string
	 */
	private static function success_message() {
		return __( 'Thank you! Your testimonial has been submitted and is awaiting review.', 'rtd-client-testimonial' );
	}

	/**
	 * Multibyte-safe string length.
	 *
	 * @param string $value Value.
	 * @return int
	 */
	private static function length( $value ) {
		return function_exists( 'mb_strlen' ) ? mb_strlen( (string) $value ) : strlen( (string) $value );
	}

	/**
	 * Privacy-friendly IP hash for rate limiting.
	 *
	 * @return string
	 */
	private static function ip_hash() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		return wp_hash( $ip . '|rtd-form' );
	}

	/**
	 * Send an error response.
	 *
	 * @param string $message Message.
	 * @param int    $status  HTTP status.
	 * @return void
	 */
	private static function error( $message, $status = 400 ) {
		wp_send_json_error( array( 'message' => $message ), $status );
	}
}
