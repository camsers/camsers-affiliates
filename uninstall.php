<?php
/**
 * Remove only this plugin's local settings and category cache on deletion.
 *
 * @package Camsers_Affiliates
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( is_multisite() ) {
	$site_ids = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );
	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );
		delete_option( 'camsers_affiliates' );
		delete_transient( 'camsers_affiliates_categories' );
		restore_current_blog();
	}
} else {
	delete_option( 'camsers_affiliates' );
	delete_transient( 'camsers_affiliates_categories' );
}
