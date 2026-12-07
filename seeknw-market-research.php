<?php
/**
 * Plugin Name: SeekNW Market Research & Intelligence
 * Plugin URI:  https://seeknw.com
 * Description: Collect market feedback, analyse demand, and generate actionable growth strategies for SeekNW. Typeform-style surveys, leads, analytics.
 * Version:     1.3.0
 * Author:      SeekNW
 * Author URI:  https://seeknw.com
 * Text Domain: seeknw-mr
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package SeekNW_Market_Research
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SEEKNW_MR_VERSION', '1.3.0' );
define( 'SEEKNW_MR_FILE', __FILE__ );
define( 'SEEKNW_MR_DIR', plugin_dir_path( __FILE__ ) );
define( 'SEEKNW_MR_URL', plugin_dir_url( __FILE__ ) );
define( 'SEEKNW_MR_BASENAME', plugin_basename( __FILE__ ) );

require_once SEEKNW_MR_DIR . 'includes/class-plugin.php';
require_once SEEKNW_MR_DIR . 'includes/class-db.php';
require_once SEEKNW_MR_DIR . 'includes/class-survey.php';
require_once SEEKNW_MR_DIR . 'includes/class-responses.php';
require_once SEEKNW_MR_DIR . 'includes/class-analytics.php';
require_once SEEKNW_MR_DIR . 'includes/class-admin.php';
require_once SEEKNW_MR_DIR . 'includes/class-frontend.php';
require_once SEEKNW_MR_DIR . 'includes/class-ai.php';
require_once SEEKNW_MR_DIR . 'includes/class-report.php';
require_once SEEKNW_MR_DIR . 'includes/class-seeder.php';

register_activation_hook( __FILE__, array( 'SeekNW_MR_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'SeekNW_MR_Plugin', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'SeekNW_MR_Plugin', 'init' ) );
