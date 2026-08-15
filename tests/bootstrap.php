<?php
/**
 * PHPUnit bootstrap file.
 *
 * This is the file that connects PHPUnit to a real (temporary) WordPress
 * install + database, created earlier by bin/install-wp-tests.sh.
 *
 * Flow:
 *   1. Find the WP test library (installed by install-wp-tests.sh).
 *   2. Load its own bootstrap, which loads WordPress itself.
 *   3. Before WP finishes loading, hook 'muplugins_loaded' to load OUR
 *      plugin file, so register_post_type() etc. run for every test.
 */

// install-wp-tests.sh installs the test library here by default.
// Override with: export WP_TESTS_DIR=/path/to/wordpress-tests-lib
$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
	$_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $_tests_dir . '/includes/functions.php' ) ) {
	echo "Could not find $_tests_dir/includes/functions.php\n";
	echo "Have you run bin/install-wp-tests.sh yet? See README.md.\n";
	exit( 1 );
}

// Composer autoloader (phpunit, yoast/phpunit-polyfills, etc).
require_once dirname( __DIR__ ) . '/vendor/autoload.php';

require_once $_tests_dir . '/includes/functions.php';

/**
 * Manually load the plugin being tested.
 */
function _wputd_manually_load_plugin() {
	require dirname( __DIR__ ) . '/wp-unit-test-demo.php';
}
tests_add_filter( 'muplugins_loaded', '_wputd_manually_load_plugin' );

// Start up the WP testing environment.
require $_tests_dir . '/includes/bootstrap.php';
