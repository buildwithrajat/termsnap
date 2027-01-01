<?php
use TermSnap\Core\Config;

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
require_once __DIR__ . '/includes/class-config.php';

if ( Config::settings()['cleanup'] ) {
	delete_option( Config::OPTION_KEY );
}
