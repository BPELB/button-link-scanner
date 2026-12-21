<?php
/**
 * Button Link Scanner — uninstall cleanup.
 *
 * Runs only when the plugin is DELETED from the Plugins screen, never on
 * deactivation. Deactivating keeps every scan result, Button Map entry,
 * setting and log exactly as it was.
 *
 * Removes:
 *   - The plugin's database tables (scan results, Button Map, link health,
 *     Gravity Forms confirmation results)
 *   - Every saved setting and last-run status (options starting with "bls_")
 *   - Scheduled background link checks
 *   - The CSV change logs in wp-content/uploads/bls-logs/
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

function bls_uninstall_site() {
    global $wpdb;

    // Tables.
    foreach ( [ 'bls_results', 'bls_button_map', 'bls_link_health', 'bls_gf_results' ] as $table ) {
        $wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}{$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    }

    // Options (settings and last-run status all share the bls_ prefix).
    $options = $wpdb->get_col(
        $wpdb->prepare(
            "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
            $wpdb->esc_like( 'bls_' ) . '%'
        )
    );
    foreach ( $options as $option ) {
        delete_option( $option );
    }

    // Scheduled background checks (bls_scheduled_scan is from older versions).
    foreach ( [ 'bls_link_check_start', 'bls_link_check_tick', 'bls_scheduled_scan' ] as $hook ) {
        wp_clear_scheduled_hook( $hook );
    }

    // CSV change logs.
    $uploads = wp_upload_dir( null, false );
    if ( empty( $uploads['error'] ) && ! empty( $uploads['basedir'] ) ) {
        $dir = trailingslashit( $uploads['basedir'] ) . 'bls-logs';
        if ( is_dir( $dir ) ) {
            foreach ( (array) glob( $dir . '/*' ) as $file ) {
                if ( is_file( $file ) ) {
                    unlink( $file );
                }
            }
            rmdir( $dir );
        }
    }
}

if ( is_multisite() ) {
    foreach ( get_sites( [ 'fields' => 'ids', 'number' => 0 ] ) as $site_id ) {
        switch_to_blog( $site_id );
        bls_uninstall_site();
        restore_current_blog();
    }
} else {
    bls_uninstall_site();
}
