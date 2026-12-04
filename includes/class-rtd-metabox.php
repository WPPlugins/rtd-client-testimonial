<?php
/**
 * Testimonial details meta box.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the testimonial details meta box.
 */
class RTD_Metabox {

	const NONCE_ACTION = 'rtd_save_testimonial_details';
	const NONCE_NAME   = 'rtd_testimonial_details_nonce';

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add' ) );
		add_action( 'save_post_' . RTD_CPT::POST_TYPE, array( __CLASS__, 'save' ), 10, 2 );
	}

	/**
	 * Register the meta box.
	 *
	 * @return void
	 */
	public static function add() {
		add_meta_box(
			'rtd_testimonial_details',
			__( 'Testimonial details', 'rtd-client-testimonial' ),
			array( __CLASS__, 'render' ),
			RTD_CPT::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Render the meta box.
	 *
	 * @param WP_Post $post Post object.
	 * @return void
	 */
	public static function render( $post ) {
		RTD_Meta_Fields::nonce( self::NONCE_ACTION, self::NONCE_NAME );

		$post_id = $post->ID;
		$get     = static function ( $key, $default = '' ) use ( $post_id ) {
			$value = get_post_meta( $post_id, $key, true );

			if ( '' === $value || null === $value || false === $value ) {
				return $default;
			}

			return $value;
		};

		echo '<div class="rtd-metabox">';

		RTD_Meta_Fields::section( __( 'General', 'rtd-client-testimonial' ) );

		RTD_Meta_Fields::text(
			array(
				'id'          => 'client_name',
				'label'       => __( 'Client name', 'rtd-client-testimonial' ),
				'description' => __( 'Leave empty to use the post title.', 'rtd-client-testimonial' ),
				'value'       => $get( 'client_name' ),
				'placeholder' => __( 'Jane Doe', 'rtd-client-testimonial' ),
			)
		);

		RTD_Meta_Fields::text(
			array(
				'id'          => 'client_Designation',
				'label'       => __( 'Designation', 'rtd-client-testimonial' ),
				'description' => __( 'Job title or role, e.g. "CEO, Acme Ltd".', 'rtd-client-testimonial' ),
				'value'       => $get( 'client_Designation' ),
				'placeholder' => __( 'CEO, Acme Ltd', 'rtd-client-testimonial' ),
			)
		);

		RTD_Meta_Fields::text(
			array(
				'id'    => 'rtd_company',
				'label' => __( 'Company', 'rtd-client-testimonial' ),
				'value' => $get( 'rtd_company' ),
			)
		);

		RTD_Meta_Fields::media(
			array(
				'id'           => 'rtd_company_logo',
				'label'        => __( 'Company logo', 'rtd-client-testimonial' ),
				'description'  => __( 'Optional. Shown next to the reviewer details.', 'rtd-client-testimonial' ),
				'value'        => $get( 'rtd_company_logo' ),
				'frame_title'  => __( 'Choose company logo', 'rtd-client-testimonial' ),
				'frame_button' => __( 'Use logo', 'rtd-client-testimonial' ),
				'select_label' => __( 'Choose logo', 'rtd-client-testimonial' ),
			)
		);

		RTD_Meta_Fields::text(
			array(
				'id'         => 'rtd_website',
				'label'      => __( 'Website', 'rtd-client-testimonial' ),
				'value'      => $get( 'rtd_website' ),
				'input_type' => 'url',
			)
		);

		RTD_Meta_Fields::text(
			array(
				'id'          => 'rtd_email',
				'label'       => __( 'Email (private)', 'rtd-client-testimonial' ),
				'description' => __( 'Never shown on the front end. Useful for your records.', 'rtd-client-testimonial' ),
				'value'       => $get( 'rtd_email' ),
				'input_type'  => 'email',
			)
		);

		RTD_Meta_Fields::section( __( 'Links & Social', 'rtd-client-testimonial' ) );

		$socials = array(
			'linkedin'  => __( 'LinkedIn URL', 'rtd-client-testimonial' ),
			'facebook'  => __( 'Facebook URL', 'rtd-client-testimonial' ),
			'x'         => __( 'X / Twitter URL', 'rtd-client-testimonial' ),
			'instagram' => __( 'Instagram URL', 'rtd-client-testimonial' ),
		);

		foreach ( $socials as $network => $label ) {
			RTD_Meta_Fields::text(
				array(
					'id'         => 'rtd_social_' . $network,
					'label'      => $label,
					'value'      => $get( 'rtd_social_' . $network ),
					'input_type' => 'url',
				)
			);
		}

		RTD_Meta_Fields::section( __( 'Review', 'rtd-client-testimonial' ) );

		$rating = (string) $get( 'rtd_rating' );
		$rating = in_array( $rating, array( '1', '2', '3', '4', '5' ), true ) ? $rating : '';

		RTD_Meta_Fields::select(
			array(
				'id'      => 'rtd_rating',
				'label'   => __( 'Star rating', 'rtd-client-testimonial' ),
				'value'   => $rating,
				'none'    => __( 'No rating', 'rtd-client-testimonial' ),
				'options' => array(
					'5' => __( '5 stars', 'rtd-client-testimonial' ),
					'4' => __( '4 stars', 'rtd-client-testimonial' ),
					'3' => __( '3 stars', 'rtd-client-testimonial' ),
					'2' => __( '2 stars', 'rtd-client-testimonial' ),
					'1' => __( '1 star', 'rtd-client-testimonial' ),
				),
			)
		);

		RTD_Meta_Fields::date(
			array(
				'id'    => 'rtd_date',
				'label' => __( 'Date of experience', 'rtd-client-testimonial' ),
				'value' => $get( 'rtd_date' ),
			)
		);

		RTD_Meta_Fields::checkbox(
			array(
				'id'          => 'rtd_featured',
				'label'       => __( 'Featured', 'rtd-client-testimonial' ),
				'value'       => $get( 'rtd_featured' ),
				'description' => __( 'Pin this testimonial to the top of listings.', 'rtd-client-testimonial' ),
			)
		);

		RTD_Meta_Fields::section( __( 'Video testimonial', 'rtd-client-testimonial' ) );

		$video_type = (string) $get( 'rtd_video_type', 'auto' );
		$video_type = in_array( $video_type, array( 'auto', 'youtube', 'vimeo', 'file' ), true ) ? $video_type : 'auto';

		RTD_Meta_Fields::select(
			array(
				'id'      => 'rtd_video_type',
				'label'   => __( 'Video source', 'rtd-client-testimonial' ),
				'value'   => $video_type,
				'options' => array(
					'auto'    => __( 'Detect automatically', 'rtd-client-testimonial' ),
					'youtube' => __( 'YouTube', 'rtd-client-testimonial' ),
					'vimeo'   => __( 'Vimeo', 'rtd-client-testimonial' ),
					'file'    => __( 'Self-hosted file (MP4/WebM)', 'rtd-client-testimonial' ),
				),
			)
		);

		RTD_Meta_Fields::text(
			array(
				'id'          => 'rtd_video_url',
				'label'       => __( 'Video URL', 'rtd-client-testimonial' ),
				'description' => __( 'YouTube, Vimeo or a media library file URL.', 'rtd-client-testimonial' ),
				'value'       => $get( 'rtd_video_url' ),
				'input_type'  => 'url',
			)
		);

		RTD_Meta_Fields::media(
			array(
				'id'           => 'rtd_video_poster',
				'label'        => __( 'Video poster', 'rtd-client-testimonial' ),
				'description'  => __( 'Optional cover image. YouTube thumbnails are used automatically.', 'rtd-client-testimonial' ),
				'value'        => $get( 'rtd_video_poster' ),
				'frame_title'  => __( 'Choose video poster', 'rtd-client-testimonial' ),
				'frame_button' => __( 'Use poster', 'rtd-client-testimonial' ),
				'select_label' => __( 'Choose poster', 'rtd-client-testimonial' ),
			)
		);

		if ( class_exists( 'WooCommerce' ) ) {
			RTD_Meta_Fields::section( __( 'Product', 'rtd-client-testimonial' ) );

			$product_id = absint( $get( 'rtd_product_id' ) );

			RTD_Meta_Fields::select(
				array(
					'id'          => 'rtd_product_id',
					'label'       => __( 'Linked product', 'rtd-client-testimonial' ),
					'description' => __( 'Links the testimonial to a WooCommerce product.', 'rtd-client-testimonial' ),
					'value'       => $product_id ? (string) $product_id : '',
					'none'        => __( 'None', 'rtd-client-testimonial' ),
					'options'     => self::product_options(),
				)
			);
		}

		RTD_Meta_Fields::section(
			__( 'Style', 'rtd-client-testimonial' ),
			__( 'Leave empty to use the colours from the plugin settings.', 'rtd-client-testimonial' )
		);

		RTD_Meta_Fields::color(
			array(
				'id'    => 'name_colorpicker',
				'label' => __( 'Name colour', 'rtd-client-testimonial' ),
				'value' => $get( 'name_colorpicker' ),
			)
		);

		RTD_Meta_Fields::color(
			array(
				'id'    => 'designation_colorpicker',
				'label' => __( 'Designation colour', 'rtd-client-testimonial' ),
				'value' => $get( 'designation_colorpicker' ),
			)
		);

		echo '</div>';
	}

	/**
	 * Save the meta values.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @return void
	 */
	public static function save( $post_id, $post ) {
		if ( ! RTD_Meta_Fields::verify( self::NONCE_NAME, self::NONCE_ACTION, $post_id ) ) {
			return;
		}

		if ( ! $post || RTD_CPT::POST_TYPE !== $post->post_type ) {
			return;
		}

		foreach ( array( 'client_name', 'client_Designation', 'rtd_company' ) as $key ) {
			if ( RTD_Meta_Fields::has( $key ) ) {
				update_post_meta( $post_id, $key, sanitize_text_field( RTD_Meta_Fields::posted( $key ) ) );
			}
		}

		$url_fields = array(
			'rtd_website',
			'rtd_social_linkedin',
			'rtd_social_facebook',
			'rtd_social_x',
			'rtd_social_instagram',
			'rtd_video_url',
		);

		foreach ( $url_fields as $key ) {
			if ( RTD_Meta_Fields::has( $key ) ) {
				update_post_meta( $post_id, $key, esc_url_raw( RTD_Meta_Fields::posted( $key ), array( 'http', 'https' ) ) );
			}
		}

		if ( RTD_Meta_Fields::has( 'rtd_email' ) ) {
			update_post_meta( $post_id, 'rtd_email', sanitize_email( RTD_Meta_Fields::posted( 'rtd_email' ) ) );
		}

		if ( RTD_Meta_Fields::has( 'rtd_company_logo' ) ) {
			update_post_meta( $post_id, 'rtd_company_logo', absint( RTD_Meta_Fields::posted( 'rtd_company_logo' ) ) );
		}

		if ( RTD_Meta_Fields::has( 'rtd_video_poster' ) ) {
			update_post_meta( $post_id, 'rtd_video_poster', absint( RTD_Meta_Fields::posted( 'rtd_video_poster' ) ) );
		}

		if ( RTD_Meta_Fields::has( 'rtd_rating' ) ) {
			$rating = sanitize_text_field( RTD_Meta_Fields::posted( 'rtd_rating' ) );
			$rating = in_array( $rating, array( '1', '2', '3', '4', '5' ), true ) ? $rating : '';
			update_post_meta( $post_id, 'rtd_rating', $rating );
		}

		if ( RTD_Meta_Fields::has( 'rtd_date' ) ) {
			$date = sanitize_text_field( RTD_Meta_Fields::posted( 'rtd_date' ) );
			$date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : '';
			update_post_meta( $post_id, 'rtd_date', $date );
		}

		if ( RTD_Meta_Fields::has( 'rtd_featured' ) ) {
			update_post_meta( $post_id, 'rtd_featured', 'on' );
		} else {
			delete_post_meta( $post_id, 'rtd_featured' );
		}

		if ( RTD_Meta_Fields::has( 'rtd_video_type' ) ) {
			$type = sanitize_text_field( RTD_Meta_Fields::posted( 'rtd_video_type' ) );
			$type = in_array( $type, array( 'auto', 'youtube', 'vimeo', 'file' ), true ) ? $type : 'auto';
			update_post_meta( $post_id, 'rtd_video_type', $type );
		}

		if ( RTD_Meta_Fields::has( 'rtd_product_id' ) ) {
			update_post_meta( $post_id, 'rtd_product_id', absint( RTD_Meta_Fields::posted( 'rtd_product_id' ) ) );
		}

		foreach ( array( 'name_colorpicker', 'designation_colorpicker' ) as $key ) {
			if ( RTD_Meta_Fields::has( $key ) ) {
				$color = sanitize_hex_color( RTD_Meta_Fields::posted( $key ) );
				update_post_meta( $post_id, $key, $color ? $color : '' );
			}
		}
	}

	/**
	 * Product choices for the linked product field.
	 *
	 * @return array
	 */
	private static function product_options() {
		$options = array();

		if ( ! function_exists( 'wc_get_products' ) ) {
			return $options;
		}

		$products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 300,
				'orderby' => 'title',
				'order'   => 'ASC',
				'return'  => 'objects',
			)
		);

		foreach ( $products as $product ) {
			$options[ $product->get_id() ] = $product->get_name();
		}

		return $options;
	}
}
