<?php
/**
 * Shortcodes.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the public shortcodes.
 */
class RTD_Shortcodes {

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( 'woodebee_testimonial', array( __CLASS__, 'testimonials' ) );
		add_shortcode( 'woodebee_testimonial_average', array( __CLASS__, 'average' ) );
		add_shortcode( 'woodebee_testimonial_count', array( __CLASS__, 'count' ) );

		// Legacy shortcode names kept for backward compatibility.
		add_shortcode( 'rtd_testimonial', array( __CLASS__, 'testimonials' ) );
		add_shortcode( 'rtd_testimonial_average', array( __CLASS__, 'average' ) );
		add_shortcode( 'rtd_testimonial_count', array( __CLASS__, 'count' ) );
	}

	/**
	 * [rtd_testimonial]
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function testimonials( $atts = array() ) {
		return RTD_Renderer::render( $atts );
	}

	/**
	 * Testimonials with a rating.
	 *
	 * @param array $atts Attributes.
	 * @return array
	 */
	private static function rated_ids( $atts ) {
		$atts = shortcode_atts(
			array(
				'category' => '',
			),
			is_array( $atts ) ? $atts : array(),
			'rtd_testimonial_average'
		);

		$args = array(
			'post_type'      => RTD_CPT::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'rtd_rating',
					'value'   => 0,
					'compare' => '>',
					'type'    => 'NUMERIC',
				),
			),
		);

		if ( ! empty( $atts['category'] ) ) {
			$terms = array_filter( array_map( 'sanitize_title', explode( ',', (string) $atts['category'] ) ) );

			if ( $terms ) {
				$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => RTD_CPT::TAX_CAT,
						'field'    => 'slug',
						'terms'    => $terms,
					),
				);
			}
		}

		return get_posts( $args );
	}

	/**
	 * [rtd_testimonial_average]
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function average( $atts = array() ) {
		$atts = shortcode_atts(
			array(
				'category'   => '',
				'show_stars' => 'yes',
				'decimals'   => 1,
			),
			is_array( $atts ) ? $atts : array(),
			'rtd_testimonial_average'
		);

		$ids = self::rated_ids( $atts );

		if ( ! $ids ) {
			return '';
		}

		$total = 0;

		foreach ( $ids as $id ) {
			$total += (float) rtd_meta( $id, 'rtd_rating', 0 );
		}

		$average  = $total / count( $ids );
		$decimals = max( 0, min( 2, (int) $atts['decimals'] ) );
		$output   = '<span class="rtd-average" data-rtd-average>';
		$output  .= '<span class="rtd-average__value">' . esc_html( number_format_i18n( $average, $decimals ) ) . '</span>';

		if ( RTD_Renderer::to_bool( $atts['show_stars'] ) ) {
			$output .= rtd_rating_html( $average, 'rtd-average__stars' );
		}

		$output .= '<span class="rtd-average__out">' . esc_html__( 'out of 5', 'rtd-client-testimonial' ) . '</span>';
		$output .= '</span>';

		RTD_Assets::enqueue();

		return $output;
	}

	/**
	 * [rtd_testimonial_count]
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function count( $atts = array() ) {
		$atts = shortcode_atts(
			array(
				'category' => '',
			),
			is_array( $atts ) ? $atts : array(),
			'rtd_testimonial_count'
		);

		$args = array(
			'post_type'      => RTD_CPT::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		);

		if ( ! empty( $atts['category'] ) ) {
			$terms = array_filter( array_map( 'sanitize_title', explode( ',', (string) $atts['category'] ) ) );

			if ( $terms ) {
				$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => RTD_CPT::TAX_CAT,
						'field'    => 'slug',
						'terms'    => $terms,
					),
				);
			}
		}

		$ids = get_posts( $args );

		return '<span class="rtd-count">' . esc_html( number_format_i18n( count( $ids ) ) ) . '</span>';
	}
}
