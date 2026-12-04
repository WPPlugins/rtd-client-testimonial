<?php
/**
 * Front-end and admin assets.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and conditionally enqueues plugin assets.
 */
class RTD_Assets {

	/**
	 * Whether inline variables were already printed.
	 *
	 * @var bool
	 */
	private static $inline_done = false;

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register' ), 5 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ), 20 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin' ) );
		add_action( 'enqueue_block_assets', array( __CLASS__, 'block_assets' ) );
	}

	/**
	 * Register all front-end handles.
	 *
	 * @return void
	 */
	public static function register() {
		wp_register_style( 'rtd-frontend', RTD_URL . 'assets/css/rtd-frontend.css', array(), RTD_VERSION );
		wp_register_script( 'rtd-frontend', RTD_URL . 'assets/js/rtd-frontend.js', array(), RTD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_register_script( 'rtd-form', RTD_URL . 'assets/js/rtd-form.js', array(), RTD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

		wp_localize_script(
			'rtd-frontend',
			'rtdL10n',
			array(
				'videoTitle' => __( 'Testimonial video', 'rtd-client-testimonial' ),
			)
		);

		wp_localize_script(
			'rtd-form',
			'rtdFormL10n',
			array(
				'photoTooLarge' => __( 'The photo must be smaller than 3 MB.', 'rtd-client-testimonial' ),
				'sending'       => __( 'Sending…', 'rtd-client-testimonial' ),
				'unexpected'    => __( 'Unexpected response. Please try again.', 'rtd-client-testimonial' ),
				'success'       => __( 'Thank you! Your testimonial has been submitted.', 'rtd-client-testimonial' ),
				'error'         => __( 'Something went wrong. Please try again.', 'rtd-client-testimonial' ),
				'network'       => __( 'Network error. Please check your connection and try again.', 'rtd-client-testimonial' ),
			)
		);

		wp_register_style( 'rtd-swiper', RTD_URL . 'assets/vendor/swiper/swiper-bundle.min.css', array(), '11.2.10' );
		wp_register_script( 'rtd-swiper', RTD_URL . 'assets/vendor/swiper/swiper-bundle.min.js', array(), '11.2.10', array( 'in_footer' => true, 'strategy' => 'defer' ) );

		if ( rtd_option( 'load_fontawesome', true ) ) {
			wp_register_style( 'rtd-fontawesome', RTD_URL . 'assets/vendor/fontawesome/css/fontawesome.min.css', array(), '7.2.0' );
			wp_register_style( 'rtd-fontawesome-solid', RTD_URL . 'assets/vendor/fontawesome/css/solid.min.css', array( 'rtd-fontawesome' ), '7.2.0' );
			wp_register_style( 'rtd-fontawesome-brands', RTD_URL . 'assets/vendor/fontawesome/css/brands.min.css', array( 'rtd-fontawesome' ), '7.2.0' );
		}
	}

	/**
	 * Detect whether the current page contains a testimonial.
	 *
	 * @return bool
	 */
	public static function needs_assets() {
		if ( is_admin() ) {
			return false;
		}

		if ( rtd_is_elementor_preview() ) {
			return true;
		}

		$post_id = get_queried_object_id();
		$post    = ( is_singular() && $post_id ) ? get_post( $post_id ) : null;

		if ( $post instanceof WP_Post ) {
			if ( RTD_CPT::POST_TYPE === $post->post_type ) {
				return true;
			}

			$shortcodes = array( 'woodebee_testimonial', 'woodebee_testimonial_average', 'woodebee_testimonial_count', 'woodebee_testimonial_form', 'rtd_testimonial', 'rtd_testimonial_average', 'rtd_testimonial_count', 'rtd_testimonial_form' );

			foreach ( $shortcodes as $shortcode ) {
				if ( has_shortcode( $post->post_content, $shortcode ) ) {
					return true;
				}
			}

			if ( function_exists( 'has_block' ) && has_block( 'rtd/testimonial', $post ) ) {
				return true;
			}

			$elementor = get_post_meta( $post_id, '_elementor_data', true );

			if ( $elementor && false !== strpos( (string) $elementor, 'rtd_testimonial' ) ) {
				return true;
			}
		}

		/**
		 * Force plugin assets on pages where detection cannot work (e.g. a
		 * testimonial rendered from a template file).
		 *
		 * @param bool $needs Whether assets are needed.
		 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- rtd is the intentional plugin prefix.
		return (bool) apply_filters( 'rtd_needs_assets', false );
	}

	/**
	 * Enqueue on detected pages.
	 *
	 * @return void
	 */
	public static function maybe_enqueue() {
		if ( self::needs_assets() ) {
			self::enqueue();
		}
	}

	/**
	 * Enqueue the styles and scripts.
	 *
	 * Safe to call late (from a shortcode or widget) because WordPress prints
	 * late styles and footer scripts.
	 *
	 * @param bool $swiper Whether a slider/carousel needs Swiper.
	 * @return void
	 */
	public static function enqueue( $swiper = false ) {
		if ( ! wp_style_is( 'rtd-frontend', 'registered' ) ) {
			self::register();
		}

		wp_enqueue_style( 'rtd-frontend' );
		wp_enqueue_script( 'rtd-frontend' );

		if ( rtd_option( 'load_fontawesome', true ) ) {
			wp_enqueue_style( 'rtd-fontawesome' );
			wp_enqueue_style( 'rtd-fontawesome-solid' );
			wp_enqueue_style( 'rtd-fontawesome-brands' );
		}

		if ( $swiper ) {
			wp_enqueue_style( 'rtd-swiper' );
			wp_enqueue_script( 'rtd-swiper' );
			self::add_dependency( 'styles', 'rtd-frontend', 'rtd-swiper' );
			self::add_dependency( 'scripts', 'rtd-frontend', 'rtd-swiper' );
		}

		self::inline_vars();
	}

	/**
	 * Make a handle depend on another handle.
	 *
	 * @param string $type  styles|scripts.
	 * @param string $handle Dependent handle.
	 * @param string $dep    Dependency handle.
	 * @return void
	 */
	private static function add_dependency( $type, $handle, $dep ) {
		$registry = 'styles' === $type ? wp_styles() : wp_scripts();

		if ( ! $registry || ! isset( $registry->registered[ $handle ] ) || ! isset( $registry->registered[ $dep ] ) ) {
			return;
		}

		if ( ! in_array( $dep, $registry->registered[ $handle ]->deps, true ) ) {
			$registry->registered[ $handle ]->deps[] = $dep;
		}
	}

	/**
	 * Print CSS custom properties derived from the settings.
	 *
	 * @return void
	 */
	public static function inline_vars() {
		if ( self::$inline_done || ! wp_style_is( 'rtd-frontend', 'enqueued' ) ) {
			return;
		}

		self::$inline_done = true;

		$css = sprintf(
			'.rtd{--rtd-accent:%1$s;--rtd-star:%2$s;--rtd-quote:%3$s;--rtd-card-bg:%4$s;--rtd-radius:%5$dpx;--rtd-font-size:%6$dpx;--rtd-avatar:%7$dpx;--rtd-gap:%8$dpx;}',
			rtd_sanitize_hex( rtd_option( 'accent_color' ), '#1a5088' ),
			rtd_sanitize_hex( rtd_option( 'star_color' ), '#f5a623' ),
			rtd_sanitize_hex( rtd_option( 'quote_color' ), '#d7dfe9' ),
			rtd_sanitize_hex( rtd_option( 'card_bg' ), '#ffffff' ),
			(int) rtd_option( 'card_radius' ),
			(int) rtd_option( 'font_size' ),
			(int) rtd_option( 'avatar_size' ),
			(int) rtd_option( 'gap' )
		);

		$custom = (string) rtd_option( 'custom_css' );

		if ( $custom ) {
			$css .= "\n" . $custom;
		}

		wp_add_inline_style( 'rtd-frontend', $css );
	}

	/**
	 * Admin styles for the testimonial screens and settings page.
	 *
	 * @param string $hook Current admin page.
	 * @return void
	 */
	public static function admin( $hook ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$load   = false;
		$editor = false;

		if ( $screen && in_array( $screen->post_type, array( RTD_CPT::POST_TYPE, RTD_Templates::POST_TYPE ), true ) ) {
			$load   = true;
			$editor = in_array( $screen->base, array( 'post', 'post-new' ), true );

			if ( $editor ) {
				wp_enqueue_media();
				wp_enqueue_style( 'wp-color-picker' );
			}
		}

		if ( false !== strpos( (string) $hook, 'rtd-settings' ) ) {
			$load = true;
		}

		if ( ! $load ) {
			return;
		}

		wp_enqueue_style( 'rtd-admin', RTD_URL . 'assets/css/rtd-admin.css', array(), RTD_VERSION );
		wp_enqueue_script( 'rtd-admin', RTD_URL . 'assets/js/rtd-admin.js', $editor ? array( 'wp-color-picker' ) : array(), RTD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

		wp_localize_script(
			'rtd-admin',
			'rtdAdminL10n',
			array(
				'copied' => __( 'Copied!', 'rtd-client-testimonial' ),
			)
		);
	}

	/**
	 * Styles for the block editor canvas.
	 *
	 * `enqueue_block_assets` is the hook WordPress uses to print styles inside
	 * the editor iframe, so the block preview matches the front end.
	 *
	 * @return void
	 */
	public static function block_assets() {
		if ( ! is_admin() ) {
			return;
		}

		if ( ! wp_style_is( 'rtd-frontend', 'registered' ) ) {
			self::register();
		}

		wp_enqueue_style( 'rtd-frontend' );
		wp_enqueue_style( 'rtd-swiper' );

		if ( rtd_option( 'load_fontawesome', true ) ) {
			wp_enqueue_style( 'rtd-fontawesome' );
			wp_enqueue_style( 'rtd-fontawesome-solid' );
			wp_enqueue_style( 'rtd-fontawesome-brands' );
		}
	}
}
