<?php
/**
 * Plugin bootstrap.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wires the plugin classes together.
 */
final class RTD_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var RTD_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the instance.
	 *
	 * @return RTD_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Hook everything up.
	 */
	private function __construct() {
		add_action( 'admin_init', array( $this, 'maybe_seed_templates' ), 30 );
		add_action( 'init', array( $this, 'maybe_flush' ), 35 );

		RTD_CPT::init();
		RTD_Templates::init();
		RTD_Metabox::init();
		RTD_Template_Metabox::init();
		RTD_Settings::init();
		RTD_Assets::init();
		RTD_Shortcodes::init();
		RTD_Floating::init();
		RTD_Form::init();
		RTD_Review_Notice::init();
		RTD_Admin::init();
		RTD_Block::init();
		RTD_Elementor::init();
	}

	/**
	 * Add any new default templates after an update.
	 *
	 * @return void
	 */
	public function maybe_seed_templates() {
		if ( get_option( RTD_Templates::VERSION_OPTION ) === RTD_TEMPLATES_VERSION ) {
			return;
		}

		RTD_Templates::seed();
	}

	/**
	 * Flush rewrite rules once after activation.
	 *
	 * @return void
	 */
	public function maybe_flush() {
		if ( ! get_option( 'rtd_flush_rewrite' ) ) {
			return;
		}

		flush_rewrite_rules( false );
		delete_option( 'rtd_flush_rewrite' );
	}

	/**
	 * Activation routine.
	 *
	 * @return void
	 */
	public static function activate() {
		RTD_CPT::register();

		if ( false === get_option( RTD_Settings::OPTION ) ) {
			add_option( RTD_Settings::OPTION, rtd_default_settings() );
		}

		RTD_Templates::seed();

		update_option( 'rtd_flush_rewrite', 1 );
		flush_rewrite_rules( false );
	}

	/**
	 * Deactivation routine.
	 *
	 * @return void
	 */
	public static function deactivate() {
		flush_rewrite_rules( false );
		delete_option( 'rtd_flush_rewrite' );
	}
}
