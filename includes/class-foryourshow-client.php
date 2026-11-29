<?php
/**
 * Fetches the For Your Show embed on the WordPress server and caches it.
 *
 * @package ForYourShow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetches and caches the embed's HTML and its shows' schema.org data.
 *
 * Each combination of options is cached for the minutes set on the settings
 * page (15 by default). A copy of the last good response is kept for a week,
 * so the page still shows the shows if For Your Show is unreachable for a
 * while. A revoked or unknown key is cached as "nothing to show".
 */
class ForYourShow_Client {

	const STALE_TTL = WEEK_IN_SECONDS;
	const GONE_TTL  = 5 * MINUTE_IN_SECONDS;

	/**
	 * The embed for these options.
	 *
	 * @return array{html: string, json_ld: array<int, mixed>}|null Null when it has never been fetched and can't be now.
	 */
	public function get( ForYourShow_Options $options ): ?array {
		$version   = (int) get_option( 'foryourshow_cache_version', 0 );
		$options_id = md5( $options->key . '|' . http_build_query( $options->query() ) );
		$cache_key  = 'foryourshow_' . md5( $version . '|' . $options_id );
		// The fallback copy outlives "Refresh now": it's for when For Your Show is unreachable.
		$stale_key = 'foryourshow_stale_' . $options_id;

		$cached = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$fresh = $this->fetch( $options );

		if ( null === $fresh ) {
			$stale = get_transient( $stale_key );

			return is_array( $stale ) ? $stale : null;
		}

		$ttl = '' === $fresh['html'] ? self::GONE_TTL : max( 1, (int) get_option( 'foryourshow_cache_minutes', 15 ) ) * MINUTE_IN_SECONDS;
		set_transient( $cache_key, $fresh, $ttl );

		if ( '' === $fresh['html'] ) {
			delete_transient( $stale_key );
		} else {
			set_transient( $stale_key, $fresh, self::STALE_TTL );
		}

		return $fresh;
	}

	/**
	 * @return array{html: string, json_ld: array<int, mixed>}|null Null on a network or server error.
	 */
	private function fetch( ForYourShow_Options $options ): ?array {
		$base = rtrim( FORYOURSHOW_BASE_URL, '/' ) . '/embed/v1/' . rawurlencode( $options->key );

		$response = wp_remote_get( add_query_arg( $options->query(), $base . '/fragment' ), $this->request_args() );
		if ( is_wp_error( $response ) ) {
			return null;
		}

		$status = (int) wp_remote_retrieve_response_code( $response );
		if ( 404 === $status || 410 === $status ) {
			return array(
				'html'    => '',
				'json_ld' => array(),
			);
		}
		if ( 200 !== $status ) {
			return null;
		}

		return array(
			'html'    => (string) wp_remote_retrieve_body( $response ),
			'json_ld' => $this->json_ld( $base, $options ),
		);
	}

	/**
	 * Each listed show's schema.org graph, from the embed's JSON. Empty on any failure:
	 * the shows still display, only the structured data is missing.
	 *
	 * @return array<int, mixed>
	 */
	private function json_ld( string $base, ForYourShow_Options $options ): array {
		if ( array() === array_intersect( array( 'shows', 'past' ), $options->sections ) ) {
			return array();
		}

		$response = wp_remote_get( add_query_arg( $options->query(), $base . '.json' ), $this->request_args() );
		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return array();
		}

		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) ) {
			return array();
		}

		$graphs = array();
		foreach ( array( 'shows', 'past' ) as $section ) {
			foreach ( (array) ( $data[ $section ] ?? array() ) as $show ) {
				foreach ( (array) ( $show['jsonLd'] ?? array() ) as $graph ) {
					if ( is_array( $graph ) ) {
						$graphs[] = $graph;
					}
				}
			}
		}

		return $graphs;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function request_args(): array {
		return array(
			'timeout'    => 8,
			'user-agent' => 'ForYourShow-WordPress/' . FORYOURSHOW_VERSION . '; WordPress/' . get_bloginfo( 'version' ),
			'headers'    => array( 'Referer' => home_url( '/' ) ),
		);
	}
}
