<?php
/**
 * Plugin Name: TermSnap – Taxonomy Images & Grids
 * Plugin URI: https://github.com/buildwithrajat/termsnap
 * Description: Add images to taxonomy terms and display responsive term grids.
 * Version: 1.0.13
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * Author: Rajat Dhiman
 * Author URI: https://profiles.wordpress.org/rajat005/
 * Text Domain: termsnap
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( $class ) {
		static $files = array(
			TermSnap\Core\Config::class                   => 'includes/class-config.php',
			TermSnap\Core\Plugin::class                   => 'includes/class-plugin.php',
			TermSnap\Core\Image_Resolver::class           => 'includes/class-image-resolver.php',
			TermSnap\Frontend\Renderer::class             => 'includes/class-renderer.php',
			TermSnap\Admin\Settings_Page::class           => 'admin/class-settings-page.php',
			TermSnap\Admin\Term_Meta::class               => 'admin/class-term-meta.php',
			TermSnap\Frontend\Shortcode::class            => 'shortcodes/class-shortcode.php',
			TermSnap\Integrations\Term_Image::class      => 'blocks/class-term-image.php',
			TermSnap\Integrations\Gutenberg_Block::class  => 'blocks/class-gutenberg-block.php',
		);

		if ( isset( $files[ $class ] ) ) {
			require_once __DIR__ . '/' . $files[ $class ];
		}
	}
);

add_action( 'plugins_loaded', array( TermSnap\Core\Plugin::class, 'boot' ), 20 );
