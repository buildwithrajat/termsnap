<?php
namespace TermSnap\Frontend;

use TermSnap\Core\Config;
use TermSnap\Integrations\Term_Image;

defined( 'ABSPATH' ) || exit;

final class Shortcode {
	public static function register() {
		add_shortcode( Config::SHORTCODE, array( Renderer::class, 'render' ) );
		add_shortcode( Config::SLUG, array( self::class, 'image' ) );
		add_shortcode( Config::IMAGE_SHORTCODE, array( self::class, 'image' ) );
	}

	public static function classes( $value ) {
		$names = preg_split( '/\s+/', trim( (string) $value ) );
		$names = array_map( 'sanitize_html_class', $names );
		return implode( ' ', array_unique( array_filter( $names ) ) );
	}

	public static function image( $attributes ) {
		$args = shortcode_atts(
			array(
				'id'         => $attributes[0] ?? 0,
				'show_title' => null,
				'class'      => '',
				'size'  => 'medium',
				'title' => 'no',
				'link'  => 'yes',
			),
			$attributes,
			Config::IMAGE_SHORTCODE
		);
		$id = filter_var( $args['id'], FILTER_VALIDATE_INT );
		if ( ! $id || $id < 1 ) {
			return '';
		}
		$term = get_term( $id );
		if ( ! ( $term instanceof \WP_Term ) ) {
			return '';
		}

		return Term_Image::render( array(
			'taxonomy'  => $term->taxonomy,
			'termId'    => $id,
			'size'      => $args['size'],
			'showTitle' => filter_var( $args['show_title'] ?? $args['title'], FILTER_VALIDATE_BOOLEAN ),
			'class'     => $args['class'],
			'link'      => filter_var( $args['link'], FILTER_VALIDATE_BOOLEAN ),
		) );
	}
}
