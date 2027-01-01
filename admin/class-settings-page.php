<?php
namespace TermSnap\Admin;

use TermSnap\Core\Config;
use TermSnap\Core\Image_Resolver;

defined( 'ABSPATH' ) || exit;

final class Settings_Page {
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function menu() {
		add_options_page( Config::NAME, Config::NAME, 'manage_options', Config::SLUG, array( $this, 'page' ) );
	}

	public function register() {
		register_setting( Config::SLUG, Config::OPTION_KEY, array( 'sanitize_callback' => array( $this, 'sanitize' ) ) );
	}

	public function sanitize( $input ) {
		$out = array(
			'limit' => min( absint( $input['limit'] ?? 0 ), 1048576 ),
			'fallback' => absint( $input['fallback'] ?? 0 ),
			'cleanup' => ! empty( $input['cleanup'] ),
		);
		$allowed = array_keys( Config::choices()['taxonomies'] );
		$out['taxonomies'] = array_values( array_intersect( $allowed, (array) ( $input['taxonomies'] ?? array() ) ) );
		if ( $out['fallback'] && ! Image_Resolver::valid( $out['fallback'], $out['limit'] ) ) {
			add_settings_error( Config::OPTION_KEY, 'invalid', __( 'Invalid or oversized fallback. Previous settings retained.', 'termsnap' ) );
			return Config::settings();
		}
		return $out;
	}

	public function assets( $hook ) {
		$screen = get_current_screen();
		$tax = $screen->taxonomy ?? '';
		if ( 'edit-tags.php' === $hook && isset( Config::enabled()[ $tax ] ) ) {
			wp_enqueue_script( Config::SLUG . '-copy', Config::asset_url( 'assets/js/copy.js' ), array(), Config::VERSION, true );
			wp_enqueue_style( Config::SLUG . '-admin', Config::asset_url( 'assets/css/admin.css' ), array(), Config::VERSION );
		}
		if ( 'settings_page_' . Config::SLUG !== $hook && ( ! isset( Config::enabled()[ $tax ] ) || Term_Meta::native( $tax ) ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( Config::SLUG . '-admin', Config::asset_url( 'assets/css/admin.css' ), array(), Config::VERSION );
		wp_enqueue_script( Config::SLUG . '-admin', Config::asset_url( 'assets/js/admin.js' ), array( 'media-editor' ), Config::VERSION, true );
	}

	public function page() {
		$options = Config::settings();
		$key = Config::OPTION_KEY;
		$choices = Config::choices();
		$enabled = Config::enabled();
		$rows    = array();
		foreach ( $choices['taxonomies'] as $slug => $taxonomy ) {
			$types = array_intersect_key( $choices['types'], array_flip( $taxonomy->object_type ) );
			$rows[ $slug ] = array(
				'label'   => $taxonomy->label,
				'types'   => implode( ', ', wp_list_pluck( $types, 'label' ) ),
				'icon'    => $taxonomy->hierarchical ? 'dashicons-category' : 'dashicons-tag',
				'enabled' => isset( $enabled[ $slug ] ),
			);
		}
		require Config::path( 'admin/views/settings.php' );
	}
}
