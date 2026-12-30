<?php
/** Functional smoke checks with WordPress API test doubles, not a full WP install. */
$cases = array( 'bootstrap', 'translations', 'valid-settings', 'arbitrary-username', 'unsafe-username', 'unknown-category', 'malformed-input', 'remote-failure', 'remote-failure-new-category', 'category-cache', 'settings-screen', 'settings-capability', 'admin-script-scope', 'privacy', 'unconfigured-card', 'frame', 'narrow-frame', 'wide-frame', 'invalid-width', 'uninstall', 'network-uninstall' );
if ( ! isset( $argv[1] ) ) {
	foreach ( $cases as $case ) {
		passthru( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __FILE__ ) . ' ' . escapeshellarg( $case ), $status );
		if ( $status ) { exit( $status ); }
	}
	echo count( $cases ) . " smoke checks passed.\n";
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
$GLOBALS['stored'] = array( 'category' => 1, 'affiliate' => 'OldPartner' );
$GLOBALS['actions'] = array();
$GLOBALS['filters'] = array();
$GLOBALS['requests'] = array();
$GLOBALS['errors'] = array();
$GLOBALS['scripts'] = array();
$GLOBALS['transient'] = false;
$GLOBALS['allowed'] = true;
$GLOBALS['network'] = false;
$GLOBALS['blog'] = 1;
$GLOBALS['deleted'] = array();
$GLOBALS['response'] = array( 'status' => 200, 'body' => '{"categories":[{"id":1,"name":"Example category"}]}' );

function check( $condition, $message ) { if ( ! $condition ) { fwrite( STDERR, 'FAIL ' . $GLOBALS['argv'][1] . ': ' . $message . "\n" ); exit( 1 ); } }
function add_action( $hook, $callback ) { $GLOBALS['actions'][$hook][] = $callback; }
function add_filter( $hook, $callback ) { $GLOBALS['filters'][$hook][] = $callback; }
function add_shortcode( $tag, $callback ) { $GLOBALS['shortcodes'][$tag] = $callback; }
function plugin_basename( $path ) { return 'camsers-affiliates/' . basename( $path ); }
function get_option( $key, $default = false ) { return 'camsers_affiliates' === $key ? $GLOBALS['stored'] : $default; }
function get_transient( $key ) { return $GLOBALS['transient']; }
function set_transient( $key, $value, $ttl ) { check( 600 === $ttl, 'cache TTL' ); $GLOBALS['transient'] = $value; }
function wp_safe_remote_get( $url, $args ) { $GLOBALS['requests'][] = array( $url, $args ); return $GLOBALS['response']; }
function is_wp_error( $response ) { return isset( $response['error'] ); }
function wp_remote_retrieve_response_code( $response ) { return $response['status']; }
function wp_remote_retrieve_body( $response ) { return $response['body']; }
function add_settings_error( $setting, $code, $message ) { $GLOBALS['errors'][] = $message; }
function __( $text, $domain ) { check( 'camsers-affiliates' === $domain, 'text domain' ); return $text; }
function esc_html__( $text, $domain ) { return esc_html( __( $text, $domain ) ); }
function esc_attr__( $text, $domain ) { return esc_attr( __( $text, $domain ) ); }
function esc_html_e( $text, $domain ) { echo esc_html__( $text, $domain ); }
function esc_attr_e( $text, $domain ) { echo esc_attr__( $text, $domain ); }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return esc_html( $text ); }
function esc_url( $text ) { return esc_attr( $text ); }
function current_user_can( $capability ) { check( 'manage_options' === $capability, 'settings capability' ); return $GLOBALS['allowed']; }
function admin_url( $path ) { return 'https://partner.example/wp-admin/' . $path; }
function plugins_url( $path, $file ) { return 'https://partner.example/wp-content/plugins/camsers-affiliates/' . $path; }
function load_plugin_textdomain( $domain, $deprecated, $path ) { $GLOBALS['loaded_domain'] = array( $domain, $path ); }
function wp_enqueue_script( $handle, $url, $deps, $version, $footer ) { $GLOBALS['scripts'][] = array( $handle, $url, $version, $footer ); }
function add_options_page( $title, $menu, $capability, $slug, $callback ) { return 'settings_page_' . $slug; }
function settings_errors() {}
function settings_fields( $group ) { echo '<input type="hidden" name="option_page" value="' . esc_attr( $group ) . '">'; }
function selected( $a, $b ) { if ( (string) $a === (string) $b ) { echo ' selected'; } }
function submit_button() { echo '<button>Save</button>'; }
function shortcode_atts( $defaults, $atts, $tag ) { return array_intersect_key( (array) $atts, $defaults ) + $defaults; }
function add_query_arg( $args, $url ) { $pairs = array(); foreach ( $args as $key => $value ) { $pairs[] = $key . '=' . $value; } return $url . '?' . implode( '&', $pairs ); }
function wpautop( $text ) { return '<p>' . $text . '</p>'; }
function wp_add_privacy_policy_content( $name, $content ) { $GLOBALS['privacy'] = $content; }
function is_multisite() { return $GLOBALS['network']; }
function get_sites( $args ) { return array( 1, 2 ); }
function switch_to_blog( $id ) { $GLOBALS['blog'] = $id; }
function restore_current_blog() { $GLOBALS['blog'] = 1; }
function delete_option( $key ) { $GLOBALS['deleted'][] = array( $GLOBALS['blog'], $key ); }
function delete_transient( $key ) { $GLOBALS['deleted'][] = array( $GLOBALS['blog'], $key ); }

require dirname( __DIR__ ) . '/camsers-affiliates.php';
$case = $argv[1];
switch ( $case ) {
	case 'bootstrap':
		check( isset( $GLOBALS['shortcodes']['camsers_affiliate_card'] ), 'shortcode registered' );
		check( ! $GLOBALS['requests'] && ! isset( $GLOBALS['loaded_domain'] ), 'no early request/translation loading' );
		break;
	case 'translations':
		foreach ( $GLOBALS['actions']['init'] as $callback ) { call_user_func( $callback ); }
		check( array( 'camsers-affiliates', 'camsers-affiliates/languages' ) === $GLOBALS['loaded_domain'], 'bundled translation path' );
		break;
	case 'valid-settings':
	case 'arbitrary-username':
		$name = 'arbitrary-username' === $case ? 'ABCD' : 'Friend.Name+one@example.com';
		$value = Camsers_Affiliates::sanitize_settings( array( 'category' => '1', 'affiliate' => ' ' . $name . ' ' ) );
		check( array( 'category' => 1, 'affiliate' => $name ) === $value, 'valid username/category retained' );
		$request = $GLOBALS['requests'][0];
		check( 'https://camsers.com/wp-json/camsers-affiliates/v1/categories' === $request[0], 'fixed endpoint' );
		check( 0 === $request[1]['redirection'] && 5 === $request[1]['timeout'] && 65536 === $request[1]['limit_response_size'], 'bounded request' );
		check( 'CamsersAffiliates/1.0.0' === $request[1]['user-agent'], 'no partner site in default user agent' );
		break;
	case 'unsafe-username':
		$value = Camsers_Affiliates::sanitize_settings( array( 'category' => 1, 'affiliate' => '"><script>alert(1)</script>' ) );
		check( $value === $GLOBALS['stored'] && $GLOBALS['errors'] && ! $GLOBALS['requests'], 'reject before request' );
		break;
	case 'unknown-category':
		$value = Camsers_Affiliates::sanitize_settings( array( 'category' => 999, 'affiliate' => 'ABCD' ) );
		check( $value === $GLOBALS['stored'] && $GLOBALS['errors'], 'unknown category rejected' );
		break;
	case 'malformed-input':
		$value = Camsers_Affiliates::sanitize_settings( 'not an array' );
		check( $value === $GLOBALS['stored'], 'malformed settings preserve prior config' );
		break;
	case 'remote-failure':
	case 'remote-failure-new-category':
		$GLOBALS['response'] = array( 'error' => true );
		$id = 'remote-failure' === $case ? 1 : 99;
		$value = Camsers_Affiliates::sanitize_settings( array( 'category' => $id, 'affiliate' => 'Friend' ) );
		check( $value === ( 1 === $id ? array( 'category' => 1, 'affiliate' => 'Friend' ) : $GLOBALS['stored'] ), 'outage allows only prior category' );
		break;
	case 'category-cache':
		Camsers_Affiliates::sanitize_settings( array( 'category' => 1, 'affiliate' => 'ABCD' ) );
		Camsers_Affiliates::sanitize_settings( array( 'category' => 1, 'affiliate' => 'Friend' ) );
		check( 1 === count( $GLOBALS['requests'] ), 'cache reused' );
		break;
	case 'settings-screen':
		$GLOBALS['stored']['affiliate'] = '"><script>alert(1)</script>';
		ob_start(); Camsers_Affiliates::settings_page(); $markup = ob_get_clean();
		check( false === strpos( $markup, '<script>' ), 'no inline/executable injected script' );
		check( false !== strpos( $markup, '&lt;script&gt;' ), 'stored value escaped' );
		check( false !== strpos( $markup, 'Camsers external service' ) && false !== strpos( $markup, 'option_page' ), 'service disclosure and settings API form' );
		break;
	case 'settings-capability':
		$GLOBALS['allowed'] = false;
		ob_start(); Camsers_Affiliates::settings_page(); $markup = ob_get_clean();
		check( '' === $markup && ! $GLOBALS['requests'], 'no permission means no output/request' );
		break;
	case 'admin-script-scope':
		Camsers_Affiliates::admin_menu();
		Camsers_Affiliates::admin_assets( 'dashboard' );
		check( ! $GLOBALS['scripts'], 'no dashboard script' );
		Camsers_Affiliates::admin_assets( 'settings_page_camsers_affiliates' );
		check( 1 === count( $GLOBALS['scripts'] ) && '1.0.0' === $GLOBALS['scripts'][0][2], 'settings-only versioned script' );
		break;
	case 'privacy':
		Camsers_Affiliates::privacy_policy_content();
		check( false !== strpos( $GLOBALS['privacy'], 'IP address' ), 'privacy suggestion added' );
		break;
	case 'unconfigured-card':
		$GLOBALS['stored'] = array();
		check( '' === Camsers_Affiliates::shortcode() && ! $GLOBALS['requests'], 'no unconfigured frame/request' );
		break;
	case 'frame':
	case 'narrow-frame':
	case 'wide-frame':
	case 'invalid-width':
		$GLOBALS['stored']['affiliate'] = 'Friend+one@example.com';
		$widths = array( 'frame' => array( '265', 265 ), 'narrow-frame' => array( '12', 240 ), 'wide-frame' => array( '9999', 480 ), 'invalid-width' => array( array(), 480 ) );
		$width = $widths[$case];
		$markup = Camsers_Affiliates::shortcode( array( 'max_width' => $width[0] ) );
		check( false !== strpos( $markup, 'max-width:' . $width[1] . 'px' ), 'width validation' );
		check( false !== strpos( $markup, 'affiliate=Friend%2Bone%40example.com' ), 'username encoded once' );
		check( false !== strpos( $markup, 'https://camsers.com/affiliate-card/' ) && false !== strpos( $markup, 'referrerpolicy="no-referrer"' ) && false !== strpos( $markup, 'sandbox=' ), 'frame attributes' );
		check( '' === Camsers_Affiliates::shortcode() && ! $GLOBALS['requests'], 'one frame per page without HTTP call' );
		break;
	case 'uninstall':
	case 'network-uninstall':
		define( 'WP_UNINSTALL_PLUGIN', true );
		$GLOBALS['network'] = 'network-uninstall' === $case;
		require dirname( __DIR__ ) . '/uninstall.php';
		check( ( $GLOBALS['network'] ? 4 : 2 ) === count( $GLOBALS['deleted'] ), 'cleanup count' );
		foreach ( $GLOBALS['deleted'] as $entry ) { check( in_array( $entry[1], array( 'camsers_affiliates', 'camsers_affiliates_categories' ), true ), 'only owned keys removed' ); }
		check( 1 === $GLOBALS['blog'], 'blog context restored' );
		break;
	default:
		check( false, 'unknown case' );
}
echo 'PASS ' . $case . "\n";
