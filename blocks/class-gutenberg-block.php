<?php
namespace TermSnap\Integrations;

use TermSnap\Core\Config;
use TermSnap\Frontend\Renderer;

defined( 'ABSPATH' ) || exit;

final class Gutenberg_Block {
	public static function register() {
		$handle = Config::SLUG . '-block';
		$name = Config::SLUG . '/grid';
		$attributes = array(
			'ids'         => array( 'type' => 'string', 'default' => '' ),
			'images_only' => array( 'type' => 'boolean', 'default' => false ),
			'taxonomy' => array( 'type' => 'string', 'default' => 'category' ),
			'link'     => array( 'type' => 'boolean', 'default' => true ),
		);
		foreach ( Renderer::CONTROLS as $key => $range ) {
			$attributes[ $key ] = array( 'type' => 'integer', 'default' => $range[0] );
		}
		wp_register_script( $handle, Config::asset_url( 'blocks/block.js' ), array( 'wp-api-fetch', 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ), Config::VERSION, true );
		$data = array(
			'apiVersion' => version_compare( get_bloginfo( 'version' ), '6.3', '>=' ) ? 3 : 2,
			'name' => $name,
			'title' => Config::NAME . ' ' . __( 'Grid', 'termsnap' ),
			'attributes' => $attributes,
			'controls' => Renderer::CONTROLS,
			'labels' => Renderer::labels(),
			'taxonomies' => Config::enabled(),
			'path' => '/' . Config::SLUG . '/v1/terms',
			'search' => __( 'Search terms', 'termsnap' ),
			'clear' => __( 'Clear selection', 'termsnap' ),
			'none' => __( 'No more matching terms.', 'termsnap' ),
			'error' => __( 'Could not load terms. Try again.', 'termsnap' ),
			'help' => __( 'Select terms in display order. Leave empty for all terms.', 'termsnap' ),
			'imagesOnly' => __( 'Only terms with assigned images', 'termsnap' ),
			'label' => __( 'Taxonomy', 'termsnap' ),
			'link' => __( 'Link each term to its archive', 'termsnap' ),
			'layout' => __( 'Grid layout', 'termsnap' ),
			'empty' => __( 'No matching terms. Check the taxonomy, selected terms and assigned images.', 'termsnap' ),
		);
		wp_add_inline_script( $handle, 'window.termSnapBlock=' . wp_json_encode( $data, JSON_HEX_TAG ) . ';', 'before' );
		register_block_type( $name, array(
			'api_version' => version_compare( get_bloginfo( 'version' ), '6.3', '>=' ) ? 3 : 2,
			'attributes' => $attributes,
			'editor_script' => $handle,
			'editor_style' => Config::SLUG,
			'render_callback' => array( Renderer::class, 'render' ),
		) );
	}
}
