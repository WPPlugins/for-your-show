<?php
/**
 * Renders the embed for the [foryourshow] shortcode and the block.
 *
 * @package ForYourShow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the embed on the server, with each show's schema.org data so search
 * engines see the shows on the company's own site. Falls back to For Your
 * Show's script embed when the embed has never been fetched and can't be now.
 */
class ForYourShow_Renderer {

	/** @var ForYourShow_Client */
	private $client;

	public function __construct( ForYourShow_Client $client ) {
		$this->client = $client;
	}

	/**
	 * [foryourshow key="fys_…" sections="shows,auditions" limit="6" category="volunteer" layout="list" theme="light"]
	 *
	 * @param array<string, mixed>|string $attributes Shortcode attributes.
	 */
	public function shortcode( $attributes ): string {
		return $this->render( ForYourShow_Options::from_attributes( is_array( $attributes ) ? $attributes : array() ) );
	}

	/**
	 * The block's render callback.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 */
	public function block( array $attributes ): string {
		$html = $this->render( ForYourShow_Options::from_attributes( $attributes ) );

		return '' === $html ? '' : '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
	}

	private function render( ForYourShow_Options $options ): string {
		if ( '' === $options->key ) {
			return current_user_can( 'edit_posts' )
				? '<p class="foryourshow-notice">' . esc_html__( 'For Your Show: add your embed key under Settings → For Your Show, or in the shortcode\'s key attribute.', 'for-your-show' ) . '</p>'
				: '';
		}

		$embed = $this->client->get( $options );

		if ( null === $embed ) {
			return $this->script_fallback( $options );
		}

		if ( '' === $embed['html'] ) {
			// A revoked or unknown key: nothing to show.
			return '';
		}

		wp_enqueue_style( 'foryourshow-embed' );

		$html = wp_kses( $this->without_scripts_and_styles( $embed['html'] ), $this->allowed_html() );

		foreach ( $embed['json_ld'] as $graph ) {
			$html .= '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
		}

		return '<div class="foryourshow">' . $html . '</div>';
	}

	/**
	 * Removes <script> and <style> elements with their contents. wp_kses drops
	 * the tags but keeps the text between them, so a script added on the way
	 * (such as Cloudflare's challenge-platform snippet) would show on the page
	 * as code. The embed's styles come from the plugin's own stylesheet
	 * (assets/embed.css), so no fetched CSS reaches the page.
	 */
	private function without_scripts_and_styles( string $html ): string {
		return (string) preg_replace( '#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', $html );
	}

	/**
	 * The script embed: renders in the visitor's browser instead.
	 */
	private function script_fallback( ForYourShow_Options $options ): string {
		wp_enqueue_script(
			'foryourshow-embed',
			rtrim( FORYOURSHOW_BASE_URL, '/' ) . '/embed/v1.js',
			array(),
			null,
			array(
				'strategy'  => 'async',
				'in_footer' => true,
			)
		);

		$attributes = ' data-fys-embed="' . esc_attr( $options->key ) . '"';
		foreach ( $options->query() as $name => $value ) {
			$attributes .= ' data-' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
		}

		return '<div class="foryourshow"' . $attributes . '></div>';
	}

	/**
	 * What the embed's markup may contain: the ordinary post markup (headings,
	 * lists, links, images, data-* attributes). Inline style attributes are
	 * checked by wp_kses's own CSS filter (safecss_filter_attr).
	 *
	 * @return array<string, array<string, bool>>
	 */
	private function allowed_html(): array {
		$allowed = wp_kses_allowed_html( 'post' );

		$allowed['img']   = array_merge( $allowed['img'] ?? array(), array( 'loading' => true ) );
		$allowed['a']     = array_merge( $allowed['a'] ?? array(), array( 'target' => true, 'rel' => true ) );

		return $allowed;
	}
}
