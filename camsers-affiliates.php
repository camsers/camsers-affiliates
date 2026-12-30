<?php
/**
 * Plugin Name: Camsers Affiliates
 * Plugin URI: https://camsers.com/affiliates/
 * Description: Embed one responsive Camsers webcam card with your chosen affiliate username.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Camsers
 * Author URI: https://camsers.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: camsers-affiliates
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

final class Camsers_Affiliates {
	const VERSION = '1.0.0';
	private static $settings_hook = '';

	const SETTINGS = 'camsers_affiliates';
	const CATEGORIES = 'camsers_affiliates_categories';
	const SHORTCODE = 'camsers_affiliate_card';
	const SERVICE_URL = 'https://camsers.com';

	public static function register() {
		add_action( 'init', array( __CLASS__, 'load_translations' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_action( 'admin_init', array( __CLASS__, 'privacy_policy_content' ) );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( __CLASS__, 'settings_link' ) );
		add_shortcode( self::SHORTCODE, array( __CLASS__, 'shortcode' ) );
	}

	public static function settings_link( $links ) {
		if ( current_user_can( 'manage_options' ) ) {
			array_unshift(
				$links,
				'<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::SETTINGS ) ) . '">' . esc_html__( 'Settings', 'camsers-affiliates' ) . '</a>'
			);
		}
		return $links;
	}

	public static function load_translations() {
		// Also support ZIP/GitHub installations with bundled translations.
		load_plugin_textdomain( 'camsers-affiliates', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	public static function admin_assets( $hook ) {
		if ( self::$settings_hook && self::$settings_hook === $hook ) {
			wp_enqueue_script( 'camsers-affiliates-admin', plugins_url( 'assets/js/admin.js', __FILE__ ), array(), self::VERSION, true );
		}
	}

	public static function privacy_policy_content() {
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content(
				'Camsers Affiliates',
				wpautop( esc_html__( 'When a page contains a Camsers webcam card, your browser connects to Camsers to load the embedded content. Camsers receives your IP address, browser request information, the selected category and the configured affiliate username. The embedded service may use cookies or other storage according to its own policies. Following a room link opens Camsers with an affiliate referral parameter. Site owners should review the Camsers service policies and adapt this text to their actual configuration and consent arrangements.', 'camsers-affiliates' ) )
			);
		}
	}

	public static function admin_menu() {
		self::$settings_hook = add_options_page(
			__( 'Camsers Affiliates', 'camsers-affiliates' ),
			__( 'Camsers Affiliates', 'camsers-affiliates' ),
			'manage_options',
			self::SETTINGS,
			array( __CLASS__, 'settings_page' )
		);
	}

	public static function register_settings() {
		register_setting( self::SETTINGS, self::SETTINGS, array(
			'type'              => 'array',
			'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
		) );
	}

	private static function settings() {
		$value = get_option( self::SETTINGS, array() );
		return is_array( $value ) ? $value : array();
	}

	private static function valid_category( $value ) {
		return ( is_string( $value ) || is_int( $value ) ) && preg_match( '/^[1-9][0-9]{0,9}$/D', (string) $value );
	}

	private static function valid_affiliate( $value ) {
		return is_string( $value ) && preg_match( '/^[A-Za-z0-9._@+-]{1,60}$/D', $value );
	}

	public static function sanitize_settings( $input ) {
		$input     = is_array( $input ) ? $input : array();
		$previous  = self::settings();
		$category  = $input['category'] ?? '';
		$affiliate = $input['affiliate'] ?? '';
		$affiliate = is_string( $affiliate ) ? trim( $affiliate ) : $affiliate;
		$categories = self::valid_category( $category ) && self::valid_affiliate( $affiliate )
			? self::categories()
			: null;

		$known_category = self::valid_category( $category )
			&& ( ( is_array( $categories ) && isset( $categories[ (int) $category ] ) )
				|| ( null === $categories && (int) $category === (int) ( $previous['category'] ?? 0 ) ) );

		if ( ! $known_category || ! self::valid_affiliate( $affiliate ) ) {
			add_settings_error(
				self::SETTINGS,
				'invalid_settings',
				__( 'Choose a webcam category and enter your Camsers username.', 'camsers-affiliates' )
			);
			return $previous;
		}

		return array( 'category' => (int) $category, 'affiliate' => $affiliate );
	}

	private static function categories() {
		$cached = get_transient( self::CATEGORIES );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		// Fetch only for settings, including validation when the cache expires.
		$response = wp_safe_remote_get(
			self::SERVICE_URL . '/wp-json/camsers-affiliates/v1/categories',
			array(
				'timeout' => 5,
				'redirection' => 0,
				'limit_response_size' => 65536,
				'user-agent' => 'CamsersAffiliates/' . self::VERSION,
			)
		);
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! isset( $data['categories'] ) || ! is_array( $data['categories'] ) ) {
			return null;
		}

		$categories = array();
		foreach ( $data['categories'] as $category ) {
			$id   = $category['id'] ?? null;
			$name = $category['name'] ?? null;
			if ( self::valid_category( $id ) && is_string( $name ) && '' !== $name ) {
				$categories[ (int) $id ] = $name;
			}
		}
		set_transient( self::CATEGORIES, $categories, 10 * MINUTE_IN_SECONDS );
		return $categories;
	}

	public static function settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$categories = self::categories();
		$settings   = self::settings();
		$category   = (int) ( $settings['category'] ?? 0 );
		$affiliate  = $settings['affiliate'] ?? '';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Camsers Affiliates', 'camsers-affiliates' ); ?></h1>
			<?php settings_errors(); ?>
			<p><?php esc_html_e( 'This plugin connects to the Camsers external service. Opening this settings page requests its webcam categories; publishing the shortcode lets visitors load a card directly from Camsers. Camsers is an adult service intended for adults only.', 'camsers-affiliates' ); ?></p>
			<p>
				<a href="https://camsers.com/affiliates/"><?php esc_html_e( 'Affiliate program', 'camsers-affiliates' ); ?></a>
				&middot; <a href="https://camsers.com/terms-of-use"><?php esc_html_e( 'Service terms', 'camsers-affiliates' ); ?></a>
				&middot; <a href="https://camsers.com/privacy-policy-2"><?php esc_html_e( 'Privacy policy', 'camsers-affiliates' ); ?></a>
			</p>
			<section class="card" style="max-width: 680px; border-inline-start: 4px solid var(--wp-admin-theme-color, #2271b1);" aria-labelledby="camsers-affiliate-guide">
				<h2 id="camsers-affiliate-guide"><?php esc_html_e( 'Add one Camsers webcam card to your site', 'camsers-affiliates' ); ?></h2>
				<p><?php esc_html_e( 'The card shows a webcam preview from your chosen category and displays LIVE when the performer is broadcasting. When visitors click Enter, Camsers uses your username to track the referral.', 'camsers-affiliates' ); ?></p>
				<ol>
					<li><?php esc_html_e( 'Choose a webcam category and enter your Camsers username.', 'camsers-affiliates' ); ?></li>
					<li><?php esc_html_e( 'Save your changes.', 'camsers-affiliates' ); ?></li>
					<li><?php esc_html_e( 'Paste the shortcode into a Shortcode block on a page or in a widget area.', 'camsers-affiliates' ); ?></li>
				</ol>
				<p>
					<label for="camsers-affiliate-shortcode"><strong><?php esc_html_e( 'Shortcode', 'camsers-affiliates' ); ?></strong></label><br>
					<input id="camsers-affiliate-shortcode" type="text" class="regular-text code" readonly value="<?php echo esc_attr( '[' . self::SHORTCODE . ']' ); ?>">
					<button type="button" class="button" id="camsers-affiliate-copy" data-copied="<?php esc_attr_e( 'Copied!', 'camsers-affiliates' ); ?>" data-copy-manually="<?php esc_attr_e( 'Shortcode selected. Use your browser’s Copy command.', 'camsers-affiliates' ); ?>" hidden><?php esc_html_e( 'Copy shortcode', 'camsers-affiliates' ); ?></button>
					<span id="camsers-affiliate-copy-status" role="status"></span>
				</p>
				<p>
					<strong><?php esc_html_e( 'Card width', 'camsers-affiliates' ); ?></strong>
					<?php esc_html_e( 'The card fits the available space up to 480 px wide. To set a custom maximum between 240 and 480 px, use this example for a 265 px sidebar.', 'camsers-affiliates' ); ?><br>
					<code><?php echo esc_html( '[' . self::SHORTCODE . ' max_width="265"]' ); ?></code>
				</p>
				<p><strong><?php esc_html_e( 'One card per page.', 'camsers-affiliates' ); ?></strong> <?php esc_html_e( 'Place the shortcode in the page content or in a widget area. If it appears more than once on the same page, only the first card loads.', 'camsers-affiliates' ); ?></p>
			</section>
			<?php if ( null === $categories ) : ?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'Camsers categories are currently unavailable. Reload this page to try again.', 'camsers-affiliates' ); ?></p></div>
			<?php elseif ( array() === $categories ) : ?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'Camsers has no webcam categories available yet.', 'camsers-affiliates' ); ?></p></div>
			<?php endif; ?>
			<form method="post" action="options.php">
				<?php settings_fields( self::SETTINGS ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="camsers-affiliate-category"><?php esc_html_e( 'Webcam category', 'camsers-affiliates' ); ?></label></th>
						<td>
							<select id="camsers-affiliate-category" name="camsers_affiliates[category]" required>
								<option value=""><?php esc_html_e( 'Choose a category', 'camsers-affiliates' ); ?></option>
								<?php if ( null === $categories && $category > 0 ) : ?>
									<option value="<?php echo esc_attr( $category ); ?>" selected><?php esc_html_e( 'Current category', 'camsers-affiliates' ); ?></option>
								<?php endif; ?>
								<?php foreach ( $categories ?? array() as $id => $name ) : ?>
									<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $category, $id ); ?>><?php echo esc_html( $name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="camsers-affiliate-username"><?php esc_html_e( 'Camsers username', 'camsers-affiliates' ); ?></label></th>
						<td>
							<input id="camsers-affiliate-username" class="regular-text" name="camsers_affiliates[affiliate]" type="text" maxlength="60" value="<?php echo esc_attr( $affiliate ); ?>" aria-describedby="camsers-affiliate-username-help" required>
							<p class="description" id="camsers-affiliate-username-help"><?php esc_html_e( 'Use the username of your Camsers affiliate account.', 'camsers-affiliates' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	public static function shortcode( $atts = array() ) {
		static $rendered = false;
		if ( $rendered ) {
			return '';
		}

		$settings  = self::settings();
		$category  = $settings['category'] ?? 0;
		$affiliate = $settings['affiliate'] ?? '';
		if ( ! self::valid_category( $category ) || ! self::valid_affiliate( $affiliate ) ) {
			return '';
		}

		$atts      = shortcode_atts( array( 'max_width' => '480' ), $atts, self::SHORTCODE );
		$width     = is_string( $atts['max_width'] ) || is_int( $atts['max_width'] ) ? trim( (string) $atts['max_width'] ) : '';
		$max_width = preg_match( '/^[0-9]+$/D', $width )
			? min( 480, max( 240, (int) $width ) )
			: 480;

		$url = add_query_arg(
			array( 'category' => (int) $category, 'affiliate' => rawurlencode( $affiliate ) ),
			self::SERVICE_URL . '/affiliate-card/'
		);
		$rendered = true;
		return sprintf(
			'<iframe src="%1$s" title="%2$s" loading="lazy" referrerpolicy="no-referrer" style="display:block;width:100%%;max-width:%3$dpx;aspect-ratio:4/3;border:0" sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"></iframe>',
			esc_url( $url ),
			esc_attr__( 'Camsers webcam', 'camsers-affiliates' ),
			$max_width
		);
	}
}

Camsers_Affiliates::register();
