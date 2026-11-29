<?php
/**
 * Embed options: the same parameters as the For Your Show embed, each checked
 * against a fixed list before it reaches a request or the page.
 *
 * @package ForYourShow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validated embed options.
 */
final class ForYourShow_Options {

	const KEY_PATTERN = '/^fys_[A-Za-z0-9]{32}$/';
	const SECTIONS    = array( 'shows', 'past', 'auditions', 'opportunities' );
	const CATEGORIES  = array( 'volunteer', 'crew' );
	const LAYOUTS     = array( 'list', 'grid', 'compact' );
	const THEMES      = array( 'light', 'dark', 'auto' );
	const MAX_LIMIT   = 20;

	/** @var string */
	public $key = '';

	/** @var array<int, string> */
	public $sections = array( 'shows' );

	/** @var int */
	public $limit = 6;

	/** @var array<int, string> */
	public $categories = array();

	/** @var string */
	public $layout = 'list';

	/** @var string */
	public $theme = 'light';

	/**
	 * From shortcode or block attributes; the key falls back to the one on the settings page.
	 *
	 * @param array<string, mixed> $attributes Raw attributes.
	 */
	public static function from_attributes( array $attributes ): self {
		$options = new self();

		$key          = isset( $attributes['key'] ) && '' !== trim( (string) $attributes['key'] ) ? trim( (string) $attributes['key'] ) : (string) get_option( 'foryourshow_key', '' );
		$options->key = self::is_valid_key( $key ) ? $key : '';

		$sections          = array_values( array_intersect( self::SECTIONS, self::split( $attributes['sections'] ?? '' ) ) );
		$options->sections = array() !== $sections ? $sections : array( 'shows' );

		$limit          = (int) ( $attributes['limit'] ?? 6 );
		$options->limit = max( 1, min( self::MAX_LIMIT, $limit > 0 ? $limit : 6 ) );

		$options->categories = array_values( array_intersect( self::CATEGORIES, self::split( $attributes['category'] ?? '' ) ) );

		$layout          = strtolower( trim( (string) ( $attributes['layout'] ?? '' ) ) );
		$options->layout = in_array( $layout, self::LAYOUTS, true ) ? $layout : 'list';

		$theme          = strtolower( trim( (string) ( $attributes['theme'] ?? '' ) ) );
		$options->theme = in_array( $theme, self::THEMES, true ) ? $theme : 'light';

		return $options;
	}

	public static function is_valid_key( string $key ): bool {
		return 1 === preg_match( self::KEY_PATTERN, $key );
	}

	/**
	 * The options as query parameters, in a fixed order (so cache keys are stable).
	 *
	 * @return array<string, string>
	 */
	public function query(): array {
		return array_filter(
			array(
				'sections' => implode( ',', $this->sections ),
				'limit'    => (string) $this->limit,
				'category' => implode( ',', $this->categories ),
				'layout'   => $this->layout,
				'theme'    => $this->theme,
			),
			static function ( $value ) {
				return '' !== $value;
			}
		);
	}

	/**
	 * Comma- or space-separated values, lower-cased.
	 *
	 * @param mixed $value A string or array of values.
	 * @return array<int, string>
	 */
	private static function split( $value ): array {
		if ( is_array( $value ) ) {
			$value = implode( ',', $value );
		}

		return array_values( array_filter( array_map( 'trim', preg_split( '/[\s,]+/', strtolower( (string) $value ) ) ) ) );
	}
}
