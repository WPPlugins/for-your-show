<?php
/**
 * Removes the plugin's settings and cached embeds when it is deleted.
 *
 * @package ForYourShow
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'foryourshow_key' );
delete_option( 'foryourshow_cache_minutes' );
delete_option( 'foryourshow_cache_version' );

global $wpdb;
// Cached embeds are transients named foryourshow_<hash> (and _stale copies).
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_foryourshow\_%' OR option_name LIKE '\_transient\_timeout\_foryourshow\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
