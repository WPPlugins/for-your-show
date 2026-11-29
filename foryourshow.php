<?php
/**
 * Plugin Name:       For Your Show - Community Theatre Listing
 * Plugin URI:        https://foryourshow.com/developers
 * Description:       Show your theatre company's shows, auditions and volunteer opportunities from For Your Show on your website. Updates automatically.
 * Version:           0.1.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            For Your Show
 * Author URI:        https://foryourshow.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       for-your-show
 *
 * @package ForYourShow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FORYOURSHOW_VERSION', '0.1.1' );
define( 'FORYOURSHOW_DIR', plugin_dir_path( __FILE__ ) );
define( 'FORYOURSHOW_URL', plugin_dir_url( __FILE__ ) );

// The For Your Show site the embed comes from. Overridable in wp-config.php
// for testing against a local copy, e.g. define( 'FORYOURSHOW_BASE_URL', 'http://localhost' );
if ( ! defined( 'FORYOURSHOW_BASE_URL' ) ) {
	define( 'FORYOURSHOW_BASE_URL', 'https://foryourshow.com' );
}

require_once FORYOURSHOW_DIR . 'includes/class-foryourshow-options.php';
require_once FORYOURSHOW_DIR . 'includes/class-foryourshow-client.php';
require_once FORYOURSHOW_DIR . 'includes/class-foryourshow-renderer.php';
require_once FORYOURSHOW_DIR . 'includes/class-foryourshow-settings.php';

add_action(
	'init',
	static function () {
		// The embed's styles. Shipped with the plugin: the fetched markup's own <style> is never printed.
		wp_register_style( 'foryourshow-embed', FORYOURSHOW_URL . 'assets/embed.css', array(), FORYOURSHOW_VERSION );

		$renderer = new ForYourShow_Renderer( new ForYourShow_Client() );

		add_shortcode( 'foryourshow', array( $renderer, 'shortcode' ) );

		register_block_type(
			FORYOURSHOW_DIR . 'block',
			array( 'render_callback' => array( $renderer, 'block' ) )
		);
	}
);

if ( is_admin() ) {
	( new ForYourShow_Settings() )->register();
}
