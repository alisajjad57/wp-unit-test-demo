<?php
/**
 * Plugin Name: WP Unit Test Demo
 * Description: A learning sandbox plugin used to demonstrate PHPUnit testing patterns for WordPress plugins (CPT, taxonomy, post meta, shortcodes, repository queries, pure helper classes).
 * Version:     1.0.0
 * Author:      You
 * Text Domain: wputd
 *
 * This plugin intentionally mixes two kinds of classes so you can see both
 * testing styles:
 *
 *   1. "Pure" classes (WPUTD_Pricing, WPUTD_Validator) that do NOT touch
 *      WordPress functions. These can be tested with plain PHPUnit and run
 *      in milliseconds, no database needed.
 *
 *   2. "WordPress-aware" classes (WPUTD_Book_CPT, WPUTD_Book_Repository,
 *      WPUTD_Shortcodes) that call WP functions (register_post_type,
 *      WP_Query, get_post_meta, etc). These need WP_UnitTestCase, which
 *      spins up a real (temporary) WordPress + database for each test.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'WPUTD_VERSION', '1.0.0' );
define( 'WPUTD_PLUGIN_FILE', __FILE__ );
define( 'WPUTD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPUTD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once WPUTD_PLUGIN_DIR . 'includes/class-pricing.php';
require_once WPUTD_PLUGIN_DIR . 'includes/class-validator.php';
require_once WPUTD_PLUGIN_DIR . 'includes/class-book-cpt.php';
require_once WPUTD_PLUGIN_DIR . 'includes/class-book-repository.php';
require_once WPUTD_PLUGIN_DIR . 'includes/class-shortcodes.php';
require_once WPUTD_PLUGIN_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'WPUTD_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'WPUTD_Plugin', 'deactivate' ) );

// Boot the plugin.
WPUTD_Plugin::instance();
