<?php
namespace TermSnap\Core;

defined( 'ABSPATH' ) || exit;

final class Config {
	public const NAME = 'TermSnap';
	public const SLUG = 'termsnap';
	public const PREFIX = 'ts_';
	public const VERSION = '1.0.12';
	public const IMAGE_SHORTCODE = self::SLUG . '_image';
	public const SHORTCODE = self::SLUG . '_grid';
	public const META_KEY = self::PREFIX . 'term_image_id';
	public const WC_META_KEY = 'thumbnail_id';
	public const OPTION_KEY = self::SLUG . '_settings';

	public static function path( $path = '' ) {
		return dirname( __DIR__ ) . '/' . ltrim( $path, '/' );
	}

	public static function url( $path = '' ) {
		return plugins_url( ltrim( $path, '/' ), self::path( self::SLUG . '.php' ) );
	}

	public static function asset_url( $path ) {
		if ( ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG ) {
			$path = preg_replace( '/[.](css|js)$/', '.min.$1', $path );
		}
		return self::url( $path );
	}

	public static function settings() {
		return wp_parse_args(
			get_option( self::OPTION_KEY, array() ),
			array(
				'taxonomies' => array( 'category', 'post_tag', 'product_cat' ),
				'limit' => 0,
				'fallback' => 0,
				'cleanup' => false,
			)
		);
	}

	public static function choices() {
		$types = get_post_types( array( 'public' => true ), 'objects' );
		unset( $types['page'], $types['attachment'] );

		$taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );
		unset( $taxonomies['post_format'] );
		$names = array_keys( $types );
		foreach ( $taxonomies as $name => $taxonomy ) {
			if ( ! array_intersect( $names, $taxonomy->object_type ) ) {
				unset( $taxonomies[ $name ] );
			}
		}
		return array(
			'types'      => $types,
			'taxonomies' => $taxonomies,
		);
	}

	public static function enabled() {
		$options = self::settings();
		$choices = self::choices();
		// Preserve the effective selection from older installs until the next save.
		$legacy_types = isset( $options['types'] )
			? array_intersect( (array) $options['types'], array_keys( $choices['types'] ) )
			: null;

		$result = array();
		foreach ( $choices['taxonomies'] as $name => $tax ) {
			if ( ! in_array( $name, $options['taxonomies'], true ) ) {
				continue;
			}
			if ( null !== $legacy_types && ! array_intersect( $legacy_types, $tax->object_type ) ) {
				continue;
			}
			$result[ $name ] = $tax->label;
		}
		return $result;
	}
}
