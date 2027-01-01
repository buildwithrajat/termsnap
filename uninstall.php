<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Preserve media and term assignments even when settings cleanup is enabled.
$termsnap_settings = get_option( 'termsnap_settings', array() );
if ( ! empty( $termsnap_settings['cleanup'] ) ) {
	delete_option( 'termsnap_settings' );
}
