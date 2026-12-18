<?php
/**
 * Plugin Name: Pk Google Analytics
 * Plugin URI: https://pkplugins.com/wordress-google-analytics/
 * Description: Easily insert Google Analytics or other tracking codes into the header or footer of your WordPress website. No account connection, verification, or complex settings required. Enable or disable tracking code anytime.
 * Version: 4.0
 * Requires at least: 5.6
 * Tested up to: 7.2
 * Requires PHP: 7.4
 * Author: Pradnyankur Nikam
 * Author URI: https://pkplugins.com/
 * Text Domain: phpsword-google-analytics
 * Domain Path: /languages
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package Pk_Google_Analytics
 */

// Restrict direct access to the file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'PK_GA_VERSION' ) ) {
	define( 'PK_GA_VERSION', '4.0' );
}

if ( ! defined( 'PK_GA_PLUGIN_FILE' ) ) {
	define( 'PK_GA_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'PK_GA_PLUGIN_DIR' ) ) {
	define( 'PK_GA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'PK_GA_PLUGIN_URL' ) ) {
	define( 'PK_GA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

// Include core plugin class.
require_once PK_GA_PLUGIN_DIR . 'includes/class-pk-analytics.php';

// Load admin menu only in the WordPress admin area.
if ( is_admin() ) {
	require_once PK_GA_PLUGIN_DIR . 'admin/more-plugins.php';
	require_once PK_GA_PLUGIN_DIR . 'admin/admin-menu.php';
}
