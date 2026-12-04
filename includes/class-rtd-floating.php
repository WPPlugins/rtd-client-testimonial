<?php
/**
 * Floating average rating badge.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a fixed average-rating badge on the front end.
 */
class RTD_Floating {

	/**
	 * Cached rating totals for the current request.
	 *
	 * @var array|null
	 */
	private static $stats = null;

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ), 21 );
		add_action( 'wp_footer', array( __CLASS__, 'render' ), 19 );
	}

	/**
	 * Allowed corner positions.
	 *
	 * @return array
	 */
	private static function positions() {
		return array( 'bottom-right', 'bottom-left', 'top-right', 'top-left' );
	}

	/**
	 * Whether the badge should be shown on the current request.
	 *
	 * @return bool
	 */
	public static function should_display() {
		if ( is_admin() || is_feed() || is_robots() || is_trackback() || is_404() ) {
			return false;
		}

		if ( ! rtd_option( 'float_rating', false ) ) {
			return false;
		}

		$pages = (string) rtd_option( 'float_pages', 'all' );

		if ( 'front' === $pages && ! is_front_page() ) {
			return false;
		}

		if ( 'inner' === $pages && is_front_page() ) {
			return false;
		}

		return true;
	}

	/**
	 * Load the badge stylesheet when the badge may be displayed.
	 *
	 * @return void
	 */
	public static function maybe_enqueue() {
		if ( self::should_display() && self::stats()['count'] > 0 ) {
			RTD_Assets::enqueue();
		}
	}

	/**
	 * Average rating and number of rated testimonials.
	 *
	 * @return array{total: float, count: int, average: float}
	 */
	private static function stats() {
		if ( null !== self::$stats ) {
			return self::$stats;
		}

		$stats = array(
			'total'   => 0.0,
			'count'   => 0,
			'average' => 0.0,
		);

		$ids = get_posts(
			array(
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
			)
		);

		if ( $ids ) {
			update_meta_cache( 'post', $ids );
		}

		foreach ( $ids as $id ) {
			$rating = (float) rtd_meta( $id, 'rtd_rating', 0 );

			if ( $rating > 0 ) {
				$stats['total'] += $rating;
				$stats['count']++;
			}
		}

		if ( $stats['count'] > 0 ) {
			$stats['average'] = $stats['total'] / $stats['count'];
		}

		self::$stats = $stats;

		return $stats;
	}

	/**
	 * Print the badge in the footer.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! self::should_display() ) {
			return;
		}

		$stats = self::stats();

		if ( $stats['count'] < 1 ) {
			return;
		}

		$position = (string) rtd_option( 'float_position', 'bottom-right' );
		$position = in_array( $position, self::positions(), true ) ? $position : 'bottom-right';
		$theme    = 'dark' === rtd_option( 'float_theme', 'light' ) ? 'dark' : 'light';
		$offset_y = max( 0, min( 1000, (int) rtd_option( 'float_offset_y', 24 ) ) );
		$offset_x = max( 0, min( 1000, (int) rtd_option( 'float_offset_x', 24 ) ) );
		$decimals = 1;
		$average  = number_format_i18n( $stats['average'], $decimals );
		$label    = sprintf(
			/* translators: 1: average rating, 2: number of reviews. */
			_n( 'Average rating %1$s out of 5 from %2$s review', 'Average rating %1$s out of 5 from %2$s reviews', $stats['count'], 'rtd-client-testimonial' ),
			$average,
			number_format_i18n( $stats['count'] )
		);

		RTD_Assets::enqueue();

		printf(
			'<aside class="rtd rtd-float rtd-float--%1$s rtd-float--%2$s" style="%3$s" role="complementary" aria-label="%4$s">',
			esc_attr( $position ),
			esc_attr( $theme ),
			esc_attr( sprintf( '--rtd-float-x:%dpx;--rtd-float-y:%dpx;', $offset_x, $offset_y ) ),
			esc_attr( $label )
		);

		echo '<span class="rtd-float__value">' . esc_html( $average ) . '</span>';
		echo '<span class="rtd-float__details">';
		echo rtd_rating_html( $stats['average'], 'rtd-float__stars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( rtd_option( 'float_show_count', true ) ) {
			printf(
				'<span class="rtd-float__meta">%s</span>',
				esc_html(
					sprintf(
						/* translators: %s: number of reviews. */
						_n( '%s review', '%s reviews', $stats['count'], 'rtd-client-testimonial' ),
						number_format_i18n( $stats['count'] )
					)
				)
			);
		}

		echo '</span>';
		echo '</aside>';
	}
}
