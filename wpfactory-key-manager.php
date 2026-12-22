<?php
/**
 * WPFactory Key Manager - Bootstrap.
 *
 * @version 1.1.2
 * @since   1.0.0
 *
 * @author  WPFactory
 */

// Prevent PUC autoload conflicts by loading the full library before Composer classmaps. (e.g. "Discount Rules and Dynamic Pricing for WooCommerce")
if ( file_exists( __DIR__ . '/includes/lib/plugin-update-checker/plugin-update-checker.php' ) ) {
	spl_autoload_register(
		function ( $class ) {
			if ( 0 !== strpos( $class, 'YahnisElsts\\PluginUpdateChecker\\' ) ) {
				return;
			}

			require_once __DIR__ . '/includes/lib/plugin-update-checker/plugin-update-checker.php';

			if ( class_exists( $class, false ) ) {
				return true;
			}
		},
		true,
		true
	);
}

if ( ! function_exists( 'wpf_key_manager' ) ) {

	/**
	 * Returns the main instance of WPFKM to prevent the need to use globals.
	 *
	 * @version 1.0.4
	 * @since   1.0.0
	 *
	 * @return void|WPFKM|null
	 */
	function wpf_key_manager() {
		_deprecated_function( __FUNCTION__, '1.0.4', 'wpfactory_key_manager' );
		return wpfactory_key_manager();
	}
}

if ( ! function_exists( 'wpfactory_key_manager' ) ) {

	/**
	 * Returns the main instance of WPFKM to prevent the need to use globals.
	 *
	 * @version 1.1.2
	 * @since   1.0.4
	 *
	 * @return void|WPFKM|null
	 */
	function wpfactory_key_manager() {
		if ( function_exists( 'alg_wpcodefactory_helper' ) ) {
			return;
		}

		defined( 'ABSPATH' ) || exit;

		defined( 'WPFKM_UPDATE_SERVER' ) || define( 'WPFKM_UPDATE_SERVER', 'https://updates.wpfactory.com' );

		defined( 'WPFKM_WEBSITE_URL' ) || define( 'WPFKM_WEBSITE_URL', 'https://wpfactory.com' );

		defined( 'WPFKM_VERSION' ) || define( 'WPFKM_VERSION', '1.1.2' );

		defined( 'WPFKM_FILE' ) || define( 'WPFKM_FILE', __FILE__ );

		return WPFKM::instance();
	}
}