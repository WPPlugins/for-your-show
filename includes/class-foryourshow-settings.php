<?php
/**
 * Settings → For Your Show.
 *
 * @package ForYourShow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The settings page: the company's embed key and how long the embed is cached.
 */
class ForYourShow_Settings {

	const PAGE = 'foryourshow';

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'settings' ) );
		add_action( 'admin_post_foryourshow_clear_cache', array( $this, 'clear_cache' ) );
		add_action( 'update_option_foryourshow_key', array( 'ForYourShow_Settings', 'bump_cache_version' ) );
	}

	public function menu(): void {
		add_options_page(
			__( 'For Your Show', 'for-your-show' ),
			__( 'For Your Show', 'for-your-show' ),
			'manage_options',
			self::PAGE,
			array( $this, 'page' )
		);
	}

	public function settings(): void {
		register_setting(
			self::PAGE,
			'foryourshow_key',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_key' ),
				'default'           => '',
			)
		);
		register_setting(
			self::PAGE,
			'foryourshow_cache_minutes',
			array(
				'type'              => 'integer',
				'sanitize_callback' => static function ( $value ) {
					return max( 5, min( 1440, (int) $value ) );
				},
				'default'           => 15,
			)
		);

		add_settings_section( 'foryourshow_main', '', array( $this, 'intro' ), self::PAGE );

		add_settings_field(
			'foryourshow_key',
			__( 'Embed key', 'for-your-show' ),
			static function () {
				printf(
					'<input type="text" name="foryourshow_key" id="foryourshow_key" value="%s" class="regular-text code" placeholder="fys_…" autocomplete="off">',
					esc_attr( (string) get_option( 'foryourshow_key', '' ) )
				);
				echo '<p class="description">' . esc_html__( 'Create one in For Your Show under your company\'s Settings → Website embed.', 'for-your-show' ) . '</p>';
			},
			self::PAGE,
			'foryourshow_main',
			array( 'label_for' => 'foryourshow_key' )
		);

		add_settings_field(
			'foryourshow_cache_minutes',
			__( 'Refresh every', 'for-your-show' ),
			static function () {
				printf(
					'<input type="number" min="5" max="1440" name="foryourshow_cache_minutes" id="foryourshow_cache_minutes" value="%d" class="small-text"> %s',
					(int) get_option( 'foryourshow_cache_minutes', 15 ),
					esc_html__( 'minutes', 'for-your-show' )
				);
			},
			self::PAGE,
			'foryourshow_main',
			array( 'label_for' => 'foryourshow_cache_minutes' )
		);
	}

	/**
	 * @param mixed $value Submitted key.
	 */
	public function sanitize_key( $value ): string {
		$key = trim( (string) $value );

		if ( '' !== $key && ! ForYourShow_Options::is_valid_key( $key ) ) {
			add_settings_error( 'foryourshow_key', 'foryourshow_key_invalid', __( 'That doesn\'t look like a For Your Show embed key. Keys start with fys_ followed by 32 letters and numbers.', 'for-your-show' ) );

			return (string) get_option( 'foryourshow_key', '' );
		}

		return $key;
	}

	public function intro(): void {
		echo '<p>' . esc_html__( 'Show your shows, auditions and opportunities from For Your Show anywhere on your site: add the For Your Show block, or the [foryourshow] shortcode.', 'for-your-show' ) . '</p>';
		echo '<p><code>[foryourshow sections="shows,auditions" limit="6" layout="list"]</code></p>';
	}

	public function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'For Your Show', 'for-your-show' ); ?></h1>
			<?php if ( isset( $_GET['foryourshow_cleared'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Done: your pages will fetch the latest from For Your Show.', 'for-your-show' ); ?></p></div>
			<?php endif; ?>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="foryourshow_clear_cache">
				<?php wp_nonce_field( 'foryourshow_clear_cache' ); ?>
				<?php submit_button( __( 'Refresh now', 'for-your-show' ), 'secondary', 'submit', false ); ?>
				<p class="description"><?php esc_html_e( 'Changed something on For Your Show and want it here straight away? This fetches the latest on the next page view.', 'for-your-show' ); ?></p>
			</form>
		</div>
		<?php
	}

	public function clear_cache(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'for-your-show' ) );
		}
		check_admin_referer( 'foryourshow_clear_cache' );

		self::bump_cache_version();

		wp_safe_redirect( add_query_arg( 'foryourshow_cleared', '1', admin_url( 'options-general.php?page=' . self::PAGE ) ) );
		exit;
	}

	/**
	 * Every cached embed is keyed by this version, so bumping it makes them all
	 * fetch again (the old entries just expire).
	 */
	public static function bump_cache_version(): void {
		update_option( 'foryourshow_cache_version', (int) get_option( 'foryourshow_cache_version', 0 ) + 1, false );
	}
}
