<?php
/**
 * Plugin Name: Client Testimonials – Customer Reviews & Ratings, Testimonial Slider, Video Testimonials
 * Plugin URI:  https://wordpress.org/plugins/rtd-client-testimonial/
 * Description: Collect customer reviews and testimonials, display average ratings, and showcase feedback anywhere on your website.
 * Version:     2.0.1
 * Author:      Zihadul Islam
 * Author URI:  https://profiles.wordpress.org/rootdesign/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rtd-client-testimonial
 * Domain Path: /languages
 * Requires at least: 6.3
 * Requires PHP: 7.0
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Prevent direct browsing.
}

define( 'RTD_VERSION', '2.0.1' );
define( 'RTD_TEMPLATES_VERSION', '1' );
define( 'RTD_FILE', __FILE__ );
define( 'RTD_DIR', plugin_dir_path( __FILE__ ) );
define( 'RTD_URL', plugin_dir_url( __FILE__ ) );

require_once RTD_DIR . 'includes/helpers.php';
require_once RTD_DIR . 'includes/class-rtd-meta-fields.php';
require_once RTD_DIR . 'includes/class-rtd-cpt.php';
require_once RTD_DIR . 'includes/class-rtd-templates.php';
require_once RTD_DIR . 'includes/class-rtd-metabox.php';
require_once RTD_DIR . 'includes/class-rtd-template-metabox.php';
require_once RTD_DIR . 'includes/class-rtd-settings.php';
require_once RTD_DIR . 'includes/class-rtd-assets.php';
require_once RTD_DIR . 'includes/class-rtd-renderer.php';
require_once RTD_DIR . 'includes/class-rtd-shortcodes.php';
require_once RTD_DIR . 'includes/class-rtd-floating.php';
require_once RTD_DIR . 'includes/class-rtd-form.php';
require_once RTD_DIR . 'includes/class-rtd-review-notice.php';
require_once RTD_DIR . 'includes/class-rtd-admin.php';
require_once RTD_DIR . 'includes/class-rtd-block.php';
require_once RTD_DIR . 'includes/class-rtd-elementor.php';
require_once RTD_DIR . 'includes/class-rtd-plugin.php';

register_activation_hook( __FILE__, array( 'RTD_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'RTD_Plugin', 'deactivate' ) );

RTD_Plugin::instance();
